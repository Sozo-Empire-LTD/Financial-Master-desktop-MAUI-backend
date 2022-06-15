<?php

namespace App;

use Carbon\Carbon;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class SalesProduct extends Model
{
    public $table = "sales_product";

    protected $fillable = [
        'sales_id','product_id','quantity','amount', 'percentage'
    ];

    public function product()
    {
        return $this->belongsTo('App\Product','product_id');
    }

    public function sale()
    {
        return $this->belongsTo('App\Sales','sales_id');
    }

    public function getCreatedAtAttribute($created_at){
        return strtotime(Carbon::make($created_at));
    }
}
