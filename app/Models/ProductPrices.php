<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductPrices extends Model
{
    use SoftDeletes;
    protected $table = "product_price";
    protected $guarded = [];
}
