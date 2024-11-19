<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = [
        'slug',
        'shop_id',
        'agent_id',
        'status',
        'amount',
        'client_name',
        'client_email',
        'payment_method',
        'type',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'sales_product', 'sales_id', 'product_id');
    }
    public function services()
    {
        return $this->belongsToMany(Service::class, 'sales_service', 'sales_id', 'service_id');
    }
    

    public function salesProduct()
    {
        return $this->hasMany(SalesProduct::class, 'sales_id');
    }

    public function salesService()
    {
        return $this->hasMany(SalesService::class, 'sales_id');
    }

    public function debt()
    {
        return $this->hasOne(Debt::class, 'sale_id');
    }

    public function businessTransfer()
    {
        return $this->belongsTo(Business::class, 'client_id');
    }

    public function total()
    {
        $total = 0;
        foreach ($this->salesProduct()->get() as $sale) {
            $total += $sale->price * $sale->quantity;
        }

        return $total;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    public function verifyUser()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'shop_id');
    }
}
