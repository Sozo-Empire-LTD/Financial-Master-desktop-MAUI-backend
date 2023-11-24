<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $guarded = [];


    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function members()
    {
        return $this->hasMany(Customer::class);
    }
}
