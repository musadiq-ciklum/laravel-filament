<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use App\Services\PostService;
use App\Traits\PageRedirectionTrait;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePost extends CreateRecord
{
    use PageRedirectionTrait;

    protected static string $resource = PostResource::class;

    private ?PostService $postService;

    public function boot(PostService $postService): void
    {
        $this->postService = $postService;
    }

    protected function handleRecordCreation(array $data): Model
    {
        return $this->postService->createPost($data);
    }
}
