<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $guarded = [];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function debts()
    {
        return $this->hasMany(Debt::class);
    }
}
