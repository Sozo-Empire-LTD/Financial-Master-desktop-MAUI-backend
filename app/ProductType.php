<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductType extends Model
{
    protected $fillable = [
        'product_id', 'price', 'property', 'value', 'description', 'image',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
