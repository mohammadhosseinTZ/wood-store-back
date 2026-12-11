<?php

namespace App\Contracts\Interfaces;

interface ProductAttributesRepository
{
    public function getAll();
    public function list();
    public function store(array $data);
    public function update(\App\Models\ProductAttributes $productAttributess, array $data);
    public function delete(\App\Models\ProductAttributes $productAttributess);
    public function show(\App\Models\ProductAttributes $productAttributess);
}
