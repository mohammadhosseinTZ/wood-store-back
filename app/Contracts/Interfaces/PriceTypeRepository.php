<?php

namespace App\Contracts\Interfaces;

interface PriceTypeRepository
{
    public function getAll();
    public function list();
    public function store(array $data);
    public function update(\App\Models\PriceTypes $priceTypes, array $data);
    public function delete(\App\Models\PriceTypes $priceTypes);
    public function show(\App\Models\PriceTypes $priceTypes);
}
