<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Sales extends Model
{
    protected $fillable = [
        'slug',
        'shop_id',
        'agent_id',
        'status',
        'amount',
        'client_name',
        'client_email',
        'payment_method',
        'type',
    ];
     protected $casts = [
       
        'edited_date' => 'datetime:c', // Casts to ISO 8601 format
       
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'sales_product', 'sales_id', 'product_id');
    }
    public function services()
    {
        return $this->belongsToMany(Service::class, 'sales_service', 'sales_id', 'service_id');
    }
    

    public function salesProduct()
    {
        return $this->hasMany(SalesProduct::class, 'sales_id');
    }

    

    public function salesService()
    {
        return $this->hasMany(SalesService::class, 'sales_id');
    }

    public function debt()
    {
        return $this->hasOne(Debt::class, 'sale_id');
    }

    public function businessTransfer()
    {
        return $this->belongsTo(Business::class, 'client_id');
    }

    public function total()
    {
        $total = 0;
        foreach ($this->salesProduct()->get() as $sale) {
            $total += $sale->price * $sale->quantity;
        }

        return $total;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    public function verifyUser()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'shop_id');
    }

    public static function getSales($BusinessId, $from_date, $to_date, $name=null, $agent=null)
    {
         $query = self::select('sales.*','users.first_name as agentFname','users.last_name as agentLname','sales_product.base_unit as unit')
                     ->where('sales.shop_id', '=', $BusinessId);
                    
                    if(!empty($from_date))
                    {
                        $query = $query->whereDate('sales.created_at', '>=', $from_date);
                    }
                    if(!empty($to_date))
                    {
                        $query = $query->whereDate('sales.created_at', '<=', $to_date);
                    }
                    if($name != null)
                    {
                        $query = $query->where('sales.client_name', 'like', '%'.$name.'%');
                    }


         $query = $query->join('sales_product', 'sales.id', '=', 'sales_product.sales_id')
                     ->addSelect(DB::raw('SUM(sales_product.quantity ) as quantitySold'))
                    
                     ->join('users', 'sales.agent_id', '=', 'users.id')
                     ->groupBy('sales.id')
                     ->orderBy('sales.id', 'desc')
                     ->get();


        return $query ;
    }

   
}
