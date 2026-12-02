<?php

namespace App\Repository;

use App\Contracts\Interfaces\AttributeOptionsRepository;
use App\Models\Attribute;
use App\Models\AttributeOptions;

class AttributeOptionsRepositoryImp implements AttributeOptionsRepository
{
    public function getAll(Attribute $attribute)
    {
        return AttributeOptions::where('attribute_id', $attribute->id)
            ->orderBy('id', 'desc')
            ->paginate(10);
    }

    public function store(Attribute $attribute, array $data)
    {
        $result = AttributeOptions::create($data);
        return $result;
    }

    public function update(AttributeOptions $attributeOptions, array $data)
    {
        $attributeOptions->update($data);
        return $attributeOptions;
    }

    public function delete(AttributeOptions $attributeOptions)
    {
        $attributeOptions->delete();
        return $attributeOptions;
    }
}
