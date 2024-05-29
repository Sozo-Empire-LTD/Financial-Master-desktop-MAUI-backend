<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = ['category', 'description', 'amount', 'business_id', 'date_added', 'logged_by', 'title', 'created_at', 'updated_at', 'slug'];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}
