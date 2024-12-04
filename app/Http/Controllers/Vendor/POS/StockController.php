<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use App\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Sales;
use App\PurchaseProduct;
use App\SalesProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Helpers\CurrencyConverter;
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
            ->where('status', "Paid")
            ->whereIn('shop_id', $data['business'])
            ->with('salesProduct')  // Eager load sales products
            ->with('salesService')  // Eager load sales service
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
        // Initialize date and fetch business IDs
        $data['start'] = $request->start ? Carbon::parse($request->start)->startOfDay() : Carbon::now()->subWeek()->startOfDay();
        $data['end'] = $request->end ? Carbon::parse($request->end)->endOfDay() : Carbon::now()->endOfDay();
        $data['business'] = $request->get('business', [get_b()]);
        $date = $request->get('date', date('Y-m-d'));
        $businessIds = $request->get('business', [get_b()]);
    
        // Prepare title based on sorting
        $sort = $request->get('sort');
        $data['title'] = 'Date Range Report';
    
        // Define pagination parameters
        $perPage = 20;
        $page = $request->get('page', 1);
    
        // Fetch products with sales, purchases, and defects pre-aggregated
        $products = Product::whereIn('shop_id', $businessIds)
            ->with([
                'sale' => function ($query) use ($data) {
                    $query->join('sales', 'sales.id', '=', 'sales_product.sales_id')   // Join with the sales table first
                        ->selectRaw('sales_product.product_id, 
                                     SUM(sales_product.quantity) AS total_quantity, 
                                     SUM(sales_product.quantity * sales_product.price) AS total_amount, 
                                   SUM(CASE WHEN sales.type = "TRANSFER" THEN 1 ELSE 0 END) AS transfer_out')

                        ->where('sales.status', 'Paid')                               // Filter for Paid status
                        ->whereDate('sales_product.created_at', '<=', $data['end'])
                        ->whereDate('sales_product.created_at', '>=',  $data['start'])
                        ->groupBy('sales_product.product_id');
                },
                
                'purchase' => function ($query) use ($data) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * price) as total_amount')
                        ->whereDate('created_at', '<=', $data['end'])
                        ->whereDate('created_at', '>=',  $data['start'])
                        ->groupBy('product_id');
                },
                'defect' => function ($query) use ($data) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * amount) as total_amount')
                        ->whereDate('created_at', '<=', $data['end'])
                        ->whereDate('created_at', '>=',  $data['start'])
                        ->groupBy('product_id');
                }
            ])
            ->paginate($perPage, ['*'], 'page', $page)
            ->appends([
                'start' => $data['start']->format('Y-m-d'),
                'end' => $data['end']->format('Y-m-d'),
                'business' => $businessIds
            ]);
         $products = Product::whereIn('shop_id', $businessIds)
            ->with([
                'sale' => function ($query) use ($data) {
                    $query->join('sales', 'sales.id', '=', 'sales_product.sales_id')   // Join with the sales table first
                        ->selectRaw('sales_product.product_id, 
                                     SUM(sales_product.quantity) AS total_quantity, 
                                     SUM(sales_product.quantity * sales_product.price) AS total_amount, 
                                   SUM(CASE WHEN sales.type = "TRANSFER" THEN 1 ELSE 0 END) AS transfer_out')

                        ->where('sales.status', 'Paid')                               // Filter for Paid status
                        ->whereDate('sales_product.created_at', '<=', $data['end'])
                        ->whereDate('sales_product.created_at', '>=',  $data['start'])
                        ->groupBy('sales_product.product_id');
                },
                
                'purchase' => function ($query) use ($data) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * price) as total_amount')
                        ->whereDate('created_at', '<=', $data['end'])
                        ->whereDate('created_at', '>=',  $data['start'])
                        ->groupBy('product_id');
                },
                'defect' => function ($query) use ($data) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * amount) as total_amount')
                        ->whereDate('created_at', '<=', $data['end'])
                        ->whereDate('created_at', '>=',  $data['start'])
                        ->groupBy('product_id');
                }
            ])
            ->paginate($perPage, ['*'], 'page', $page)
            ->appends([
                'start' => $data['start']->format('Y-m-d'),
                'end' => $data['end']->format('Y-m-d'),
                'business' => $businessIds
            ]);
    
        // Initialize totals
        $totals = [
            'quantity' => 0,
            'sold' => 0,
            'purchased' => 0,
            'defected' => 0,
            'profit' => 0,
            'loss' => 0,
            'transfer_in' => 0,
            'transfer_out' => 0,
        ];
    
        // Process each product for valuation report
        foreach ($products as $product) {
            // Calculate CP, SP, and quantities once per product
            $cp = CurrencyConverter::convert($product->cp());
            $sp = CurrencyConverter::convert($product->sp());
            $quantity = $product->C_quantity();
    
            $salesQuantity = $product->sale->sum('total_quantity');
            $purchasesQuantity = $product->purchase->sum('total_quantity');
            $defectsQuantity = $product->defect->sum('total_quantity');
            $transferOutQuantity = $product->transferOutDates($data['start'], $data['end']);
            $transferInQuantity = $product->transferInDates($data['start'], $data['end']);
    
    
            // Only process products with available quantity
            if ($quantity > 0) {
                $totals['quantity'] += $quantity;
                $totals['sold'] += $salesQuantity;
                $totals['purchased'] += $purchasesQuantity;
                $totals['defected'] += $defectsQuantity;
            
                // Calculate profit
                $profit = (($sp - $cp) * $salesQuantity) - ($cp * $defectsQuantity);
                
                // If profit is negative, store it in loss
                if ($profit > 0) {
                   
                    $totals['profit'] += abs($profit); // Store the profit
                    $totals['loss'] += 0;
                } else {
                    $totals['loss'] += abs($profit); // Store the absolute value of the loss
                    $totals['profit'] += 0;
                }
            
               
            
                // Transfer quantities
                $totals['transfer_in'] += $transferInQuantity;
                $totals['transfer_out'] += $transferOutQuantity;
            }

            
            
    
            // Attach calculated data to each product
            $product->average_cp = $cp;
            $product->average_sp = $sp;
            $product->quantity_available = $quantity;
            $product->quantity_sold = $salesQuantity;
            $product->quantity_purchased = $purchasesQuantity;
            $product->quantity_defected = $defectsQuantity;
            $product->valuation_cost = $cp * $quantity;
            $product->valuation_selling = $sp * $quantity;
            $product->transferIn = $transferInQuantity;
            $product->transferOut = $transferOutQuantity;

            $profit = ((($sp - $cp) * $salesQuantity)-($cp * $defectsQuantity));
            if ($profit > 0) {
                $product->profit = abs($profit);
                $product->loss = 0;
            } else{
                $product->profit = 0;
                $product->loss = abs($profit);
            }
            
        }

         // Fetch all products (for overall totals calculation)
    $allProducts = Product::whereIn('shop_id', $businessIds)
        ->with([
            'sale' => function ($query) use ($data) {
                $query->join('sales', 'sales.id', '=', 'sales_product.sales_id')
                    ->selectRaw('sales_product.product_id, 
                                SUM(sales_product.quantity) AS total_quantity, 
                                SUM(sales_product.quantity * sales_product.price) AS total_amount')
                    ->where('sales.status', 'Paid')
                    ->whereBetween('sales_product.created_at', [$data['start'], $data['end']])
                    ->groupBy('sales_product.product_id');
            },
            'purchase' => function ($query) use ($data) {
                $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * price) as total_amount')
                    ->whereBetween('created_at', [$data['start'], $data['end']])
                    ->groupBy('product_id');
            },
            'defect' => function ($query) use ($data) {
                $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * amount) as total_amount')
                    ->whereBetween('created_at', [$data['start'], $data['end']])
                    ->groupBy('product_id');
            }
        ])
        ->get();

    // Initialize overall totals
    $overallTotals = [
        'quantity' => 0,
        'sold' => 0,
        'purchased' => 0,
        'defected' => 0,
        'profit' => 0,
        'loss' => 0,
        'transfer_in' => 0,
        'transfer_out' => 0,
    ];

    // Calculate overall totals
    foreach ($allProducts as $product) {
        $cp = CurrencyConverter::convert($product->cp());
        $sp = CurrencyConverter::convert($product->sp());
        $quantity = $product->C_quantity();

        $salesQuantity = $product->sale->sum('total_quantity');
        $purchasesQuantity = $product->purchase->sum('total_quantity');
        $defectsQuantity = $product->defect->sum('total_quantity');
        $transferOutQuantity = $product->transferOutDates($data['start'], $data['end']);
        $transferInQuantity = $product->transferInDates($data['start'], $data['end']);

        if ($quantity > 0) {
            $overallTotals['quantity'] += $quantity;
            $overallTotals['sold'] += $salesQuantity;
            $overallTotals['purchased'] += $purchasesQuantity;
            $overallTotals['defected'] += $defectsQuantity;

            $profit = (($sp - $cp) * $salesQuantity) - ($cp * $defectsQuantity);
            if ($profit > 0) {
                $overallTotals['profit'] += abs($profit);
            } else {
                $overallTotals['loss'] += abs($profit);
            }

            $overallTotals['transfer_in'] += $transferInQuantity;
            $overallTotals['transfer_out'] += $transferOutQuantity;
        }
    }
    
        // Pass processed products and totals to the view
        return view('vendor.shop.range_stock', [
            'start' => $data['start']->format('Y-m-d'), // Format it for date input fields
            'end' => $data['end']->format('Y-m-d'),
            'business' => $data['business'],
            'title' => $data['title'],
            'products' => $products, // Use paginated products
            'totals' => $totals,
            'overallTotals' => $overallTotals,
        ]);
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
