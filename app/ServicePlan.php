<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePlan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'service_plans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'slug',
        'service_id',
        'duration',
        'location',
        'price',
    ];
    

    /**
     * Get the service that owns the service plan.
     */
    // ServicePlan.php

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

}

