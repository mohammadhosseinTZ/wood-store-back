<?php

namespace App\Contracts\Interfaces;

use App\Models\Product;
use App\Models\ProductImage;

interface ProductImagesRepository
{
    public function store(Product $product, array $data);

    public function delete(ProductImage $productImage);
}
