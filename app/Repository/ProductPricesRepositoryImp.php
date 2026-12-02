<?php

namespace App\Repository;

use App\Contracts\Interfaces\ProductPricesRepository;
use App\Models\ProductPrices;

class ProductPricesRepositoryImp implements ProductPricesRepository
{
    public function getAll()
    {
        return ProductPrices::orderBy("id" , "desc")->paginate(10);
    }
    public function store(array $data)
    {
        $result = ProductPrices::create($data);
        return $result;
    }
    public function update(ProductPrices $productPrices, array $data)
    {
        $productPrices->update($data);
        return $productPrices;
    }
    public function show(ProductPrices $productPrices)
    {
        return $productPrices;
    }
    public function delete(ProductPrices $productPrices)
    {
        $productPrices->delete();
        return $productPrices;
    }
}