<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriesFeaturedResource extends JsonResource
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
            "id" => $this->id,
            "parent_id" => $this->parent_id,
            "name" => $this->name,
            "slug" => $this->slug,
            "image" => $this->image,
            "is_active" => $this->is_active,
            "sort_order" => $this->sort_order,
            "parent" => $this->whenLoaded('parent')
        ];
    }
}
