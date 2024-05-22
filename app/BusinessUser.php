<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessUser extends Model
{
    protected $fillable = [
        'user_id', 'business_id', 'logged_by', 'status',
    ];

    public function role()
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
