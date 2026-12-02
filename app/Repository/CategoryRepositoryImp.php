<?php

namespace App\Repository;

use App\Contracts\Interfaces\CategoryRepository;
use App\Models\Category;
use Override;
use App\Exceptions\ResourceHasRelationsException;

class CategoryRepositoryImp implements CategoryRepository
{
    #[Override]
    public function getAll()
    {
        return Category::with(['children', 'parent'])->orderBy("id", "desc")->paginate(10);
    }
    public function list()
    {
        return Category::with(['parent'])->orderBy("id", "desc")->get();
    }
    #[Override]
    public function store(array $data)
    {
        $result = Category::create($data);
        return $result;
    }
    public function update(Category $category, array $data)
    {
        $category->update($data);
        return $category;
    }
    public function show(Category $category)
    {
        return $category->load(['parent', 'children', 'products']);
    }
    public function delete(Category $category)
    {
        if ($category->products()->withTrashed()->exists()) {
            throw new ResourceHasRelationsException(
                'امکان حذف دسته‌بندی وجود ندارد؛ زیرا دارای محصول است.'
            );
        }

        if ($category->children()->withTrashed()->exists()) {
            throw new ResourceHasRelationsException(
                'امکان حذف دسته‌بندی وجود ندارد؛ زیرا دارای زیر دسته‌بندی است.'
            );
        }

        return $category->delete();
    }
    public function categoriesFeatured()
    {
        return Category::with(['parent', 'children'])->where("is_active", 1)->get();
    }

    public function categoriesRelatedProducts(string $slug)
    {
        return Category::with(['children'])->where("slug", $slug)->orderBy("id", "desc")->paginate(10);
    }
}
