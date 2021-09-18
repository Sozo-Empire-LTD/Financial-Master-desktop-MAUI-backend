<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

if (!function_exists('get_b')) {
    function get_b()
    {
      $slug = \Session::get('current_business');
       if(\App\Business::whereSlug($slug)->first() == null){
            return null;
        }else{
            return \App\Business::whereSlug($slug)->first()->id;
        }

    }
}

if (!function_exists('net_income')) {
    function net_income($id){
        $business = \App\Business::find($id);
        $incomes = $business->incomes;
        $total = 0;
        foreach($incomes as $income){
            $total += $income->amount;
        }
        return $total;
    }
}

if (!function_exists('net_expense')) {
    function net_expense($id){
        $business = \App\Business::find($id);
        $expenses = $business->expenses;
        $total = 0;
        foreach($expenses as $expense){
            $total += $expense->amount;
        }
        return $total;
    }
}

if (!function_exists('net_sales')) {
    function net_sales($id){
        $business = \App\Business::find($id);
        $sales = $business->sales;
        $total = 0;
        foreach($sales as $sale){
            foreach($sale->salesProduct as $s){
                $total += $s->quantity * $s->price;
            }
        }
        return $total;
    }
}

if (!function_exists('sales')) {
    function sales($id, $from, $to){
        $sales = \App\SalesProduct::where('product_id',$id)
            ->where('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $from))
            ->where('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $to)->addDay()->format('Y-m-d'))
            ->selectRaw('COALESCE(sum(quantity),0) quantity, COALESCE(sum(quantity*price),0) total')
            ->get();
        return $sales->first();
    }
}

if (!function_exists('purchase')) {
    function purchase($id, $from, $to){
        $sales = \App\PurchaseProduct::where('product_id',$id)
            ->where('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $from))
            ->where('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $to)->addDay()->format('Y-m-d'))
            ->selectRaw('COALESCE(sum(quantity),0) quantity, COALESCE(sum(quantity*price),0) total')
            ->get();
        return $sales->first();
    }
}

if (!function_exists('net_purchases')) {
    function net_purchases($id){
        $business = \App\Business::find($id);
        $purchases = $business->purchases;
        $total = 0;
        foreach($purchases as $purchase){
            foreach($purchase->purchaseProduct as $s){
                $total += $s->quantity * $s->price;
            }
        }
        return $total;
    }
}

if (!function_exists('getCategory')) {
    function getCategory($name){
        $business = \App\Business::find(get_b());
        $category = $business->categories()->first();

        $date = new \DateTime();
        $slug = \Hash::make($name.$date->format('Y-m-d H:i:s'));

        if(!$category){
            $category = \App\Category::create([
                'name'=>$name,
                'business_id' => get_b(),
                'description' => '',
                'slug' => str_replace("/","",$slug),
                'type' => 'product',
                'logged_by' => \Auth::user()->id
            ]);
        }

        return $category->id;
    }
}

if (!function_exists('getProfit')) {
    function getProfit($date, $product){
        $purchases = $product->purchase;
        $sales = $product->sale()->whereDate('updated_at','=', $date)->get();
        $defects = $product->total_defects($date)->price;
        $profit = 0;
        $index = 0;
        foreach($sales as $k=>$sale){
            $lastSale = $sale->quantity;
            if( count($purchases) > 0 && $purchases[$index] && $purchases[$index]->quantity >= $sale->quantity ){
                $pPrice = $purchases[$index]->price;
                $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                if($purchases[$index]->quantity == 0){
                    $index += 1;
                }

            }else{
                while(($purchases->count() > $index) && $sale->quantity > 0){
                    if($sale->quantity == 0){
                        break;
                    }elseif($purchases[$index]->quantity <= $sale->quantity){
                        $pPrice = $purchases[$index]->price;
                        $profit += (($purchases[$index]->quantity * $sale->price) - ($purchases[$index]->quantity * $pPrice));
                        $sale->quantity = $sale->quantity - $purchases[$index]->quantity;
                        $purchases[$index]->quantity = 0;
                        $index += 1;
                    }elseif($purchases[$index]->quantity > $sale->quantity){
                        $pPrice = $purchases[$index]->price;
                        $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                        $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                        if($purchases[$index]->quantity == 0){
                            $index += 1;
                        }
                        $sale->quantity = 0;
                    }
                }
            }

        }
        return $profit - $defects;
    }
}

if (!function_exists('getRangeProfit')) {
    function getRangeProfit($start,$end, $product){
        $purchases = $product->purchase()->whereDate('updated_at','<=', $end)->whereDate('updated_at','>=', $start)->get();
        $sales = $product->sale()->whereDate('updated_at','<=', $end)->whereDate('updated_at','>=', $start)->get();
        $defects = $product->total_defects_range($start, $end)->price;
        $profit = 0;
        $index = 0;
        foreach($sales as $k=>$sale){
            $lastSale = $sale->quantity;
            if(count($purchases) > 0 && $purchases[$index]->quantity >= $sale->quantity ){
                $pPrice = $purchases[$index]->price;
                $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                if($purchases[$index]->quantity == 0){
                    $index += 1;
                }
            }else{
                while(($purchases->count() > $index) && $sale->quantity > 0){
                    if($sale->quantity == 0){
                        break;
                    }elseif($purchases[$index]->quantity <= $sale->quantity){
                        $pPrice = $purchases[$index]->price;
                        $profit += (($purchases[$index]->quantity * $sale->price) - ($purchases[$index]->quantity * $pPrice));
                        $sale->quantity = $sale->quantity - $purchases[$index]->quantity;
                        $purchases[$index]->quantity = 0;
                        $index += 1;
                    }elseif($purchases[$index]->quantity > $sale->quantity){
                        $pPrice = $purchases[$index]->price;
                        $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                        $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                        if($purchases[$index]->quantity == 0){
                            $index += 1;
                        }
                        $sale->quantity = 0;
                    }
                }
            }
        }
        return $profit - $defects;
    }
}


