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
    // Initialize date and fetch business IDs
    $data['start'] = date('Y-m-d');
    $data['end'] = date('Y-m-d');
    $data['business'] = [get_b()]; // Default to current business ID

    // Update start and end dates if provided in the request
    if ($request->start) {
        $data['start'] = $request->start;
    }

    if ($request->end) {
        $data['end'] = $request->end;
    }

    // Prepare title based on sorting
    $data['title'] = 'Date Range Report ' . ($request->sort ? 'sorted by ' : '') . $request->sort;

    // Update business IDs if provided in the request
    if (!empty($request->business)) {
        $data['business'] = [];
        foreach ($request->business as $id) {
            array_push($data['business'], $id);
        }
    }

    // Define pagination parameters
    $perPage = 50;
    $page = $request->get('page', 1); // Default to the first page

    // Fetch products with sales, purchases, and defects pre-aggregated (without pagination)
    $products = Product::whereIn('shop_id', $data['business'])
        ->with([
            'sale' => function ($query) use ($data) {
                $query->selectRaw('product_id, sum(quantity) as total_quantity')
                    ->whereDate('created_at', '>=', $data['start'])
                    ->whereDate('created_at', '<=', $data['end'])
                    ->groupBy('product_id');
            },
            'purchase' => function ($query) use ($data) {
                $query->selectRaw('product_id, sum(quantity) as total_quantity')
                    ->whereDate('created_at', '>=', $data['start'])
                    ->whereDate('created_at', '<=', $data['end'])
                    ->groupBy('product_id');
            },
            'defect' => function ($query) use ($data) {
                $query->selectRaw('product_id, sum(quantity) as total_quantity')
                    ->whereDate('created_at', '>=', $data['start'])
                    ->whereDate('created_at', '<=', $data['end'])
                    ->groupBy('product_id');
            }
        ])
        ->get(); // Get all products without pagination yet

    // Initialize totals
    $totals = [
        'quantity' => 0,
        'sold' => 0,
        'purchased' => 0,
        'defected' => 0,
        'valuation' => 0,
        'selling_valuation' => 0,
        'profit' => 0,
        'loss' => 0,
        'transfer_in' => 0,
        'transfer_out' => 0,
    ];

    // Process each product for valuation report
    $filteredProducts = []; // To hold products that meet the criteria
    foreach ($products as $product) {
        // Calculate CP, SP, and quantities
        $quantity = $product->C_quantity();
        if ($quantity > 0) {
            $cp = CurrencyConverter::convert($product->cp());
            $sp = CurrencyConverter::convert($product->sp());

            $salesQuantity = $product->sale->sum('total_quantity');
            $purchasesQuantity = $product->purchase->sum('total_quantity');
            $defectsQuantity = $product->defect->sum('total_quantity');
            $transferOutQuantity = $product->transferOutDates($data['start'], $data['end']);
            $transferInQuantity = $product->transferInDates($data['start'], $data['end']);

            // Only add product if there is at least one sale, purchase, or defect
            if ($salesQuantity > 0 || $purchasesQuantity > 0 || $defectsQuantity > 0) {
                // Update totals
                $totals['quantity'] += $quantity;
                $totals['sold'] += $salesQuantity;
                $totals['purchased'] += $purchasesQuantity;
                $totals['defected'] += $defectsQuantity;
                $totals['valuation'] += $cp * $quantity;
                $totals['selling_valuation'] += $sp * $quantity;
                $totals['profit'] += ($sp - $cp) * $salesQuantity;
                $totals['loss'] += $cp * $defectsQuantity;
                $totals['transfer_in'] += $transferInQuantity;
                $totals['transfer_out'] += $transferOutQuantity;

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
                $product->profit = ($sp - $cp) * $salesQuantity;
                $product->loss = $cp * $defectsQuantity;

                // Add product to filtered results
                $filteredProducts[] = $product;
            }
        }
    }

    // Paginate filtered products manually
    $paginatedProducts = new LengthAwarePaginator(
        collect($filteredProducts)->forPage($page, $perPage), // Slice the filtered products
        count($filteredProducts), // Total number of filtered products
        $perPage, // Items per page
        $page, // Current page
        ['path' => $request->url(), 'query' => $request->query()] // Pagination query parameters
    );

    // Pass processed products and totals to the view
    return view('vendor.shop.range_stock', [
        'start' => $data['start'],
        'end' => $data['end'],
        'business' => $data['business'],
        'title' => $data['title'],
        'products' => $paginatedProducts, // Use paginated filtered products
        'totals' => $totals,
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
