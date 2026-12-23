<?php

namespace App\Repository;

use App\Contracts\Interfaces\ProductRepository;
use App\Models\Category;
use App\Models\Product;

class ProductRepositoryImp implements ProductRepository
{
    public function getAll()
    {
        return Product::with(['category.parent', 'prices', 'images'])->orderBy("id", "desc")->paginate(10);
    }
    public function tops()
    {
        return Product::with(['category.parent', 'prices', 'attributes.attributeOption.attribute'])
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();
    }
    public function productsByCategoryId(Category $category)
    {
        $categoryIds = Category::where('parent_id', $category->id)
            ->pluck('id')
            ->push($category->id);

        $products = Product::with([
            'prices',
            'attributes.attributeOption.attribute',
        ])
            ->whereIn('category_id', $categoryIds)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return $products;
    }
    public function store(array $data)
    {
        $result = Product::create($data);
        return $result;
    }
    public function update(Product $product, array $data)
    {
        $product->update($data);
        return $product;
    }
    public function show(Product $product)
    {
        return $product;
    }
    public function delete(Product $product)
    {
        $product->delete();
        return $product;
    }
    public function bySlug(string $slug)
    {
        $product = Product::with([
            'category.parent',
            'prices.priceType',
            'attributes.attributeOption.attribute',
            'images'
        ])->where("slug", $slug)->where("status", 1)->first();

        return $product;
    }
}
