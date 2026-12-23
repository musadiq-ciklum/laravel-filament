<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\PasswordReset\ResetPassword as BaseResetPassword;

class ResetPassword extends BaseResetPassword
{
    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'UserEmail' => $data['email'],
            'password' => $data['password'],
            'token' => $data['token'],
        ];
    }
}
