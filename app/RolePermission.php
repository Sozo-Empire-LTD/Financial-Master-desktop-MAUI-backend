<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    public $table = 'role_permission';

    protected $fillable = [
        'role_id', 'business_id', 'permission_id',
    ];
}
