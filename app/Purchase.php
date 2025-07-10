<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'slug',
        'shop_id',
        'seller_id',
        'status',
        'amount',
        'supplier',
        'type',
        'image',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'purchase_product', 'purchase_id', 'product_id');
    }

    public function purchaseProduct()
    {
        return $this->hasMany(PurchaseProduct::class, 'purchase_id');
    }

    public function total()
    {
        $total = 0;
        foreach ($this->purchaseProduct as $sale) {
            $total += $sale->price * $sale->quantity;
        }

        return $total;
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'seller_id');
    }

    public function business()
    {
        return $this->belongsTo('App\Business', 'shop_id');
    }

     public static function getPurchases($BusinessId, $from_date, $to_date, $name=null, $agent=null)
    {
         $query = self::select('purchases.*','users.first_name as agentFname','users.last_name as agentLname','sales_product.base_unit as unit')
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
