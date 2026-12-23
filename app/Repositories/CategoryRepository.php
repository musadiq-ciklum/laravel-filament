<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository
{
    protected $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    /**
     * @param array $data
     *
     * @return Category
     */
    public function create(array $data): Category
    {
        return $this->model->create($data);
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return Category|null
     */
    public function update(int $id, array $data): ?Category
    {
        $category = $this->findById($id);
        if ($category) {
            $category->update($data);

            return $category;
        }

        return null;
    }

    /**
     * @param int $id
     *
     * @return Category|null
     */
    public function findById(int $id): ?Category
    {
        return $this->model->find($id);
    }
}
