<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $table = 'categories';

    protected $fillable = [
        'name',
        'business_id',
        'description',
        'slug',
        'type',
        'logged_by',
        'category_id',
        'parent',
    ];

    protected $with = ['parent'];

     protected $casts = [
        'business_id' => 'integer',
      
    ];


    // In your Category model
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id'); // Adjust as necessary depending on your schema
    }

    

    public function expenses()
    {
        return $this->hasMany(Expenses::class, 'expenses_category');
    }
    

    public function services()
    {
        return $this->hasMany(Service::class, 'category_id', 'id'); // Adjust as necessary depending on your schema
    }
    
    public function locationServices()
    {
        return $this->hasMany(Service::class)
                    ->whereRaw("FIND_IN_SET(?, locations)", [$this->id]);  // Direct check in the DB using FIND_IN_SET
    }

    



    public function incomes()
    {
        return $this->hasMany(Income::class, 'income_category');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'category_id');
    }

    public function children()
    {
        return $this->hasMany(self::class);
    }

    public function amount($type, $from, $to)
    {
        $total = 0;
        if ($type === 'income') {
            foreach ($this->incomes()->where('created_at', '>=', Carbon::make($from)->format('Y-m-d'))
            ->where('created_at', '<=', Carbon::make($to)->format('Y-m-d'))
                ->get() as $i) {
                $total += $i->amount;
            }
        } elseif ($type == 'service') {
            foreach ($this->services as $service) {
                foreach ($service->salesService()->where('created_at', '>=', Carbon::make($from)->format('Y-m-d'))
                    ->where('created_at', '<=', Carbon::make($to)->format('Y-m-d'))->get() as $sale) {
                    $total += $sale->price;
                }
            }
        }elseif ($type == 'product') {
            foreach ($this->products as $product) {
                foreach ($product->salesfr()->where('created_at', '>=', Carbon::make($from)->format('Y-m-d'))
                    ->where('created_at', '<=', Carbon::make($to)->format('Y-m-d'))->get() as $sale) {
                    $total += $sale->price;
                }
            }
        } else {
            foreach ($this->expenses()->where('created_at', '>=', Carbon::make($from)->format('Y-m-d'))
                ->where('created_at', '<=', Carbon::make($to)->format('Y-m-d'))->get() as $e) {
                $total += $e->amount;
            }
        }
    
        return $total;
    }
    public function subCategories()
    {
        return $this->hasMany(Category::class, 'category_id', 'id');
    }

    public function supCategories()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    
    
}
