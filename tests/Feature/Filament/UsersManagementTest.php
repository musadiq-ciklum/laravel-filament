<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UsersManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    public function test_every_page_renders(): void
    {
        $this->get('/users')->assertOk();
        $this->get('/users/create')->assertOk();
        $this->get("/users/{$this->admin->UserId}/edit")->assertOk();
    }

    public function test_user_can_be_created(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'Username' => 'Jane',
                'UserEmail' => 'jane@example.com',
                'UserPwd' => 'secret-password',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect('/users');

        $user = User::where('UserEmail', 'jane@example.com')->sole();
        $this->assertTrue(Hash::check('secret-password', $user->UserPwd));
        $this->assertFalse($user->is_admin);
    }

    public function test_user_email_must_be_unique(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm(['Username' => 'Copy', 'UserEmail' => $this->admin->UserEmail, 'UserPwd' => 'secret-password'])
            ->call('create')
            ->assertHasFormErrors(['UserEmail' => 'unique']);
    }

    public function test_editing_a_user_keeps_the_password_when_left_blank_and_never_exposes_the_hash(): void
    {
        $user = User::factory()->create();
        $hash = $user->UserPwd;

        Livewire::test(EditUser::class, ['record' => $user->UserId])
            ->assertFormSet(['UserPwd' => null])
            ->assertDontSee($hash)
            ->fillForm(['Username' => 'Renamed'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Renamed', $user->fresh()->Username);
        $this->assertSame($hash, $user->fresh()->UserPwd);
    }

    public function test_users_can_be_searched_sorted_and_deleted_but_not_yourself(): void
    {
        $user = User::factory()->create(['Username' => 'Zed']);

        Livewire::test(ListUsers::class)
            ->sortTable('UserId', 'desc')
            ->assertCanSeeTableRecords([$user, $this->admin], inOrder: true)
            ->searchTable('Zed')
            ->assertCanSeeTableRecords([$user])
            ->assertCanNotSeeTableRecords([$this->admin])
            ->searchTable('')
            ->assertTableActionHidden(DeleteAction::class, $this->admin)
            ->callTableAction(DeleteAction::class, $user);

        $this->assertModelMissing($user);
        $this->assertModelExists($this->admin);
    }

    public function test_seeder_creates_the_admin_and_can_run_twice(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $seeded = User::where('UserEmail', 'admin@admin.com')->sole();
        $this->assertTrue($seeded->is_admin);
        $this->assertTrue(Hash::check('password', $seeded->UserPwd));
    }
}
