<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Stores;
class StockController extends Controller{

    public function stock(Request $request){
        $data['date'] = date('Y-m-d');
        if($request->date){
            $data['date'] = $request->date;
        }

        $data['title'] = "Daily profit report ".($request->sort?"sorted by ":'').$request->sort;
        $products = \App\Business::find(get_b())->products();

        if($request->sort == 'name'){
            $products  = $products->orderBy('name','ASC')->where('shop_id',get_b())->get();
        }elseif($request->sort == 'quantity'){
            $products  = $products->orderBy('name','ASC')->where('shop_id',get_b())->get();
        }elseif($request->sort == 'sold'){
            $products = \App\Business::find(get_b())->products()->leftJoin('sales_product','products.id','=','sales_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')->get();
        }elseif($request->sort == 'purchase'){
            $products  = $products->leftJoin('purchase_product','products.id','=','purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(purchase_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')
                ->where('shop_id',get_b())
                ->get();
        }else{
            $products  = $products->orderBy('name','ASC')->where('shop_id',get_b())->get();
        }

        $data['sort'] = $request->sort;
        $data['products'] =  $products;
        return view('vendor.shop.stock')->with($data);
    }

    public function stock_range(Request $request){
        $data['start'] = date('Y-m-d');
        $data['end'] = date('Y-m-d');
        if($request->start){
            $data['start'] = $request->start;
        }

        if($request->end){
            $data['end'] = $request->end;
        }

        $data['title'] = "Date Range Report ".($request->sort?"sorted by ":'').$request->sort;
        $products = \App\Business::find(get_b())->products();

        if($request->sort == 'name'){
            $products  = $products->orderBy('name','ASC')->where('shop_id',get_b())->get();
        }elseif($request->sort == 'quantity'){
            $products  = $products->orderBy('name','ASC')->where('shop_id',get_b())->get();
        }elseif($request->sort == 'sold'){
            $products = \App\Business::find(get_b())->products()->leftJoin('sales_product','products.id','=','sales_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')->get();
        }elseif($request->sort == 'purchase'){
            $products  = $products->leftJoin('purchase_product','products.id','=','purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(purchase_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')
                ->where('shop_id',get_b())
                ->get();
        }else{
            $products  = $products->orderBy('name','ASC')->where('shop_id',get_b())->get();
        }

        $data['sort'] = $request->sort;
        $data['products'] =  $products;
        return view('vendor.shop.range_stock')->with($data);
    }


}
