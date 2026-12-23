<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;

class User extends Authenticatable implements FilamentUser, HasAvatar, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $table = 'tbluser';

    protected $primaryKey = 'UserId';

    protected $authPasswordName = 'UserPwd';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'Username',
        'UserEmail',
        'UserPwd',
        'password',
        'is_admin',
        'avatar_url',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'UserPwd',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_admin;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url
            ? Storage::disk(config('filament.default_filesystem_disk'))->url($this->avatar_url)
            : null;
    }

    public function getFilamentName(): string
    {
        return $this->Username;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->UserEmail;
    }

    /**
     * Mail notifications and Breezy's 2FA QR code read the address from "email".
     */
    public function getEmailAttribute(): ?string
    {
        return $this->attributes['UserEmail'] ?? null;
    }

    /**
     * Filament's reset page and Breezy's profile page save the (already hashed) value as "password".
     */
    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['UserPwd'] = $value;
    }
}
