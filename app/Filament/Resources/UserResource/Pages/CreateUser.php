<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Traits\PageRedirectionTrait;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    use PageRedirectionTrait;

    protected static string $resource = UserResource::class;
}
