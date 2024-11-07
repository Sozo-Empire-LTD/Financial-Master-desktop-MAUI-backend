<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Sales;

class SalesService extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sales_service';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'sales_id',
        'service_id',
        'service_plan_id',
        'location',
        'duration',
        'start_date',
        'end_date',
        'price',
        'percentage',
        'offline',
        'duration_value',
    ];

    

    /**
     * Get the sale that owns the sales service.
     */
    public function sale()
    {
        return $this->belongsTo(Sales::class, 'sales_id');
    }

    /**
     * Get the service that belongs to the sales service.
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function servicePlan()
    {
        return $this->belongsTo(ServicePlan::class, 'service_plan_id');
    }


}
