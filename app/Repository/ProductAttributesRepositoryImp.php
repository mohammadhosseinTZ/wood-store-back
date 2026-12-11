<?php

namespace App\Repository;

use App\Contracts\Interfaces\ProductAttributesRepository;
use App\Models\ProductAttributes;

class ProductAttributesRepositoryImp implements ProductAttributesRepository
{
    public function getAll()
    {
        return ProductAttributes::orderBy("id", "desc")->paginate(10);
    }
    public function list()
    {
        return ProductAttributes::orderBy("id", "desc")->get();
    }
    public function store(array $data)
    {
        $result = ProductAttributes::create($data);
        return $result;
    }
    public function update(ProductAttributes $ProductAttributes, array $data)
    {
        $ProductAttributes->update($data);
        return $ProductAttributes;
    }
    public function show(ProductAttributes $ProductAttributes)
    {
        return $ProductAttributes;
    }
    public function delete(ProductAttributes $ProductAttributes)
    {
        $ProductAttributes->delete();
        return $ProductAttributes;
    }
}
