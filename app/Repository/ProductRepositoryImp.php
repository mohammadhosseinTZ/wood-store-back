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

        $categories = Category::with([
            'products.prices.priceType',
            'products.attributes.attributeOption.attribute',
        ])
            ->where(function ($query) use ($category) {
                $query->where('id', $category->id)
                    ->orWhere('parent_id', $category->id);
            })
            ->has('products')
            ->get();

        return $categories;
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
}
