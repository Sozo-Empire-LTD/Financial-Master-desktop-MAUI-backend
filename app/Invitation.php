<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    public function sender()
    {
        return $this->belongsTo('App\User', 'sender_id');
    }

    public function business()
    {
        return $this->belongsTo('App\Business', 'business_id');
    }

    public function invitemember()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function inrole()
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }
}
