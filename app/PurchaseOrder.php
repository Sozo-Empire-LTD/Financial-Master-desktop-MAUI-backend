<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = ['status', 'user_id', 'business_id', 'purchase_id', 'total'];

    public function products()
    {
        return $this->belongsToMany(Product::class)->withPivot([
            'price',
            'quantity',
        ]);
        ;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
