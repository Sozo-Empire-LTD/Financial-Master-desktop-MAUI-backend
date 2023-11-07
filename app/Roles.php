<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{

    protected $fillable = [
        'name',
        'business_id',
        'logged_by',
        'slug',
    ];

    public function permissions($business)
    {

        return $this->belongsToMany(Permission::class, 'role_permission', 'role_id', 'permission_id')->where('role_permission.business_id', $business);

    }

    public function permissionsR($business)
    {
        return $this->hasMany(RolePermission::class, 'role_id')->where('role_permission.business_id', $business);
    }


    public function users($business)
    {
        return $this->belongsToMany(User::class, 'business_users_role', 'role_id')->where('business_users_role.business_id', $business);

    }
}
