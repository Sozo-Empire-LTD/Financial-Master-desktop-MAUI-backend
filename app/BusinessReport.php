<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessReport extends Model
{
    use HasFactory;

     protected $table = 'business_reports';

    protected $fillable = ['business_id', 'interval', 'last_sent_at', 'logged_by'];

    public function business()
    {
        return $this->belongsToMany(Business::class, 'name');
    }

    public function users($business)
    {
        return $this->belongsToMany(User::class, 'business_users_role', 'role_id')->where('business_users_role.business_id', $business);
    }
}
