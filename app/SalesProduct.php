<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class SalesProduct extends Model
{
    public $table = 'sales_product';

    protected $fillable = [
        'sales_id', 'product_id', 'quantity', 'amount', 'percentage', 'base_unit',
        'kg_unit',
        'box_unit',
        'pcs_unit',
    ];

    public function product()
    {
        return $this->belongsTo('App\Product', 'product_id');
    }

    public function sale()
    {
        return $this->belongsTo(Sales::class, 'sales_id');
    }

    public function getCreatedAtAttribute($created_at)
    {
        return strtotime(Carbon::make($created_at));
    }
}
