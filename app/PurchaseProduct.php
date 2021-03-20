<?php

namespace App;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class PurchaseProduct extends Model
{
    protected $table = "purchase_product";
    protected $fillable = [
        'purchase_id','product_id','quantity','price'
    ];


    public function product()
    {
        return $this->belongsTo('App\Product','product_id');
    }

}
