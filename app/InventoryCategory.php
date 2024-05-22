<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class InventoryCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'slug',
        'type',
        'logged_by',
    ];

    public function business()
    {
        return $this->belongsTo('App\Business', 'business_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function assets()
    {
        return $this->hasMany(Asset::class, 'inventory_category');
    }

    public function liability()
    {
        return $this->hasMany(Liability::class, 'inventory_category');
    }

    public function amount($type, $from, $to)
    {
        $total = 0;
        if ($type == 'asset') {
            foreach ($this->assets()->where('created_at', '>=', Carbon::make($from)->format('Y-m-d'))->where('updated_at', '<=', Carbon::make($to)->format('Y-m-d'))->get() as $i) {
                $total += $i->amount;
            }
        } else {
            foreach ($this->liability()->where('created_at', '>=', Carbon::make($from)->format('Y-m-d'))->where('updated_at', '<=', Carbon::make($to)->format('Y-m-d'))->get() as $i) {
                $total += $i->amount;
            }
        }

        return $total;
    }
}
