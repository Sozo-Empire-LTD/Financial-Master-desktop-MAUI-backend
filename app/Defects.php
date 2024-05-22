<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Defects extends Model
{
    protected $fillable = [
        'slug', 'shop_id', 'user_id', 'amount',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'defects_products', 'defect_id', 'product_id');
    }

    public function defectProduct()
    {
        return $this->hasMany(DefectsProduct::class, 'defect_id');
    }

    public function total()
    {
        $total = 0;
        foreach ($this->defectProduct()->get() as $defect) {
            $total += $defect->amount * $defect->quantity;
        }

        return $total;
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }

    public function business()
    {
        return $this->belongsTo('App\Business', 'shop_id');
    }
}
