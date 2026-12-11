<?php

namespace App\Repository;

use App\Contracts\Interfaces\ProductImagesRepository;
use App\Models\Product;
use App\Models\ProductImage;

class ProductImagesRepositoryImp implements ProductImagesRepository
{

    public function store(Product $product, array $data)
    {
        return $product->images()->createMany($data);
    }

    public function delete(ProductImage $productImage)
    {
        return $productImage->delete();
    }
}
