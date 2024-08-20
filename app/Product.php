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

    public function C_quantity()
    {

        return $this->purchases() - $this->sales() - $this->defects();
    }

    public function I_quantity()
    {
        return $this->purchaseQuantities() - $this->salesQuantities() - $this->defectQuantities();
    }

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

    public function t_morning_sales($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');

            return $this->total_morning_sales_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');

            return $this->total_morning_sales_range($date, $date);
        }
    }

    public function t_noon_sales($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');

            return $this->total_noon_sales_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');

            return $this->total_noon_sales_range($date, $date);
        }
    }

    public function t_night_sales($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');

            return $this->total_night_sales_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');

            return $this->total_night_sales_range($date, $date);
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

    public function sale()
    {
        return $this->hasMany(SalesProduct::class, 'product_id');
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
        $sale = DB::select('SELECT sum(quantity*amount) as price, sum(quantity) as quantity FROM defects_products where product_id = ' . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_defects_valuation($date)
    {
        $sale = DB::select('SELECT sum(quantity*amount) as price, sum(quantity) as quantity FROM defects_products where product_id = ' . $this->id . " && Date(created_at) <= '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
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
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = ' . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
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

    public function total_night_sales_range($start, $end)
    {
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity
                FROM sales_product
                WHERE product_id = ' . $this->id . "
                AND Date(created_at) >= '" . $start . "'
                AND Date(created_at) <= '" . $end . "'
                AND Hour(created_at) >= 21
                AND MINUTE(created_at) > 01
                AND SECOND(created_at) > 01
                AND Hour(created_at) <= 6
                AND MINUTE(created_at) <= 59
                AND SECOND(created_at) <= 59")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_sales_rangeWT($start, $end)
    {
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = ' . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_purchases_range($start, $end)
    {
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = ' . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale == null ? 0 : $sale;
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
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = ' . $this->id . " && Date(created_at) <= '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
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
        $sale = DB::select('SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = ' . $this->id . " && Date(created_at) <= '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function cp()
    {
        $p = $this->purchase()->orderBy('created_at', 'DESC')->first();

        return $p ? $p->price : 0;
    }

    public function sp()
    {
        $p = $this->sale()->orderBy('created_at', 'DESC')->first();

        return $p ? $p->price : $this->price;
    }
}
