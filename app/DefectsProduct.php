<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DefectsProduct extends Model
{
    public $table = 'defects_products';

    protected $fillable = [
        'defect_id', 'product_id', 'quantity', 'amount',
    ];

    public function product()
    {
        return $this->belongsTo('App\Product', 'product_id');
    }

    public function defect()
    {
        return $this->belongsTo('App\Defects', 'defect_id');
    }

    public function getCreatedAtAttribute($created_at)
    {
        return strtotime(Carbon::make($created_at));
    }
}
