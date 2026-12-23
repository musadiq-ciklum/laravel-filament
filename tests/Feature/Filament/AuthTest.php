<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Auth\RequestPasswordReset;
use App\Filament\Pages\Auth\ResetPassword;
use App\Livewire\BreezyPersonalInfo;
use App\Models\User;
use Filament\Notifications\Auth\ResetPassword as ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Jeffgreco13\FilamentBreezy\Livewire\UpdatePassword;
use Livewire\Livewire;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_admin_can_log_in_with_email_and_password(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->UserEmail, 'password' => 'password'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($admin);
        $this->get('/')->assertOk();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->UserEmail, 'password' => 'wrong'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_only_admins_can_open_the_panel(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/')->assertForbidden();

        $user->update(['is_admin' => true]);
        $this->actingAs($user)->get('/')->assertOk();
    }

    public function test_password_can_be_reset_by_email(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => $admin->UserEmail])
            ->call('request')
            ->assertHasNoFormErrors();

        $token = null;
        Notification::assertSentTo($admin, ResetPasswordNotification::class, function ($notification) use (&$token) {
            $token = $notification->token;

            return true;
        });
        $this->assertSame($admin->UserEmail, $admin->routeNotificationFor('mail'));

        Livewire::test(ResetPassword::class, ['email' => $admin->UserEmail, 'token' => $token])
            ->fillForm(['password' => 'new-password-1', 'passwordConfirmation' => 'new-password-1'])
            ->call('resetPassword')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('new-password-1', $admin->fresh()->UserPwd));
    }

    public function test_profile_name_can_change_but_email_needs_the_current_password(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/profile')->assertOk();

        Livewire::test(BreezyPersonalInfo::class)
            ->fillForm(['Username' => 'New Name'])
            ->call('submit')
            ->assertHasNoFormErrors();
        $this->assertSame('New Name', $admin->fresh()->Username);

        Livewire::test(BreezyPersonalInfo::class)
            ->fillForm(['UserEmail' => 'new@example.com'])
            ->call('submit')
            ->assertHasFormErrors(['current_password']);
        $this->assertNotSame('new@example.com', $admin->fresh()->UserEmail);
    }

    public function test_password_can_be_changed_from_the_profile_page(): void
    {
        $admin = User::factory()->admin()->create();
        // Breezy registers its profile components when the panel boots
        $this->actingAs($admin)->get('/profile')->assertOk();

        Livewire::test(UpdatePassword::class)
            ->fillForm([
                'current_password' => 'password',
                'new_password' => 'new-password-1',
                'new_password_confirmation' => 'new-password-1',
            ])
            ->call('submit')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('new-password-1', $admin->fresh()->UserPwd));
    }

    public function test_logout_returns_to_the_login_page(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/')->assertOk();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_session_ended_by_a_password_change_returns_to_the_login_page(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $this->get('/')->assertOk();

        $admin->update(['UserPwd' => Hash::make('changed-elsewhere')]);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
