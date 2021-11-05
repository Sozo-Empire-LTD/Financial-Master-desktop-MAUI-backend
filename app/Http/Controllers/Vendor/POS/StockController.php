<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use App\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Stores;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class StockController extends Controller{

    public function stock(Request $request){
//        return $request;
        Log::debug($request);
        $data['date'] = date('Y-m-d');
        $data['business'] = [get_b()];
        if($request->date){
            $data['date'] = $request->date;
        }

        $data['title'] = "Daily profit report ".($request->sort?"sorted by ":'').$request->sort;
        if(!empty($request->business)){
            $data['business'] = [];

            foreach ($request->business as $id){
                array_push($data['business'], $id);
            }
        }
        $products = Product::whereIn('shop_id', $data['business']);


        if($request->sort == 'name'){
            $products  = $products->orderBy('name','ASC')->whereIn('shop_id', $data['business'])->get();
        }elseif($request->sort == 'quantity'){
            $products  = $products->orderBy('name','ASC')->whereIn('shop_id', $data['business'])->get();
        }elseif($request->sort == 'sold'){
            $products = $products = Product::whereIn('shop_id', $data['business'])->leftJoin('sales_product','products.id','=','sales_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')->get();
        }elseif($request->sort == 'purchase'){
            $products  = $products->leftJoin('purchase_product','products.id','=','purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(purchase_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')
                ->whereIn('shop_id', $data['business'])
                ->get();
        }else{
            $products  = $products->orderBy('name','ASC')->whereIn('shop_id', $data['business'])->get();
        }

        $data['sort'] = $request->sort;
        $data['products'] =  $products;
        return view('vendor.shop.stock')->with($data);
    }

    public function stock_range(Request $request){
        $data['start'] = date('Y-m-d');
        $data['end'] = date('Y-m-d');
        $data['business'] = [get_b()];
        if($request->start){
            $data['start'] = $request->start;
        }

        if($request->end){
            $data['end'] = $request->end;
        }

        $data['title'] = "Date Range Report ".($request->sort?"sorted by ":'').$request->sort;
        if(!empty($request->business)){
            $data['business'] = [];

            foreach ($request->business as $id){
                array_push($data['business'], $id);
            }
        }
        $products = Product::whereIn('shop_id', $data['business']);

        if($request->sort == 'name'){
            $products  = $products->orderBy('name','ASC')->whereIn('shop_id', $data['business'])->get();
        }elseif($request->sort == 'quantity'){
            $products  = $products->orderBy('name','ASC')->whereIn('shop_id', $data['business'])->get();
        }elseif($request->sort == 'sold'){
            $products = Product::whereIn('shop_id', $data['business'])->leftJoin('sales_product','products.id','=','sales_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')->get();
        }elseif($request->sort == 'purchase'){
            $products  = $products->leftJoin('purchase_product','products.id','=','purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(purchase_product.quantity),0) total')
                ->groupBy('products.id')
                ->orderBy('total','desc')
                ->whereIn('shop_id', $data['business'])
                ->get();
        }else{
            $products  = $products->orderBy('name','ASC')->whereIn('shop_id', $data['business'])->get();
        }

        $data['sort'] = $request->sort;
        $data['products'] =  $products;
        return view('vendor.shop.range_stock')->with($data);
    }

    public function purchaseOrder(){
        $data['title'] = 'Purchase Order';
        $products = Product::where('shop_id', get_b())->get();
        if(count($products) == 0){
            session()->flash('error', "Please Add Products to this business");

            return redirect()->to(route('user.shop.products.index'));
        }
        $products = Session::get('purchase_order');
        if(empty($products)){
            return redirect()->to('/pos/stocks/purchase/order');
        }
        return view('vendor.shop.purchase_order')->with($data);
    }

    public function createPurchaseOrder(){
        $data['title'] = 'Add & Update Purchase Order';
        $products = Product::where('shop_id', get_b())->get();
        if(count($products) == 0){
            session()->flash('error', "Please Add Products to this business");

            return redirect()->to(route('user.shop.products.index'));
        }
        return view('vendor.shop.create_purchase_order')->with($data);
    }

    public function storePurchaseOrder(Request $request){
        $value = json_decode($request->value);
        Session::put('purchase_order', $value);

        Log::debug($value[0]->id);
        return $value;
        $value = $request->value;
        return $value;
    }


}
