<?php

namespace App\Http\Requests;

use App\Models\ProductPrices;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductPricesRequest extends FormRequest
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
        $productPrice = $this->route('product_price');

        $uniquePriceType = Rule::unique('product_prices', 'price_type_id')
            ->where(fn ($query) => $query->where('product_id', $this->input('product_id')))
            ->whereNull('deleted_at');

        if ($productPrice instanceof ProductPrices) {
            $uniquePriceType->ignore($productPrice->id);
        }

        return [
            "product_id" => ["required", Rule::exists("products", "id")],
            "price_type_id" => [
                "required",
                Rule::exists("price_types", "id"),
                $uniquePriceType,
            ],
            "amount" => ["required", "integer", "min:0"]
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'محصول الزامی است.',
            'product_id.exists' => 'محصول انتخاب‌شده معتبر نیست.',
            'price_type_id.required' => 'نوع قیمت الزامی است.',
            'price_type_id.exists' => 'نوع قیمت انتخاب‌شده معتبر نیست.',
            'price_type_id.unique' => 'برای این محصول قبلاً قیمتی با این نوع ثبت شده است.',
            'amount.required' => 'قیمت الزامی است.',
            'amount.integer' => 'قیمت باید عدد صحیح باشد.',
            'amount.min' => 'قیمت نمی‌تواند منفی باشد.',
        ];
    }
}
