<?php

namespace App\Traits;

trait PageRedirectionTrait
{
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
