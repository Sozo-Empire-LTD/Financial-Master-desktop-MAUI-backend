<?php

namespace App\Permissions;

use App\Permission;
use App\Roles as Role;

trait HasPermissionsTrait
{
    public function givePermissionsTo($business, ...$permissions)
    {

        $permissions = $this->getAllPermissions($permissions);
        dd($permissions);
        if ($permissions === null) {
            return $this;
        }
        $this->permissions($business)->saveMany($permissions);

        return $this;
    }

    public function withdrawPermissionsTo($business, ...$permissions)
    {

        $permissions = $this->getAllPermissions($permissions);
        $this->permissions($business)->detach($permissions);

        return $this;
    }

    public function refreshPermissions($business, $permissions)
    {

        $this->permissions($business)->detach();

        return $this->givePermissionsTo($permissions);
    }

    public function hasPermissionTo($business, $permission)
    {
        $permission = Permission::whereSlug($permission)->first();
        if ($permission == null) {
            return false;
        }

        return $this->hasPermissionThroughRole($business, $permission) || $this->hasPermission($business, $permission);
    }

    public function hasPermissionThroughRole($business, $permission)
    {
        foreach ($permission->roles($business)->get() as $role) {
            if ($this->roles($business)->contains($role)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Summary of hasPermissionOnRole.
     * @param mixed $business
     * @param mixed $slug
     * @return bool
     */
    public function hasPermissionOnRole($business, $slug)
    {
        foreach ($this->permissions($business, $slug)->get() as $role) {
            if ($this->roles($business)->contains($role)) {
                return true;
            }
        }

        return false;
    }

    public function hasPermissionThroughGroup($business, $group)
    {

        foreach ($group->permission as $permission) {
            if ($this->permissions($business)->contains($permission)) {
                return true;
            }
        }

        return false;
    }

    public function hasRole($business, ...$roles)
    {

        foreach ($roles as $role) {
            if ($this->roles($business)->contains('slug', $role)) {
                return true;
            }
        }

        return false;
    }

    public function roles($business)
    {

        return $this->belongsToMany(Role::class, 'business_users_role', 'user_id', 'role_id')->where('business_users_role.business_id', $business)->get();
    }

    public function permissions($business)
    {

        return $this->belongsToMany(Permission::class, 'users_permissions', 'user_id', 'permission_id')->where('business_id', $business);
    }

    public function hasPermission($business, $permission)
    {
        return (bool) $this->permissions($business)->whereSlug('slug', $permission->slug)->count() || $this->hasPermissionThroughRole($business, $permission);
    }

    public function hasPermissions($business, ...$permissions)
    {
        foreach ($permissions as $pem) {
            $permission = Permission::whereSlug($pem)->first();
            if ($permission !== null && $this->hasPermission($business, $permission)) {
                return true;
            }
        }

        return false;
    }

    public function getAllPermissions(array $permissions)
    {
        return Permission::whereIn('slug', $permissions)->get();
    }
}
