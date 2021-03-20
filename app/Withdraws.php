<?php 

namespace App;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Withdraws extends Model
{
    
    public function vendor()
    {
        return $this->belongsTo('App\Vendor','vendor_id');
    }
}