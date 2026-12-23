<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use App\Services\CategoryService;
use App\Traits\PageRedirectionTrait;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCategory extends CreateRecord
{
    use PageRedirectionTrait;

    protected static string $resource = CategoryResource::class;

    private ?CategoryService $categoryService;

    public function boot(CategoryService $categoryService): void
    {
        $this->categoryService = $categoryService;
    }

    protected function handleRecordCreation(array $data): Model
    {
        return $this->categoryService->createCategory($data);
    }
}
