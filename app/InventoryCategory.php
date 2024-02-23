<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InventoryCategory extends Model
{
    protected $fillable = [
        'name', 'description', 'slug', 'type', 'logged_by'
    ];

    public function business()
    {
        return $this->belongsTo('App\Business', 'business_id');
    }
    public function user()
    {
        return $this->belongsTo('App\User', 'logged_by');
    }
}
