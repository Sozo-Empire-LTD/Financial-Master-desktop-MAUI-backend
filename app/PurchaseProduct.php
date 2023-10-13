<?php

namespace App;

use Carbon\Carbon;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class PurchaseProduct extends Model
{
    protected $table = "purchase_product";
    protected $fillable = [
        'purchase_id',
        'product_id',
        'quantity',
        'price',
        'expires_on'
    ];


    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function getCreatedAtAttribute($created_at)
    {
        return strtotime(Carbon::make($created_at));
    }

}
