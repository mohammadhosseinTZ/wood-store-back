<?php

namespace App\Repository;

use App\Contracts\Interfaces\ProductPricesRepository;
use App\Models\ProductPrices;

class ProductPricesRepositoryImp implements ProductPricesRepository
{
    public function getAll()
    {
        $query = ProductPrices::with('priceType')->orderBy("id", "desc");

        if (request()->filled('product_id')) {
            return $query->where('product_id', request('product_id'))->get();
        }

        return $query->paginate(10);
    }
    public function store(array $data)
    {
        // اگر قبلاً برای این محصول و نوع قیمت رکوردی (حذف نرم شده) وجود دارد،
        // به جای خطای یکتایی همان رکورد را بازیابی و به روز می‌کنیم.
        $existing = ProductPrices::withTrashed()
            ->where('product_id', $data['product_id'])
            ->where('price_type_id', $data['price_type_id'])
            ->first();

        if ($existing) {
            $existing->restore();
            $existing->update(['amount' => $data['amount']]);
            return $existing->fresh()->load('priceType');
        }

        return ProductPrices::create($data)->load('priceType');
    }
    public function update(ProductPrices $productPrices, array $data)
    {
        $productPrices->update($data);
        return $productPrices;
    }
    public function show(ProductPrices $productPrices)
    {
        return $productPrices;
    }
    public function delete(ProductPrices $productPrices)
    {
        $productPrices->delete();
        return $productPrices;
    }
}