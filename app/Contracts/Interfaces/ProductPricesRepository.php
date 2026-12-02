<?php

namespace App\Contracts\Interfaces;

interface ProductPricesRepository
{
    public function getAll();
    public function store(array $data);
    public function update(\App\Models\ProductPrices $productPrices, array $data);
    public function delete(\App\Models\ProductPrices $productPrices);
    public function show(\App\Models\ProductPrices $productPrices);
}
