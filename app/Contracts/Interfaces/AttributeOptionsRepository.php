<?php

namespace App\Contracts\Interfaces;

use App\Models\Attribute;
use App\Models\AttributeOptions;

interface AttributeOptionsRepository
{
    public function getAll(Attribute $attribute);
    public function store(Attribute $attribute, array $data);
    public function update(AttributeOptions $attributeOptions, array $data);
    public function delete(AttributeOptions $attributeOptions);
}
