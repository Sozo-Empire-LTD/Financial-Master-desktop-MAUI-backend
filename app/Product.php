<?php

namespace App;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'name', 'price', 'category_id', 'shop_id', 'description', 'slug', 'logged_by', 'image',
    ];

    public function C_quantity()
    {
        return ($this->purchases() - $this->sales() - $this->defects());
    }

    public function sales()
    {
        $sale = DB::select("SELECT sum(quantity) as total FROM sales_product where product_id = " . $this->id)[0];
        return $sale->total == null ? 0 : $sale->total;
    }

    public function purchases()
    {
        $sale = DB::select("SELECT sum(quantity) as total FROM purchase_product where product_id = " . $this->id)[0];
        return $sale->total == null ? 0 : $sale->total;
    }

    public function defects()
    {
        $sale = DB::select("SELECT sum(quantity) as total FROM defects_products where product_id = " . $this->id)[0];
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
        $sale = DB::select("SELECT sum(quantity*amount) as price, sum(quantity) as quantity FROM defects_products where product_id = " . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_defects_range($start, $end)
    {
        $sale = DB::select("SELECT sum(quantity*amount) as price, sum(quantity) as quantity FROM defects_products where product_id = " . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_sales_range($start, $end)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = " . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_purchases_range($start, $end)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = " . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_purchases($date)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = " . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;
        return $sale;
    }

    public function total_sales($date)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = " . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function cp()
    {
        $p = $this->purchase()->orderBy('created_at', 'DESC')->first();
        return $p ? $p->price :0;
    }

    public function sp()
    {
        $p = $this->sale()->orderBy('created_at', 'DESC')->first();
        return $p ? $p->price : $this->price;
    }



}
