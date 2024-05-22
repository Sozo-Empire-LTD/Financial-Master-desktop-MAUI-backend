<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PermissionGroup extends Model
{
    public $table = 'permission_group';

    public function permissions()
    {
        return $this->hasMany(PermissionRoles::class, 'permission_group_id');
    }
}
