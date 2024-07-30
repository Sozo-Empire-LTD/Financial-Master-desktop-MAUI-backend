<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    public $table = 'income';

    protected $fillable = [
        'amount',
        'income_category',
        'comment',
        'slug',
        'logged_by',
        'business_id',
        'title',
        'created_at',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'income_category');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function business()
    {
        return $this->belongsTo('App\Business', 'business_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'logged_by');
    }
}
