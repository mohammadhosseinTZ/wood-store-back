<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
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
            "slug" => $this->slug,
            "title" => $this->title,
            "excerpt" => $this->excerpt,
            "content" => $this->content,
            "image" => $this->image,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
            "meta_title" => $this->meta_title,
            "meta_description" => $this->meta_description,
            "status" => (bool) $this->status,
        ];
    }
}
