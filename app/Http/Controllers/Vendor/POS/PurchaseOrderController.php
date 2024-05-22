<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Product;
use App\PurchaseOrder;
use App\PurchaseProduct;
use App\Transactions;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        Log::debug('get_b()');
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];
        $purchaseOrders = \App\Business::find(get_b())->purchaseOrders()->with(['products', 'business']);

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            //            $purchases  = $purchases->where('supplier', 'like', '%' . $search['q'] . '%')->orWhere('id', 'like', '%' . $search['q'] . '%');

            $purchaseOrders = $purchaseOrders->with(['products', 'business']);
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $purchaseOrders = $purchaseOrders->where('updated_at', '>=', Carbon::make($search['from']));
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $purchaseOrders = $purchaseOrders->where('updated_at', '<=', Carbon::make($search['to'])->addDay());
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }
        $data['search'] = $search;
        $data['title'] = 'All Purchase Orders from ' . Carbon::make($search['from']) . ' to '
            . Carbon::make($search['to']);
        $data['purchase_orders'] = $purchaseOrders->orderBy('updated_at', 'DESC')->where('business_id', get_b())->paginate($search['limit']);

        //        return view('vendor.shop.purchase.index')->with($data);
        return view('vendor.shop.purchase_orders')->with($data);
    }

    public function create()
    {
    }

    public function store()
    {

        Log::debug('get_b()ssss');
        $products = Product::where('shop_id', get_b())->get();

        if (count($products) == 0) {
            session()->flash('error', 'Please Add Products to this business');

            return redirect()->to(route('user.shop.products.index'));
        }
        $purchase_order = PurchaseOrder::create([
            'user_id' => Auth::id(),
            'business_id' => get_b(),
        ]);
        $final = [];
        $total = 0;
        foreach ($products as $product) {
            $quantity = $product->C_quantity();
            if ($product->min != null && $product->min >= $quantity) {
                $last_price = 0;
                $last_purchase = PurchaseProduct::where('product_id', $product->id)->latest()->first();
                if (!empty($last_purchase)) {
                    $last_price = $last_purchase->price;
                } else {
                    $last_price = $product->price;
                }
                if (empty($product->max)) {
                    if ($product->min - $quantity == 0) {
                        $product->quantity = 1; // put max quantity
                    } else {
                        $product->quantity = $product->min - $product->C_quantity();
                    }
                } else {
                    $product->quantity = $product->max - $product->C_quantity();
                }

                $product->price = CurrencyConverter::invert($last_price);
                $product->sum_price = $product->min * (CurrencyConverter::invert($last_price));

                DB::table('product_purchase_order')->insert([
                    'product_id' => $product->id,
                    'quantity' => $product->quantity,
                    'purchase_order_id' => $purchase_order->id,
                    'price' => $last_price,
                ]);
                $total += $product->quantity * $last_price;
                array_push($final, $product);
            }
        }
        $purchase_order->total = $total;
        $purchase_order->save();
        Session::put('purchase_order', $final);

        return $this->show($purchase_order->id);
    }

    public function show($purchase_order_id)
    {
        $data['title'] = 'Purchase Order';
        if ($purchase_order_id == 'session') {
            $products = Product::where('shop_id', get_b())->get();
            if (count($products) == 0) {
                session()->flash('error', 'Please Add Products to this business');

                return redirect()->to(route('user.shop.products.index'));
            }
            $products = Session::get('purchase_order');
            if (empty($products)) {
                return redirect()->to('/pos/stocks/purchase/order');
            }
        } else {
            $purchase_order = PurchaseOrder::findOrFail($purchase_order_id);

            foreach ($purchase_order->products as $product) {
                Log::debug($product->pivot);
                $product->price = $product->pivot->price;
                $product->quantity = $product->pivot->quantity;
                $product->sum_price = $product->pivot->sum_price;
            }
            $products = $purchase_order->products->sortBy('name');
            Session::put('purchase_order', $products);
            Session::put('purchase_order_id', $purchase_order->id);
        }

        return view('vendor.shop.purchase_order')->with($data);

        return redirect('/pos/stock/vendor/purchase_order');
    }

    public function edit($purchase_order_id)
    {
        $data['title'] = 'Add & Update Purchase Order';
        $purchase_order = PurchaseOrder::findOrFail($purchase_order_id);

        foreach ($purchase_order->products as $product) {
            Log::debug($product->pivot);
            $product->price = $product->pivot->price;
            $product->quantity = $product->pivot->quantity;
            $product->sum_price = $product->pivot->sum_price;
        }
        Session::put('purchase_order', $purchase_order->products);
        Session::put('purchase_order_id', $purchase_order->id);

        return view('vendor.shop.create_purchase_order')->with($data);
    }

    public function update(Request $request, $purchase_order_id)
    {
        Log::debug($request);
        $products = json_decode($request->value);
        $total = 0;
        $purchase_order = PurchaseOrder::findOrFail($purchase_order_id);
        DB::table('product_purchase_order')
            ->where('purchase_order_id', $purchase_order_id)
            ->delete();
        foreach ($products as $product) {
            DB::table('product_purchase_order')->insert([
                'product_id' => $product->id,
                'quantity' => $product->quantity,
                'purchase_order_id' => $purchase_order->id,
                'price' => CurrencyConverter::invert($product->price),
            ]);
            $total += $product->quantity * (CurrencyConverter::invert($product->price));
        }
        $purchase_order->total = $total;
        $purchase_order->save();

        return $this->show($purchase_order_id);
    }

    public function destroy($purchase_order_id)
    {
        $purchase_order = PurchaseOrder::findOrFail($purchase_order_id);
        DB::table('product_purchase_order')->where('purchase_order_id', $purchase_order_id)->delete();
        $purchase_order->delete();
        session()->flash('success', 'Purchase Order Deleted');

        return redirect()->route('user.shop.purchase_order.index');
    }

    public function purchaseOrderPurchase($purchase_order_id)
    {
        $data = [];
        $name = 'Default Client';
        $purchase_order = PurchaseOrder::findOrFail($purchase_order_id);
        $total = 0;
        foreach ($purchase_order->products as $product) {
            Log::debug($product->pivot);
            $product->price = $product->pivot->price;
            $product->quantity = $product->pivot->quantity;
            $product->sum_price = $product->pivot->sum_price;
            $product->expires_on = null;
            $total += $product->quantity * $product->price;

            array_push($data, $product);
        }
        $request = new Request([
            'name' => $name,
            'data' => json_encode($data),
            'amount' => $total,
        ]);
        $purchase_order->status = 'PURCHASED';
        $purchase_order->save();

        return $this->storePurchase($request);

        return redirect()->route('user.shop.purchase.store', $request);
    }

    public function storePurchase(Request $request)
    {
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'nullable',
            'data' => 'required',
        ]);

        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', 'Add at list one product to cart');
        }
        try {
            \DB::beginTransaction();
            $date = new \DateTime();
            $slug = \Hash::make($request->name . $date->format('Y-m-d H:i:s'));

            $purchase = new \App\Purchase();
            $purchase->slug = str_replace('/', '', $slug);
            $purchase->shop_id = get_b();
            $purchase->seller_id = \Auth::user()->id;
            $purchase->amount = 0;
            if ($request->name) {
                $purchase->supplier = $request->name;
            }

            if ($request->date) {
                $purchase->created_at = $request->date . ' 00:00:00';
            }

            if ($request->date) {
                $purchase->updated_at = $request->date . ' 00:00:00';
            }
            $purchase->save();

            $data = json_decode($request->data);
            $total = 0;
            foreach ($data as $d) {
                $pProduct = new PurchaseProduct();
                $pProduct->purchase_id = $purchase->id;
                $pProduct->product_id = $d->id;
                $pProduct->quantity = $d->quantity;
                $pProduct->expires_on = $d->expires_on;
                $pProduct->price = $d->price;
                if ($request->date) {
                    $pProduct->created_at = $request->date;
                }
                $pProduct->save();
                $total += $d->quantity * $d->price;
            }
            $purchase->amount = $total;
            $purchase->save();

            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = \Auth::user()->id;
            $transaction['type_id'] = 2;
            $transaction['slug'] = $purchase->slug;
            Transactions::create($transaction);
            \DB::commit();

            return redirect()->to(route('user.shop.purchase.index'))->with('success', 'Purchase saved successfully');
        } catch (\Exception $e) {
            \DB::rollback();
            echo $e;
        }
    }
}
