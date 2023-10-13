<?php

namespace App;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'slug',
        'shop_id',
        'seller_id',
        'status',
        'amount',
        'supplier',
        'type'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'purchase_product', 'purchase_id', 'product_id');
    }


    public function purchaseProduct()
    {
        return $this->hasMany(PurchaseProduct::class, 'purchase_id');
    }

    public function total()
    {
        $total = 0;
        foreach ($this->purchaseProduct as $sale) {
            $total += $sale->price * $sale->quantity;
        }
        return $total;
    }
    public function user()
    {
        return $this->belongsTo('App\User', 'seller_id');
    }
    public function business()
    {
        return $this->belongsTo('App\Business', 'shop_id');
    }

}
