<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'id' => $this->id,
            'is_featured' => $this->is_featured,
            'description' => $this->description,
            'meta_description' => $this->meta_description,
            'meta_title' => $this->meta_title,
            'name' => $this->name,
            'short_description' => $this->short_description,
            'slug' => $this->slug,
            'status' => $this->status,
            'attributes' => ProductAttributeResource::collection(
                $this->whenLoaded('attributes')
            ),
            'image' => $this->image,
            'prices' => ProductPriceResource::collection($this->whenLoaded('prices'))
        ];
    }
}
