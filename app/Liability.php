<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Liability extends Model
{
    protected $fillable = ['category', 'description', 'amount', 'business_id', 'date_added', 'slug'];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'logged_by');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}
