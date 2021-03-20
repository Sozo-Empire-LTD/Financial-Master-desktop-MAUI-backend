<?php

namespace App;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class SalesProduct extends Model
{
    public $table = "sales_product";

    protected $fillable = [
        'sales_id','product_id','quantity','amount'
    ];


    public function product()
    {
        return $this->belongsTo('App\Product','product_id');
    }

    public function sale()
    {
        return $this->belongsTo('App\Sales','sales_id');
    }

}
