<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    public $table = 'permission';

    public function roles($buisness)
    {

        return $this->belongsToMany(Roles::class, 'role_permission', 'permission_id', 'role_id')->where('role_permission.business_id', $buisness);
    }

    public function users($buisness)
    {

        return $this->belongsToMany(User::class, 'users_permissions', 'permission_id', 'user_id')->where('users_permissions.business_id', $buisness);
    }
}
