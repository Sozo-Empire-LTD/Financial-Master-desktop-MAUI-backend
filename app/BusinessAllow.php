<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessAllow extends Model
{
    protected $table = 'business_allow';

    protected $fillable = [
        'business_id',
        'split_sales',
        'rate_change',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
