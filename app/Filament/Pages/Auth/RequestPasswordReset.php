<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'UserEmail' => $data['email'],
        ];
    }
}
