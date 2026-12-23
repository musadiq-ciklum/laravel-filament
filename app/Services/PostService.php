<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\PostRepository;
use Illuminate\Support\Carbon;

class PostService
{
    public function __construct(
        private PostRepository $postRepo,
    ) { }

    /**
     * @param array $data
     *
     * @return Post
     */
    public function createPost(array $data): Post
    {
        $data['CreatedAt'] = now();
        $data['CreatedBy'] = auth()->user()->UserId;
        $data['PublishedAt'] = $this->resolvePublishedAt($data['Status']);

        return $this->postRepo->create($data);
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return Post|null
     */
    public function updatePost(int $id, array $data): ?Post
    {
        $post = $this->postRepo->findById($id);
        if (empty($post)) {
            return null;
        }

        $data['UpdatedAt'] = now();
        $data['UpdatedBy'] = auth()->user()->UserId;
        $data['PublishedAt'] = $this->resolvePublishedAt($data['Status'] ?? $post->Status, $post->PublishedAt);

        return $this->postRepo->update($id, $data);
    }

    /**
     * Published posts keep their first publish date, drafts have none.
     *
     * @param string $status
     * @param Carbon|null $publishedAt
     *
     * @return Carbon|null
     */
    private function resolvePublishedAt(string $status, ?Carbon $publishedAt = null): ?Carbon
    {
        return $status === 'published' ? ($publishedAt ?? now()) : null;
    }
}
