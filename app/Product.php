<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'category_id',
        'shop_id',
        'code',
        'description',
        'location',
        'slug',
        'logged_by',
        'image',
        'expires_on',
        'min',
        'max',
        'signal',
        'cost_price',
    ];
    protected $casts = [
        
        'quantity' => 'float',
        
      
    ];

    public function purchaseOrder()
    {
        return $this->belongsToMany(PurchaseOrder::class)
            ->withPivot([
                'price',
                'quantity',
                'created_at',
            ]);
    }

    /**
     * Summary of category.
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function promotions()
    {
        return $this->belongsToMany(Promotion::class);
    }

    public function unit()
    {
        return $this->hasOne(ProductUnit::class, 'product_id');
    }

    public function sales()
    {
        return $this->hasMany(SalesProduct::class, 'product_id')
            ->join('sales', 'sales_product.sales_id', '=', 'sales.id')
            ->where('sales.status', '<>', 'Denied')
            ->sum('sales_product.quantity');
    }
    public function salesfr()
    {
        return $this->hasMany(SalesProduct::class)
                    ->whereHas('sale', function ($query) {
                        $query->where('status', 'Paid');
                    });
    }
    


    public function purchases()
    {
        $sale = DB::select('SELECT sum(quantity) as total FROM purchase_product where product_id = ' . $this->id)[0];

        return $sale->total == null ? 0 : $sale->total;
    }

    public function defects()
    {
        $sale = DB::select('SELECT sum(quantity) as total FROM defects_products where product_id = ' . $this->id)[0];

        return $sale->total == null ? 0 : $sale->total;
    }

    // Define a custom relationship for sales with type TRANSFER
    // public function transferOut()
    // {
    //     return $this->hasMany(SalesProduct::class, 'product_id')
    //         ->join('sales', 'sales_product.sales_id', '=', 'sales.id')
    //         ->where('sales.type', '<>', 'TRANSFER')
    //         ->sum('sales_product.quantity');
    // }

    // // Define a custom relationship for purchases with type TRANSFER
    // public function transferIn()
    // {
    //     return $this->hasMany(PurchaseProduct::class, 'product_id')
    //         ->join('purchases', 'purchase_product.purchase_id', '=', 'purchases.id')
    //         ->where('purchases.type', '<>', 'TRANSFER')
    //         ->sum('purchase_product.quantity');
    // }

    // Transfer out (Sales) for a product within a date range
    public function transferOutDates($start, $end)
    {
        return $this->hasMany(SalesProduct::class, 'product_id')
            ->join('sales', 'sales_product.sales_id', '=', 'sales.id')
            ->where('sales.type', '=', "TRANSFER")
            ->whereDate('sales.created_at', '>=', $start)
            ->whereDate('sales.created_at', '<=', $end)
            ->sum('sales_product.quantity');
    }


    // Transfer in (Purchases) for a product within a date range
    public function transferInDates($start, $end)
    {
        return $this->hasMany(PurchaseProduct::class, 'product_id')
            ->join('purchases', 'purchase_product.purchase_id', '=', 'purchases.id')
            ->where('purchases.type', '=', 'TRANSFER')
            ->whereDate('purchases.created_at', '>=', $start)
            ->whereDate('purchases.created_at', '<=', $end)
            ->sum('purchase_product.quantity');
    }


    // Method to get total transfer out quantity
    public function totalTransferOutQuantity()
    {
        return $this->transferOut()->sum('sales_product.quantity');
    }

    // Method to get total transfer in quantity
    public function totalTransferInQuantity()
    {
        return $this->transferIn()->sum('purchase_product.quantity');
    }


    public function C_quantity()
    {

        return $this->purchases() - $this->sales() - $this->defects();
    }

    // public function I_quantity()
    // {
    //     return $this->purchaseQuantities() - $this->salesQuantities() - $this->defectQuantities();
    // }

    public function totalQuantitySold()
    {
        // Retrieve the sum of quantities sold for this product
        return $this->sales();
    }

    public function C_quantityDated($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');

            return $this->purchasesDated() - $this->salesDated() - $this->defectsDated();
        } else {
            Log::debug('other day ');

            return $this->lesPurchaseDate($date) - $this->lesSaleDate($date) - $this->lesDefectDate($date);
        }
    }

    public function C_quantityDatedSpecific($date)
    {
        Log::debug('kings');
        Log::debug($date);
        $date = strtotime(Carbon::make($date));
        Log::debug($date);

        //        Log::debug(date("Y-m-d h:i:sa", $date));

        return $this->lesPurchaseDateSpecific($date) - $this->lesSaleDateSpecific($date) - $this->lesDefectDateSpecific($date);
        //        $current_date = Carbon::make($date);
        //        if($current_date->gt(Carbon::yesterday())){
        //            Log::debug('today');
        //            return ($this->purchasesDated() - $this->salesDated() - $this->defectsDated());
        //        }
        //        else {
        //            Log::debug('other day ');
        //            return ($this->lesPurchaseDateSpecific($date) - $this->lesSaleDateSpecific($date) - $this->lesDefectDateSpecific($date));
        //        }
    }

    public function lesSaleDate($date)
    {
        $sales = DB::table('sales_product')->where('product_id', $this->id)->whereDate('created_at', '<=', $date)->pluck('quantity')->sum();

        return $sales == null ? 0 : $sales;
    }





    public function lesSaleDateSpecific($date)
    {

        $sales = SalesProduct::where('product_id', $this->id)->get();
        $final_sales = [];
        foreach ($sales as $item) {
            if ($item->created_at <= $date) {
                array_push($final_sales, $item);
            }
        }
        $sum_sales = collect($final_sales)->pluck('quantity')->sum();

        return $sum_sales == null ? 0 : $sum_sales;

        Log::debug($sales);

        return $sales == null ? 0 : $sales;
    }

    public function lesPurchaseDate($date)
    {
        $sales = DB::table('purchase_product')->where('product_id', $this->id)->whereDate('created_at', '<=', $date)->pluck('quantity')->sum();

        return $sales == null ? 0 : $sales;
    }

    public function lesPurchaseDateSpecific($date)
    {
        // Log::debug(PurchaseProduct::where('product_id', $this->id)->where('created_at', '>=', $date)->get());
        $purchase = PurchaseProduct::where('product_id', $this->id)->get();
        $purchases = [];
        foreach ($purchase as $item) {
            if ($item->created_at <= $date) {
                array_push($purchases, $item);
            }
        }
        $final_purchase = collect($purchases)->pluck('quantity')->sum();

        return $final_purchase == null ? 0 : $final_purchase;

        $sales = PurchaseProduct::where('product_id', $this->id)->where('created_at', '<=', $date)->pluck('quantity')->sum();

        // Log::debug($sale);
        // Log::debug('purchase before' . date("Y-m-d h:i:sa", 1649846054));
        return $sales == null ? 0 : $sales;
    }

    public function lesDefectDate($date)
    {
        $sales = DB::table('defects_products')->where('product_id', $this->id)->whereDate('created_at', '<=', $date)->pluck('quantity')->sum();

        return $sales == null ? 0 : $sales;
    }

    public function lesDefectDateSpecific($date)
    {
        //$sales = DefectsProduct::where('product_id', $this->id)->where('created_at', '<=', $date)->pluck('quantity')->sum();
        $sales = DefectsProduct::where('product_id', $this->id)->get();
        $final_sales = [];
        foreach ($sales as $item) {
            if ($item->created_at <= $date) {
                array_push($final_sales, $item);
            }
        }
        $sum_sales = collect($final_sales)->pluck('quantity')->sum();

        return $sum_sales == null ? 0 : $sum_sales;
        Log::debug($sales);

        return $sales == null ? 0 : $sales;
    }

    //Range

    public function C_quantityDatedRange($date1, $date2)
    {
        $start = Carbon::make($date1);
        $stop = Carbon::make($date2);

        return $this->purchaseRance($start, $stop) - $this->salesRance($start, $stop) - $this->defectRange($start, $stop);
    }

    public function purchaseRance($start, $stop)
    {
        $sales = DB::table('purchase_product')->where('product_id', $this->id)
            ->whereDate('created_at', '<=', $stop)
            ->pluck('quantity')->sum();

        Log::debug($sales);

        return $sales == null ? 0 : $sales;
    }

    public function salesRance($start, $stop)
    {
        $sales = DB::table('sales_product')->where('product_id', $this->id)
            ->whereDate('created_at', '<=', $stop)
            ->pluck('quantity')->sum();
        Log::debug($sales);

        return $sales == null ? 0 : $sales;
    }

    public function defectRange($start, $stop)
    {
        $sales = DB::table('defects_products')->where('product_id', $this->id)
            ->whereDate('created_at', '<=', $stop)
            ->pluck('quantity')->sum();

        return $sales == null ? 0 : $sales;
    }

    public function t_sales($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');

            return $this->total_sales_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');

            return $this->total_sales_range($date, $date);
        }
    }

    

    public function t_purchase($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');

            return $this->total_purchases_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');

            return $this->total_purchases_range($date, $date);
        }
    }

    public function t_defect($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');

            return $this->total_defects_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');

            return $this->total_defects_range($date, $date);
        }
    }

    public function salesDated()
    {
        $sales = DB::table('sales_product')->where('product_id', $this->id)->pluck('quantity')->sum();

        return $sales == null ? 0 : $sales;
    }

    public function purchasesDated()
    {
        $sales = DB::table('purchase_product')->where('product_id', $this->id)->pluck('quantity')->sum();

        return $sales == null ? 0 : $sales;
    }

    public function defectsDated()
    {

        $sales = DB::table('defects_products')->where('product_id', $this->id)->pluck('quantity')->sum();

        return $sales == null ? 0 : $sales;
    }

    // public function sales()
    // {
    //     $sale = DB::select("SELECT sum(quantity) as total FROM sales_product where product_id = " . $this->id)[0];
    //     return $sale->total == null ? 0 : $sale->total;
    // }

    public function purchaseQuantities($date)
    {


        return DB::table('purchase_product')->whereDate('created_at', $date)->where('product_id', $this->id)->pluck('quantity')->sum();
    }

    public function salesQuantities($date)
    {
        return DB::table('sales_product')->whereDate('created_at', $date)->where('product_id', $this->id)->pluck('quantity')->sum();
    }

    public function defectQuantities($date)
    {
        return DB::table('defects_products')->whereDate('created_at', $date)->where('product_id', $this->id)->pluck('quantity')->sum();
    }

   

    public function sale()
    {
        return $this->hasMany(SalesProduct::class, 'product_id');
    }
    public function salez()
    {
        return $this->hasMany(SalesProduct::class, 'product_id')
                    ->whereHas('sale', function ($query) {
                        $query->where('shop_id', get_b()); // Filtering by the current shop
                    });
    }


    public function defect()
    {
        return $this->hasMany(DefectsProduct::class, 'product_id');
    }

    public function purchase()
    {
        return $this->hasMany(PurchaseProduct::class, 'product_id');
    }

    public function type()
    {
        return $this->hasMany(ProductType::class, 'product_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function image()
    {
        $this->image ? $this->image : url('public/') . '/image/product.png';
    }

    public function total_defects($date)
    {
        $defects = DB::table('defects_products')
            ->selectRaw('COALESCE(SUM(quantity * amount), 0) as price')
            ->selectRaw('COALESCE(SUM(quantity), 0) as quantity')
            ->where('product_id', $this->id)
            ->whereDate('created_at', $date)
            ->first();

        return $defects;
    }


    public function total_defects_valuation($date)
    {
        $defects = DB::table('defects_products')
            ->selectRaw('COALESCE(SUM(quantity * amount), 0) as price')
            ->selectRaw('COALESCE(SUM(quantity), 0) as quantity')
            ->where('product_id', $this->id)
            ->whereDate('created_at', '<=', $date)
            ->first();

        return $defects;
    }

    public function total_purchases_range($start, $end)
    {
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = ' . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale == null ? 0 : $sale;
    }


    public function total_defects_range($start, $end)
    {
        $sale = DB::select('SELECT sum(quantity*amount) as price, sum(quantity) as quantity FROM defects_products where product_id = ' . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_sales_range($start, $end)
    {
        $sale = DB::select(
            'SELECT SUM(sales_product.quantity * sales_product.price) AS price, 
                    SUM(sales_product.quantity) AS quantity 
             FROM sales_product 
             JOIN sales ON sales.id = sales_product.sales_id 
             WHERE sales_product.product_id = ? 
               AND Date(sales_product.created_at) >= ? 
               AND Date(sales_product.created_at) <= ? 
               AND sales.status = "Paid"',
            [$this->id, $start, $end]
        )[0];
        
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_morning_sales_range($start, $end)
    {
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity
                FROM sales_product
                WHERE product_id = ' . $this->id . "
                AND Date(created_at) >= '" . $start . "'
                AND Date(created_at) <= '" . $end . "'
                AND Hour(created_at) >= 7
                AND MINUTE(created_at) > 01
                AND SECOND(created_at) > 01
                AND Hour(created_at) <= 13
                AND MINUTE(created_at) <= 59
                AND SECOND(created_at) <= 59")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_noon_sales_range($start, $end)
    {
        $sale = DB::select('SELECT SUM(quantity*price) AS price, SUM(quantity) AS quantity
                FROM sales_product
                WHERE product_id = ' . $this->id . "
                AND DATE(created_at) >= '" . $start . "'
                AND DATE(created_at) <= '" . $end . "'
                AND HOUR(created_at) >= 14
                AND MINUTE(created_at) > 1
                AND SECOND(created_at) > 1
                AND HOUR(created_at) <= 20
                AND MINUTE(created_at) <= 59
                AND SECOND(created_at) <= 59")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    

    public function total_purchases($date)
    {
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = ' . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_purchases_valuation($date)
    {
        // Use Query Builder for better readability and security
        $purchase = DB::table('purchase_product')
            ->selectRaw('COALESCE(SUM(quantity * price), 0) as price')
            ->selectRaw('COALESCE(SUM(quantity), 0) as quantity')
            ->where('product_id', $this->id)
            ->whereDate('created_at', '<=', $date)
            ->first();

        return $purchase;
    }

    public function total_sales($date)
    {
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = ' . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_sales_valuation($date)
    {
        // Use Query Builder for better readability and security
        $sale = DB::table('sales_product')
            ->selectRaw('COALESCE(SUM(quantity * price), 0) as price')
            ->selectRaw('COALESCE(SUM(quantity), 0) as quantity')
            ->where('product_id', $this->id)
            ->whereDate('created_at', '<=', $date)
            ->first();

        return $sale;
    }


    public function cp()
    {
        // Fetch the most recent purchase record efficiently
        $p = $this->purchase()->latest('created_at')->first();

        // Return the price or 0 if no purchase record is found
        return $p ? $p->price : 0;
    }

    public function sp()
    {
        // Fetch the most recent sale record efficiently
        $p = $this->sale()->latest('created_at')->first();

        // Return the price or fallback to the product's own price if no sale record is found
        return $p ? $p->price : $this->price;
    }

}
