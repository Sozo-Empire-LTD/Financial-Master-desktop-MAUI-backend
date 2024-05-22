<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessRole extends Model
{
    public $table = 'business_users_role';

    protected $fillable = [
        'user_id', 'business_id', 'role_id',
    ];

    public function role()
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }
}
