<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use App\Product;
use App\Sales;
use App\PurchaseProduct;
use App\SalesProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class StockController extends Controller
{
    public function stock(Request $request)
    {
        Log::debug($request);

        // Set the date and business defaults
        $data['date'] = $request->date ?? date('Y-m-d');
        $data['business'] = $request->business ?? [get_b()];

        // Sorting and title preparation
        $sort = $request->get('sort');
        $data['sort'] = $sort;
        $data['title'] = 'Daily profit report' . ($sort ? ' sorted by ' . $sort : '');

        // Step 1: Fetch sales with status 'paid' for the selected date and business
        $salesForDate = Sales::whereDate('created_at', $data['date'])
            ->where('status', 'paid')
            ->whereIn('shop_id', $data['business'])
            ->with('salesProduct')  // Eager load sales products
            ->get();

        // Step 2: Extract product IDs from the sales
        $productIds = $salesForDate->pluck('salesProduct.*.product_id')->flatten()->unique();
        
        if ($productIds->isEmpty()) {
            // If no sales, return early with empty data
            $data['products'] = collect(); // Empty collection
            $data['transfer_in'] = (object) ['quantity' => 0, 'price' => 0];
            $data['transfer_out'] = (object) ['quantity' => 0, 'price' => 0];

            return view('vendor.shop.stock')->with($data);
        }

        // Step 3: Fetch products based on the extracted product IDs
        $productsQuery = Product::whereIn('id', $productIds)
            ->whereIn('shop_id', $data['business']);

        // Apply sorting based on request
        if ($sort === 'name') {
            $products = $productsQuery->orderBy('name', 'ASC')
                ->selectRaw('name, group_concat(id) as ids')
                ->groupBy('name')
                ->get();
        } elseif ($sort === 'quantity') {
            $products = $productsQuery->orderBy('name', 'ASC')
                ->selectRaw('name, group_concat(id) as ids')
                ->groupBy('name')
                ->get();
        } elseif ($sort === 'sold') {
            $products = $productsQuery
                ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
                ->selectRaw('products.*, COALESCE(SUM(sales_product.quantity), 0) AS total')
                ->selectRaw('group_concat(products.id) as ids')
                ->groupBy('products.name')
                ->orderBy('total', 'desc')
                ->get();
        } elseif ($sort === 'purchase') {
            $products = $productsQuery
                ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
                ->selectRaw('products.*, COALESCE(SUM(purchase_product.quantity), 0) AS total')
                ->selectRaw('group_concat(products.id) as ids')
                ->groupBy('products.name')
                ->orderBy('total', 'desc')
                ->get();
        } else {
            $products = $productsQuery->orderBy('name', 'ASC')
                ->selectRaw('group_concat(id) as ids, name')
                ->groupBy('name')
                ->get();
        }

        // Initialize variables for totals
        $sales = (object) ['quantity' => 0, 'price' => 0];
        $purchase = (object) ['quantity' => 0, 'price' => 0];
        $defect = (object) ['quantity' => 0, 'price' => 0];
        $transfer_in = (object) ['quantity' => 0, 'price' => 0];
        $transfer_out = (object) ['quantity' => 0, 'price' => 0];

        // Step 4: Loop through products and calculate the respective data
        foreach ($products as $productGroup) {
            $ids = explode(',', $productGroup->ids);

            // Eager load related data for all products in the group
            $productsWithRelations = Product::whereIn('id', $ids)
                ->with(['sale', 'purchase', 'defect'])
                ->get();

            foreach ($productsWithRelations as $product) {
                // Calculate sales
                $salesW = $product->t_sales($data['date']);
                $sales->quantity += $salesW->quantity;
                $sales->price += $salesW->price;

                // Check if the sale is a transfer
                foreach ($product->sale as $saleProduct) {
                    $sale = $saleProduct->sales;
                    if ($sale && $sale->type === 'TRANSFER') {
                        $transfer_out->quantity += $salesW->quantity;
                        $transfer_out->price += $salesW->price;
                    }
                }

                // Calculate purchases
                $purchaseW = $product->t_purchase($data['date']);
                $purchase->quantity += $purchaseW->quantity;
                $purchase->price += $purchaseW->price;

                // Check if the purchase is a transfer
                foreach ($product->purchase as $purchaseProduct) {
                    $purchasez = $purchaseProduct->purchase;
                    if ($purchasez && $purchasez->type === 'TRANSFER') {
                        $transfer_in->quantity += $purchaseW->quantity;
                        $transfer_in->price += $purchaseW->price;
                    }
                }
            }
        }

        // Step 5: Pass the data to the view
        $data['transfer_in'] = $transfer_in;
        $data['transfer_out'] = $transfer_out;
        $data['products'] = $products;

        return view('vendor.shop.stock')->with($data);
    }


    public function stock_range(Request $request)
    {
        $data['start'] = $request->start ?? date('Y-m-d');
        $data['end'] = $request->end ?? date('Y-m-d');
        $data['business'] = !empty($request->business) ? $request->business : [get_b()];
        $data['title'] = 'Date Range Report ' . ($request->sort ? 'sorted by ' . $request->sort : '');
    
        $productsQuery = Product::whereIn('shop_id', $data['business'])
        ->with(['sale' => function ($query) use ($data) {
            $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * price) as total_amount')
                ->whereBetween('created_at', [$data['start'], $data['end']])
                ->groupBy('product_id');
        }])
        ->has('sale');

    
        // Build products query based on sort
        switch ($request->sort) {
            case 'sold':
                $products = $productsQuery
                    ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
                    ->selectRaw('products.*, COALESCE(SUM(sales_product.quantity), 0) as total')
                    ->groupBy('products.id')
                    ->orderBy('total', 'desc')
                    ->get();
                break;
            case 'purchase':
                $products = $productsQuery
                    ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
                    ->selectRaw('products.*, COALESCE(SUM(purchase_product.quantity), 0) as total')
                    ->groupBy('products.id')
                    ->orderBy('total', 'desc')
                    ->get();
                break;
            default:
                $products = $productsQuery
                    ->selectRaw('GROUP_CONCAT(id) as ids, name')
                    ->groupBy('products.name')
                    ->orderBy('name', 'ASC')
                    ->get();
                break;
        }
    
        // Initialize totals
        $totals = (object) [
            'sales' => ['quantity' => 0, 'price' => 0],
            'purchase' => ['quantity' => 0, 'price' => 0],
            'defect' => ['quantity' => 0, 'price' => 0],
            'transfer_in' => ['quantity' => 0, 'price' => 0],
            'transfer_out' => ['quantity' => 0, 'price' => 0],
        ];
    
        foreach ($products as $product) {
            $ids = array_unique(explode(',', $product->ids));
    
            foreach ($ids as $id) {
                $productInstance = Product::find($id);
                if (!$productInstance) continue;
    
                // Calculate sales
                $salesW = $productInstance->total_sales_range($data['start'], $data['end']);
                $totals->sales['quantity'] += $salesW->quantity;
                $totals->sales['price'] += $salesW->price;
    
                // Handle transfer out
                if ($salesW->quantity > 0) {
                    $transfer_out_entries = SalesProduct::where('product_id', $id)->with('sale')->get();
                    foreach ($transfer_out_entries as $entry) {
                        if ($entry->sale && $entry->sale->type === 'TRANSFER') {
                            $totals->transfer_out['quantity'] += $salesW->quantity;
                            $totals->transfer_out['price'] += $salesW->price;
                        }
                    }
                }
    
                // Calculate purchases
                $purchaseW = $productInstance->total_purchases_range($data['start'], $data['end']);
                $totals->purchase['quantity'] += $purchaseW->quantity;
                $totals->purchase['price'] += $purchaseW->price;
    
                // Handle transfer in
                if ($purchaseW->quantity > 0) {
                    $transfer_in_entries = PurchaseProduct::where('product_id', $id)->with('purchase')->get();
                    foreach ($transfer_in_entries as $entry) {
                        if ($entry->purchase && $entry->purchase->type === 'TRANSFER') {
                            $totals->transfer_in['quantity'] += $purchaseW->quantity;
                            $totals->transfer_in['price'] += $purchaseW->price;
                        }
                    }
                }
            }
        }
    
        $data['sort'] = $request->sort;
        $data['products'] = $products;
        $data['transfer_in'] = (object) $totals->transfer_in;
        $data['transfer_out'] = (object) $totals->transfer_out;
    
        return view('vendor.shop.range_stock', $data);
    }
    

    public function purchaseOrder()
    {
        $data['title'] = 'Purchase Order';
        $products = Product::where('shop_id', get_b())->get();
        if (count($products) == 0) {
            session()->flash('error', 'Please Add Products to this business');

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
            session()->flash('error', 'Please Add Products to this business');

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
            'from' => Carbon::now()->subWeek(),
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
        $data['title'] = 'All Purchase Orders from ' . Carbon::make($search['from']) . ' to '
            . Carbon::make($search['to']);
        $data['purchase_orders'] = $purchaseOrders->orderBy('updated_at', 'DESC')->where('business_id', get_b())->paginate($search['limit']);

        return view('vendor.shop.purchase_orders')->with($data);
    }
}
