<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Http\Controllers\Controller;
use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransferController extends Controller
{
    public function index(Request $request){
        $search  = [
            'q' => null,
            'limit' => 20,
            'to' => date('d/m/Y'),
            'from' => Carbon::now()->subWeek()->format('d/m/Y')
        ];
        $sales = \App\Business::find(get_b())->sales();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $sales  = $sales->where('client_name', 'like', '%' . $search['q'] . '%');
        }
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $sales  = $sales->where('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $search['from'])->format('Y-m-d'));
        }


        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $sales  = $sales->where('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $search['to'])->addDay()->format('Y-m-d'));
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        $data['search'] = $search;
        $data['title'] = "All Transfers from ".Carbon::createFromFormat('d/m/Y', $search['from'])->format('d, M Y')." to "
            .Carbon::createFromFormat('d/m/Y', $search['to'])->format('d, M Y');
        $data['sales'] = $sales->orderBy('updated_at','DESC')->paginate($search['limit']);
        return view('vendor.shop.transfers.index')->with($data);
    }



    public function create(){
        $data['title'] = "Create new Transfer";
        return view('vendor.shop.transfers.create')->with($data);
    }

    public function store(Request $request){
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'required',
            'data' => 'required',
        ]);

        if(count(json_decode($request->data)) == 0){
            return redirect()->back()->with('error', "Add at list one product to cart");
        }

        $new_data = [];
        try{
            \DB::beginTransaction();
            $date = new \DateTime();
            $slug = \Hash::make($request->name.$date->format('Y-m-d H:i:s'));
            $sale = new \App\Sales();
            $sale->slug = str_replace("/","",$slug);
            $sale->shop_id = get_b();
            $sale->agent_id= \Auth::user()->id;
            $sale->amount = 0;
            if($request->name){
                $receiver = Business::findOrFail($request->name);
                $sale->client_id = $receiver->id;
                $sale->client_name = $receiver->name;
            }

            if($request->date){
                $sale->created_at = $request->date." 00:00:00";
            }

            $sale->save();
            $data = json_decode($request->data);
            $total = 0;
            foreach($data as $d){
                $pProduct = new \App\SalesProduct();
                $pProduct->sales_id = $sale->id;
                $pProduct->product_id = $d->id;

                $tTheProduct = Product::findOrFail($pProduct->product_id);
                $costPrice = $this->getCostPrice($date, $tTheProduct, $d->quantity );
                Log::debug($costPrice);
                if($costPrice['quantity'] == 0){
                    $pProduct->quantity = $d->quantity;
                }
                else{
                    $pProduct->quantity = $costPrice['quantity'];
                    $tTheProduct->quantity = $d->quantity - $costPrice['quantity'];
                    array_push($new_data, $tTheProduct);
                }
                if($d->quantity > \App\Product::find($d->id)->C_quantity()){
                    return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                }
                $pProduct->price = $costPrice['price'];
                $pProduct->save();
                $total += $pProduct->quantity * $costPrice['price'];
            }

            $sale->amount = $total;
            $sale->save();

            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = \Auth::user()->id;
            $transaction['type_id'] = 1;
            $transaction['slug'] =$sale->slug;
            \App\Transactions::create($transaction);
            \DB::commit();
        }catch(\Exception $e){
            \DB::rollback();
            echo ($e);
        }

        if(count($new_data) != 0){
            $request->merge([
                'data' => json_encode($new_data)
            ]);

            Log::debug('loging new men');
            return $this->store($request);
        }

        return redirect()->to(route('user.shop.transfers.index'))->with('success', "Sales saved successfully");

    }

    public function getCostPrice($date, $product, $quantity){
        $now = Carbon::make($date);
        $date = Carbon::make($date);
        $yesterday = $now->subDay();
        $purchases = $product->purchase()->latest()->get();
        $sales = $product->sale()->whereDate('updated_at','=', $date)->get();
        $defects = $product->total_defects($date)->price;
        $purchase_quantity = $product->total_purchases($date)->quantity;
        $profit = 0;
        $purchase_last_index = null;
        $purchase_quantity_sum = 0;
        $product_left = $product->C_quantityDated($yesterday) + $purchase_quantity;
        $new_purchase_array = collect([]);
        $total_sales_quantity = $sales->pluck('quantity')->sum();
        $total_sales_array = $sales->map(function ($item, $key) {
            return $item->quantity * $item->price;
        });
        $total_sales_price = collect($total_sales_array)->sum();
        foreach ($purchases as $index => $purchase){
            $purchase_quantity_sum += $purchase->quantity;
            if($purchase_quantity_sum >= $product_left){
                $purchase_last_index = $index;
                if($index != 0){
                    $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                    $new_purchase_array->prepend($purchase);
                    break;
                }
                else{
                    $purchase->quantity = $total_sales_quantity;
                    $new_purchase_array->prepend($purchase);
                    break;
                }
            }
            else
                $new_purchase_array->prepend($purchase);
        }

        $purchase_sum_price = 0;
        $purchase_new_sum_quantity = 0;
        foreach ($new_purchase_array as $index => $purchase){
            $new_purchase_sum = $purchase_new_sum_quantity + $purchase->quantity;
            if($new_purchase_sum >= $quantity){
                return ['price' => $purchase->price, 'quantity' => 0];
                break;
            }
            else {
                return ['price' => $purchase->price, 'quantity' => $purchase->quantity];
                $price = $purchase->quantity * $purchase->price;
                $purchase_sum_price += $price;
                $purchase_new_sum_quantity = $new_purchase_sum;
            }
        }
        return $total_sales_price - $purchase_sum_price - $defects;
    }


}
