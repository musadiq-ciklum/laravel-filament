<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;

class CategoryService
{
    public function __construct(
        private CategoryRepository $categoryRepo,
    ) { }

    /**
     * @param array $data
     *
     * @return Category
     */
    public function createCategory(array $data): Category
    {
        $data['CreatedAt'] = now();
        $data['CreatedBy'] = auth()->user()->UserId;

        return $this->categoryRepo->create($data);
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return Category|null
     */
    public function updateCategory(int $id, array $data): ?Category
    {
        $data['UpdatedAt'] = now();
        $data['UpdatedBy'] = auth()->user()->UserId;

        return $this->categoryRepo->update($id, $data);
    }
}
