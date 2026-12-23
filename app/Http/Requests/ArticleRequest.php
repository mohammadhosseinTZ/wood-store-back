<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "title" => ["required", "string"],
            "slug" => ["required", "string", Rule::unique("articles", "slug")],
            "excerpt" => ["nullable", "string"],
            "content" => ["required", "string"],
            "image" => ["nullable",  'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            "meta_title" => ["nullable", "string"],
            "meta_description" => ["nullable", "string"],
            "status" => ["nullable", "boolean"],
        ];
    }
}
