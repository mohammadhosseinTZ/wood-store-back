<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PriceTypes extends Model
{
    use SoftDeletes;
    protected $table = "price_types";
    protected $guarded = [];
}
