<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductAttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->attributeOption->attribute->id,
            'name' => $this->attributeOption->attribute->name,
            'slug' => $this->attributeOption->attribute->slug,
            'type' => $this->attributeOption->attribute->type,
            'value' => $this->attributeOption->value,
            'unit' => $this->attributeOption->attribute->unit,
        ];
    }
}
