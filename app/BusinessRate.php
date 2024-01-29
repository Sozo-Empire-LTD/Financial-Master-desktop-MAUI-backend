<?php

// app/Models/BusinessRate.php

// app/Models/BusinessRate.php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessRate extends Model
{
    protected $table = 'business_rate';

    protected $fillable = [
        'business_id',
        'currency_id',
        'rate',
    ];

    // Define the relationship with the Currency model
    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }
}
