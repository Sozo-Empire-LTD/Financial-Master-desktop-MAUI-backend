<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $fillable = [
        'slug',
        'business_id',
        'logged_by',
        'amount',
        'type_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function type()
    {
        return $this->belongsTo(TransactionType::class, 'type_id');
    }
    
}
