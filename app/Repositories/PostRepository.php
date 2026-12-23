<?php

namespace App\Repositories;

use App\Models\Post;

class PostRepository
{
    protected $model;

    public function __construct(Post $model)
    {
        $this->model = $model;
    }

    /**
     * @param array $data
     *
     * @return Post
     */
    public function create(array $data): Post
    {
        return $this->model->create($data);
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return Post|null
     */
    public function update(int $id, array $data): ?Post
    {
        $post = $this->findById($id);
        if ($post) {
            $post->update($data);

            return $post;
        }

        return null;
    }

    /**
     * @param int $id
     *
     * @return Post|null
     */
    public function findById(int $id): ?Post
    {
        return $this->model->find($id);
    }
}
