<?php

namespace App;

use App\Permissions\HasPermissionsTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use Notifiable;
    use HasPermissionsTrait;
    use HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'phone',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin()
    {
        return strcmp($this->root, 's_admin') == 0;
    }

    public function isSuspended()
    {
        return strcmp($this->status, 'suspended') == 0;
    }


    public function business()
    {
        return $this->belongsToMany(Business::class, 'business_users')->where('business_users.status', 'active');
    }

    public function b($business)
    {
        return $this->hasMany(BusinessUser::class, 'user_id')->where('business_id', $business)->first();
    }

    public function bRole($business)
    {
        return $this->hasMany(BusinessRole::class, 'user_id')->where('business_id', $business)->first();
    }

    public function businessT($type)
    {
        return $this->business->where('business_type', $type);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class, 'user_id');
    }

    public function confirm(Invitation $inv)
    {
        $user = new BusinessUser();
        $user->user_id = $this->id;
        $user->business_id = $inv->business_id;
        $user->logged_by = $inv->sender_id;
        $user->save();

        \DB::table('business_users_role')->insert([
          'user_id' => $this->id,
          'business_id' => $inv->business_id,
          'role_id' => $inv->role_id,
        ]);

        $inv->delete();
    }

    public function suspend($business)
    {
        $business = $this->b($business);
        $business->status = 'suspended';
        $business->save();
    }

    public function fullname()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function activate($business)
    {
        $business = $this->b($business);
        $business->status = 'active';
        $business->save();
    }

    public function roleR($business)
    {
        return $this->hasMany(BusinessRole::class)->where('business_id', $business)->get();
    }
}
