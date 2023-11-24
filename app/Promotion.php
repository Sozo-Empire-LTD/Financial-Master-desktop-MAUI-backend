<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = ['percentage', 'amount', 'name', 'business_id', 'description'];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
