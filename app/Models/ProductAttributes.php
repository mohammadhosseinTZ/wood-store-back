<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttributes extends Model
{
    protected $table = "product_attributes";
    protected $guarded = [];

    public function attributeOption()
    {
        return $this->belongsTo(AttributeOptions::class, 'attribute_option_id');
    }
}
