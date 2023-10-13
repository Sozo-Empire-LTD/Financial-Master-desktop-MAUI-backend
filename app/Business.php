<?php

namespace App;

use Cassandra\Custom;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    public $table = "business";

    protected $fillable = [
        'business_type',
        'name',
        'short_name',
        'address',
        'phone',
        'max_product',
        'phone2',
        'website',
        'email',
        'tax_payers_no',
        'registration_number',
        'about',
        'logo',
        'slug',
        'logged_by'
    ];

    public function isMine()
    {
        return ($this->logged_by == \Auth::user()->id);
    }
    public function isShop()
    {
        return ($this->business_type == 2);
    }
    public function isOrg()
    {
        return ($this->business_type == 1);
    }

    public function roles()
    {
        return $this->hasMany(Roles::class, 'business_id');
    }
    public function owner()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
    public function type()
    {
        return $this->belongsTo(BusinessType::class, 'business_type');
    }
    public function members()
    {
        return $this->belongsToMany(User::class, 'business_users', 'business_id');
    }

    public function activeUser()
    {
        return $this->belongsToMany(User::class, 'business_users', 'business_id')->where('business_users.status', 'active');
    }
    //Cash Flow
    public function expenses()
    {
        return $this->hasMany(Expenses::class, 'business_id');
    }

    public function incomes()
    {
        return $this->hasMany(Income::class, 'business_id');
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function debts()
    {
        return $this->hasMany(Debt::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'shop_id');
    }

    public function categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'product');
    }

    public function i_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'income');
    }

    public function x_categories()
    {
        return $this->hasMany(Category::class, 'business_id')->where('type', 'expense');
    }

    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'business_id');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function sales()
    {
        return $this->hasMany(Sales::class, 'shop_id');
    }

    public function defects()
    {
        return $this->hasMany(Defects::class, 'shop_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'shop_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function suspend()
    {
        $this->status = 'suspended';
        $this->save();
    }

    public function activate()
    {
        $this->status = 'active';
        $this->save();
    }

}
