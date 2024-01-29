<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class StockController extends Controller
{
    public function stock(Request $request)
    {
//        return $request;
        Log::debug($request);
        $data['date'] = date('Y-m-d');
        $data['business'] = [get_b()];
        if ($request->date) {
            $data['date'] = $request->date;
        }

        $data['title'] = "Daily profit report " . ($request->sort ? "sorted by " : '') . $request->sort;
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }
        $products = Product::whereIn('shop_id', $data['business']);


        if ($request->sort == 'name') {
            $products = $products->orderBy('name', 'ASC')
                ->groupBy('products.name')
                ->whereIn('shop_id', $data['business'])
                ->selectRaw('name as name')
                ->selectRaw('group_concat(id) as ids')
                ->get();
        } elseif ($request->sort == 'quantity') {
            $products = $products->orderBy('name', 'ASC')
                ->whereIn('shop_id', $data['business'])
                ->selectRaw('group_concat(id) as ids')
                ->groupBy('products.name')
                ->selectRaw('name as name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        } elseif ($request->sort == 'sold') {
            $products = $products = Product::whereIn('shop_id', $data['business'])
                ->groupBy('products.name')
                ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
                ->selectRaw('name as names')
                ->selectRaw('group_concat(products.id) as ids')
                ->orderBy('total', 'desc')->get();
        } elseif ($request->sort == 'purchase') {
            $products = $products->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(purchase_product.quantity),0) total')
                ->selectRaw('group_concat(products.id) as ids')
                ->groupBy('products.name')
                ->orderBy('total', 'desc')
                ->selectRaw('name as name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        } else {
            $products = $products->orderBy('name', 'ASC')
                ->selectRaw('group_concat(id) as ids')
                ->selectRaw('name as name')
                ->groupBy('products.name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        }

        $data['sort'] = $request->sort;
        $data['products'] = $products;
//        return $data['products'];
        $loss = 0;
        $sales = ['quantity' => 0, 'price' => 0];
        $purchase = ['quantity' => 0, 'price' => 0];
        $defect = ['quantity' => 0, 'price' => 0];
        $totalPQuantity = 0;
        $loss = 0;
        $profit = 0;
        $sales = (object) $sales;
        $purchase = (object) $purchase;
        $defect = (object) $defect;
        $transfer_in = (object) ['quantity' => 0, 'price' => 0];
        $transfer_out = (object) ['quantity' => 0, 'price' => 0];
        foreach ($products as $k => $product) {
            $ids = collect(explode(',', $product->ids));
            $ids = $ids->unique()->all();

            foreach ($ids as $index => $id) {
                $product = \App\Product::find($id);
                $salesW = $product->t_sales($data['date']);
                $sales->quantity += $salesW->quantity;
                $sales->price += $salesW->price;


                $salesProductEntries = \App\SalesProduct::where('product_id', $id)->get();
                $salesIds = $salesProductEntries->pluck('sales_id')->toArray();
                foreach ($salesIds as $salemId) {
                    $sale = \App\Sales::find($salemId);

                    if ($sale && $sale->type === "TRANSFER") {
                        $transfer_out->quantity += $salesW->quantity ;
                        $transfer_out->price += $salesW->price;
                    }
                }

                $purchaseW = $product->t_purchase($data['date']);
                $purchase->quantity += $purchaseW->quantity;
                $purchase->price += $purchaseW->price;

                $purchaseProductEntries = \App\PurchaseProduct::where('product_id', $id)->get();
                $purchaseIds = $purchaseProductEntries->pluck('purchase_id')->toArray();
                foreach ($purchaseIds as $purchaseId) {
                    $purchasez = \App\Purchase::find($purchaseId);

                    if ($purchasez && $purchasez->type === "TRANSFER") {
                        $transfer_in->quantity += $purchaseW->quantity;
                        ;
                        $transfer_in->price += $purchaseW->price;
                    }
                }
            }
        }
        $data['transfer_in'] = $transfer_in;
        $data['transfer_out'] = $transfer_out;
        return view('vendor.shop.stock')->with($data);
    }

    public function daily_sales(Request $request)
    {
//        return $request;
        Log::debug($request);
        $data['date'] = date('Y-m-d');
        $data['business'] = [get_b()];
        if ($request->date) {
            $data['date'] = $request->date;
        }

        $data['title'] = "Daily Sales " . ($request->sort ? "sorted by " : '') . $request->sort;
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }
        $products = Product::whereIn('shop_id', $data['business']);


        if ($request->sort == 'name') {
            $products = $products->orderBy('name', 'ASC')
                ->groupBy('products.name')
                ->whereIn('shop_id', $data['business'])
                ->selectRaw('name as name')
                ->selectRaw('group_concat(id) as ids')
                ->get();
        } elseif ($request->sort == 'quantity') {
            $products = $products->orderBy('name', 'ASC')
                ->whereIn('shop_id', $data['business'])
                ->selectRaw('group_concat(id) as ids')
                ->groupBy('products.name')
                ->selectRaw('name as name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        } elseif ($request->sort == 'sold') {
            $products = $products = Product::whereIn('shop_id', $data['business'])
                ->groupBy('products.name')
                ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
                ->selectRaw('name as names')
                ->selectRaw('group_concat(products.id) as ids')
                ->orderBy('total', 'desc')->get();
        } elseif ($request->sort == 'purchase') {
            $products = $products->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(purchase_product.quantity),0) total')
                ->selectRaw('group_concat(products.id) as ids')
                ->groupBy('products.name')
                ->orderBy('total', 'desc')
                ->selectRaw('name as name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        } else {
            $products = $products->orderBy('name', 'ASC')
                ->selectRaw('group_concat(id) as ids')
                ->selectRaw('name as name')
                ->groupBy('products.name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        }

        $data['sort'] = $request->sort;
        $data['products'] = $products;
//        return $data['products'];
        $loss = 0;
        $sales = ['quantity' => 0, 'price' => 0];
        $purchase = ['quantity' => 0, 'price' => 0];
        $defect = ['quantity' => 0, 'price' => 0];
        $totalPQuantity = 0;
        $loss = 0;
        $profit = 0;
        $sales = (object) $sales;
        $purchase = (object) $purchase;
        $defect = (object) $defect;
        $transfer_in = (object) ['quantity' => 0, 'price' => 0];
        $transfer_out = (object) ['quantity' => 0, 'price' => 0];
        foreach ($products as $k => $product) {
            $ids = collect(explode(',', $product->ids));
            $ids = $ids->unique()->all();

            foreach ($ids as $index => $id) {
                $product = \App\Product::find($id);
                $salesW = $product->t_sales($data['date']);
                $sales->quantity += $salesW->quantity;
                $sales->price += $salesW->price;


                $salesProductEntries = \App\SalesProduct::where('product_id', $id)->get();
                $salesIds = $salesProductEntries->pluck('sales_id')->toArray();
                foreach ($salesIds as $salemId) {
                    $sale = \App\Sales::find($salemId);

                    if ($sale && $sale->type === "TRANSFER") {
                        $transfer_out->quantity += $salesW->quantity ;
                        $transfer_out->price += $salesW->price;
                    }
                }

                $purchaseW = $product->t_purchase($data['date']);
                $purchase->quantity += $purchaseW->quantity;
                $purchase->price += $purchaseW->price;

                $purchaseProductEntries = \App\PurchaseProduct::where('product_id', $id)->get();
                $purchaseIds = $purchaseProductEntries->pluck('purchase_id')->toArray();
                foreach ($purchaseIds as $purchaseId) {
                    $purchasez = \App\Purchase::find($purchaseId);

                    if ($purchasez && $purchasez->type === "TRANSFER") {
                        $transfer_in->quantity += $purchaseW->quantity;
                        ;
                        $transfer_in->price += $purchaseW->price;
                    }
                }
            }
        }
        $data['transfer_in'] = $transfer_in;
        $data['transfer_out'] = $transfer_out;
        return view('vendor.report.daily_sales_report')->with($data);
    }

    public function stock_range(Request $request)
    {
        $data['start'] = date('Y-m-d');
        $data['end'] = date('Y-m-d');
        $data['business'] = [get_b()];
        if ($request->start) {
            $data['start'] = $request->start;
        }

        if ($request->end) {
            $data['end'] = $request->end;
        }

        $data['title'] = "Date Range Report " . ($request->sort ? "sorted by " : '') . $request->sort;
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }
        $products = Product::whereIn('shop_id', $data['business']);

        if ($request->sort == 'name') {
            $products = $products->orderBy('name', 'ASC')
                ->groupBy('products.name')
                ->whereIn('shop_id', $data['business'])
                ->selectRaw('name as name')
                ->selectRaw('group_concat(id) as ids')
                ->get();
        } elseif ($request->sort == 'quantity') {
            $products = $products->orderBy('name', 'ASC')
                ->whereIn('shop_id', $data['business'])
                ->selectRaw('group_concat(id) as ids')
                ->groupBy('products.name')
                ->selectRaw('name as name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        } elseif ($request->sort == 'sold') {
            $products = $products = Product::whereIn('shop_id', $data['business'])
                ->groupBy('products.name')
                ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
                ->selectRaw('name as names')
                ->selectRaw('group_concat(products.id) as ids')
                ->orderBy('total', 'desc')->get();
        } elseif ($request->sort == 'purchase') {
            $products = $products->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(sum(purchase_product.quantity),0) total')
                ->selectRaw('group_concat(products.id) as ids')
                ->groupBy('products.name')
                ->orderBy('total', 'desc')
                ->selectRaw('name as name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        } else {
            $products = $products->orderBy('name', 'ASC')
                ->selectRaw('group_concat(id) as ids')
                ->selectRaw('name as name')
                ->groupBy('products.name')
                ->whereIn('shop_id', $data['business'])
                ->get();
        }


        $data['sort'] = $request->sort;
        $data['products'] = $products;
        $loss = 0;
        $sales = ['quantity' => 0, 'price' => 0];
        $purchase = ['quantity' => 0, 'price' => 0];
        $defect = ['quantity' => 0, 'price' => 0];
        $totalPQuantity = 0;
        $loss = 0;
        $profit = 0;
        $sales = (object) $sales;
        $purchase = (object) $purchase;
        $defect = (object) $defect;
        $transfer_in = (object) ['quantity' => 0, 'price' => 0];
        $transfer_out = (object) ['quantity' => 0, 'price' => 0];
        foreach ($products as $k => $product) {
            $ids = collect(explode(',', $product->ids));
            $ids = $ids->unique()->all();

            foreach ($ids as $index => $id) {
                $product = \App\Product::find($id);
                $salesW = $product->total_sales_range($data['start'], $data['end']);
                $sales->quantity += $salesW->quantity;
                $sales->price += $salesW->price;


                $salesProductEntries = \App\SalesProduct::where('product_id', $id)->get();
                $salesIds = $salesProductEntries->pluck('sales_id')->toArray();
                foreach ($salesIds as $salemId) {
                    $sale = \App\Sales::find($salemId);

                    if ($sale && $sale->type === "TRANSFER") {
                        $transfer_out->quantity += $salesW->quantity ;
                        $transfer_out->price += $salesW->price;
                    }
                }

                $purchaseW = $product->total_purchases_range($data['start'], $data['end']);
                $purchase->quantity += $purchaseW->quantity;
                $purchase->price += $purchaseW->price;

                $purchaseProductEntries = \App\PurchaseProduct::where('product_id', $id)->get();
                $purchaseIds = $purchaseProductEntries->pluck('purchase_id')->toArray();
                foreach ($purchaseIds as $purchaseId) {
                    $purchasez = \App\Purchase::find($purchaseId);

                    if ($purchasez && $purchasez->type === "TRANSFER") {
                        $transfer_in->quantity += $purchaseW->quantity;
                        ;
                        $transfer_in->price += $purchaseW->price;
                    }
                }
            }
        }
        $data['transfer_in'] = $transfer_in;
        $data['transfer_out'] = $transfer_out;
        return view('vendor.shop.range_stock')->with($data);
    }

    public function purchaseOrder()
    {
        $data['title'] = 'Purchase Order';
        $products = Product::where('shop_id', get_b())->get();
        if (count($products) == 0) {
            session()->flash('error', "Please Add Products to this business");

            return redirect()->to(route('user.shop.products.index'));
        }
        $products = Session::get('purchase_order');
        if (empty($products)) {
            return redirect()->to('/pos/stocks/purchase/order');
        }
        return view('vendor.shop.purchase_order')->with($data);
    }

    public function createPurchaseOrder()
    {
        $data['title'] = 'Add & Update Purchase Order';
        $products = Product::where('shop_id', get_b())->get();
        if (count($products) == 0) {
            session()->flash('error', "Please Add Products to this business");

            return redirect()->to(route('user.shop.products.index'));
        }
        return view('vendor.shop.create_purchase_order')->with($data);
    }

    public function storePurchaseOrder(Request $request)
    {
        $value = json_decode($request->value);
        Session::put('purchase_order', $value);

        Log::debug($value[0]->id);
        return $value;
        return $request->value;
    }

    public function allPurchaseOrders(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek()
        ];
        $purchaseOrders = \App\Business::find(get_b())->purchaseOrders();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
//            $purchases  = $purchases->where('supplier', 'like', '%' . $search['q'] . '%')->orWhere('id', 'like', '%' . $search['q'] . '%');

            $purchaseOrders = $purchaseOrders->with('products');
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
        $data['title'] = "All Purchase Orders from " . Carbon::make($search['from']) . " to "
            . Carbon::make($search['to']);
        $data['purchase_orders'] = $purchaseOrders->orderBy('updated_at', 'DESC')->where('business_id', get_b())->paginate($search['limit']);
        return view('vendor.shop.purchase_orders')->with($data);
    }
}
