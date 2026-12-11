<?php

namespace App\Repository;

use App\Contracts\Interfaces\PriceTypeRepository;
use App\Contracts\Interfaces\ProductRepository;
use App\Models\PriceTypes;
use App\Models\Product;

class PriceTypeRepositoryImp implements PriceTypeRepository
{
    public function getAll()
    {
        return PriceTypes::orderBy("id", "desc")->paginate(10);
    }
    public function list()
    {
        return PriceTypes::orderBy("id", "desc")->get();
    }
    public function store(array $data)
    {
        $result = PriceTypes::create($data);
        return $result;
    }
    public function update(PriceTypes $priceTypes, array $data)
    {
        $priceTypes->update($data);
        return $priceTypes;
    }
    public function show(PriceTypes $priceTypes)
    {
        return $priceTypes;
    }
    public function delete(PriceTypes $priceTypes)
    {
        $priceTypes->delete();
        return $priceTypes;
    }
}
