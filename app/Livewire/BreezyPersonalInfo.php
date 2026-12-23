<?php

namespace App\Livewire;

use Filament\Forms;
use Jeffgreco13\FilamentBreezy\Livewire\PersonalInfo;

class BreezyPersonalInfo extends PersonalInfo
{
    public array $only = ['Username', 'UserEmail'];

    protected function getNameComponent(): Forms\Components\TextInput
    {
        return Forms\Components\TextInput::make('Username')
            ->label(__('filament-breezy::default.fields.name'))
            ->maxLength(255)
            ->required();
    }

    protected function getEmailComponent(): Forms\Components\TextInput
    {
        return Forms\Components\TextInput::make('UserEmail')
            ->label(__('filament-breezy::default.fields.email'))
            ->required()
            ->email()
            ->maxLength(255)
            ->live(onBlur: true)
            ->unique($this->userClass, ignorable: $this->user);
    }

    /**
     * Changing the email address needs the current password.
     */
    protected function getCurrentPasswordComponent(): Forms\Components\TextInput
    {
        return parent::getCurrentPasswordComponent()
            ->visible(fn (Forms\Get $get): bool => $get('UserEmail') !== $this->user->UserEmail);
    }
}
