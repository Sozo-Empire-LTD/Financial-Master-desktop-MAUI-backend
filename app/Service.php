<?php

namespace App;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'business_id',
        'cost',
        'price',
        'created_by',
        'slug',
        'image',
        'code',
        'category_id',
        'slug',
        'location',
        'locations',
        'durations',
    ];

    /**
     * Get the business that owns the service.
     */
    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * Get the user who created the service.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    // Service.php

    public function servicePlans()
    {
        return $this->hasMany(ServicePlan::class, 'service_id');
    }

    public function salesService()
    {
        return $this->hasMany(SalesService::class, 'service_id');
    }

    

    /**
     * Get the category associated with the service.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function image()
    {
        $this->image ? $this->image : url('public/') . '/image/product.png';
    }

    public function sales()
    {
        return $this->hasMany(SalesService::class)
                    ->whereHas('sale', function ($query) {
                        $query->where('status', 'Paid');
                    });
    }

    
}
