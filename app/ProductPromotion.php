<?php

// app/ProductPromotion.php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductPromotion extends Model
{
    protected $table = 'product_promotion';

    protected $fillable = [
        'product_id',
        'promotion_id',
    ];

    // You can define relationships here if needed
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class, 'promotion_id');
    }
}

