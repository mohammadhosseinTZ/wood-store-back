<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductPrices extends Model
{
    use SoftDeletes;
    protected $table = "product_prices";
    protected $guarded = [];

    public function priceType()
    {
        return $this->belongsTo(PriceTypes::class, 'price_type_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
