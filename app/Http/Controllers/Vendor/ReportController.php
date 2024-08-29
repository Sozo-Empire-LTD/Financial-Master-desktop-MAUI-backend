<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\BusinessAllow;
use App\Category;
use App\Expenses;
use App\Http\Controllers\Controller;
use App\Income;
use App\Product;
use App\PurchaseProduct;
use App\SalesProduct;
use App\TransactionType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $businessId = get_b(); // Get the currently logged-in business ID

            $businessAllow = BusinessAllow::where('business_id', $businessId)->first();

            if ($businessAllow && $businessAllow->see_reports === 'YES') {
                return $next($request);
            }

            abort(403, 'You Do Not Have Permission.');
        });

        $this->middleware('permission:see_reports');

    }

    /**
     * Summary of expenses.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function expenses(Request $request)
    {
        $search = [
            'q' => $request->get('q', ''),
            'category' => $request->get('category', 'All Categories'),
            'limit' => $request->get('limit', 20),
            'to' => $request->get('to', Carbon::now()->toDateString()),
            'from' => $request->get('from', Carbon::now()->startOfWeek()->subWeek()->toDateString()),
            'month' => $request->get('month'),
            'year' => $request->get('year'),
            'date_filter_type' => $request->get('date_filter_type', 'range'),
            'business' => $request->get('business', [get_b()]),
        ];
        $data['business'] = get_b();

        $expenses = Business::find(get_b())->expenses();

        // Filter by category if specified and not 'All Categories'

        if ($request->has('category') && $request->get('category') !== 'All Categories') {
            $search['category'] = $request->get('category');
            $expenses->where('expenses_category', $search['category']);
        }

        if ($request->has('q')) {
            $search['q'] = $request->get('q');
            $expenses->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search['q'] . '%')
                    ->orWhere('comment', 'like', '%' . $search['q'] . '%');
            });
        }

        if ($search['date_filter_type'] == 'period' && $search['month'] && $search['year']) {
            // Filter by period (month and year)
            $search['from'] = Carbon::create($search['year'], $search['month'], 1)->startOfMonth()->toDateString();
            $search['to'] = Carbon::create($search['year'], $search['month'], 1)->endOfMonth()->toDateString();
            $expenses->whereBetween('created_at', [$search['from'], $search['to']]);
        } else {
            // Filter by range (from and to dates)
            if ($request->has('from') && $request->get('from')) {
                $search['from'] = $request->get('from');
                // Adjusted the date comparison by using 'greater than or equal to' operator and start of day for the 'from' date
                $expenses->whereDate('created_at', '>=', Carbon::parse($search['from'])->startOfDay());
            }

            // Filter by 'to' date if specified and not null
            if ($request->has('to') && $request->get('to')) {
                $search['to'] = $request->get('to');
                // Adjusted the date comparison by using 'less than or equal to' operator and end of day for the 'to' date
                $expenses->whereDate('created_at', '<=', Carbon::parse($search['to'])->endOfDay());
            }
        }

        // Apply pagination and retrieve the filtered expenses
        $data['search'] = $search;
        $data['title'] = 'All Expenses from ';
        $data['expenses'] = $expenses->paginate($search['limit']);

        return view('vendor.report.expense_report')->with($data);
    }

    /**
     * Summary of income.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function income(Request $request)
    {
        $search = [
            'q' => $request->get('q', ''),
            'category' => $request->get('category', 'All Categories'),
            'limit' => $request->get('limit', 50),
            'to' => $request->get('to', Carbon::now()->toDateString()),
            'from' => $request->get('from', Carbon::now()->startOfWeek()->subWeek()->toDateString()),
            'month' => $request->get('month'),
            'year' => $request->get('year'),
            'date_filter_type' => $request->get('date_filter_type', 'range'),
            'business' => $request->get('business', [get_b()]),
        ];

        $data['business'] = get_b();

        $incomes = Business::find(get_b())->incomes();

        // Filter by category if specified and not 'All Categories'
        if ($search['category'] !== 'All Categories') {
            $incomes->where('income_category', $search['category']);
        }

        // Filter by search query 'q'
        if ($search['q']) {
            $incomes->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search['q'] . '%')
                      ->orWhere('comment', 'like', '%' . $search['q'] . '%');
            });
        }

        // Handle date filter type
        if ($search['date_filter_type'] == 'period' && $search['month'] && $search['year']) {
            // Filter by period (month and year)
            $search['from'] = Carbon::create($search['year'], $search['month'], 1)->startOfMonth()->toDateString();
            $search['to'] = Carbon::create($search['year'], $search['month'], 1)->endOfMonth()->toDateString();
            $incomes->whereBetween('created_at', [$search['from'], $search['to']]);
        } else {
            // Filter by range (from and to dates)
            if ($request->has('from') && $request->get('from')) {
                $search['from'] = $request->get('from');
                // Adjusted the date comparison by using 'greater than or equal to' operator and start of day for the 'from' date
                $incomes->whereDate('created_at', '>=', Carbon::parse($search['from'])->startOfDay());
            }

            // Filter by 'to' date if specified and not null
            if ($request->has('to') && $request->get('to')) {
                $search['to'] = $request->get('to');
                // Adjusted the date comparison by using 'less than or equal to' operator and end of day for the 'to' date
                $incomes->whereDate('created_at', '<=', Carbon::parse($search['to'])->endOfDay());
            }
        }

        // Apply pagination and retrieve the filtered incomes
        $data['search'] = $search;
        $data['title'] = 'All Income from ';
        $data['value1'] = $this->net_sales2(Carbon::now());
        $data['incomes'] = $incomes->paginate($search['limit']);

        return view('vendor.report.income_report')->with($data);
    }

    /**
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function sales(Request $request)
    {

        $search = [
            'to' => Carbon::now()->format('Y-m-d'),
            'from' => Carbon::now()->subWeek()->format('Y-m-d'),
        ];

        $now = Carbon::now()->addDay()->toDateString();
        $data['value1'] = $this->net_sales2(Carbon::now());
        $data['value2'] = $this->net_sales3(Carbon::now()->endOfWeek()->subWeek()->toDateString(), $now);
        $data['value3'] = $this->net_sales3(Carbon::now()->startOfMonth()->toDateString(), $now);

        $data['business'] = [get_b()];
        $data['busdat'] = [get_b()];
        $products = Product::whereIn('shop_id', $data['business']);

        if (!empty($request->from)) {
            $search['from'] = $request->get('from');
            $products = $products->whereDate('created_at', '>=', $search['from']);
        }

        if (!empty($request->to)) {
            $search['to'] = $request->get('to');
            $products = $products->whereDate('created_at', '<=', $search['to']);
        }

        Log::debug($search);

        $data['search'] = $search;
        if (!empty($request->business)) {
            $data['business'] = [];
            $data['busdat'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
                array_push($data['busdat'], $id);
            }
        }

        $data['title'] = ucwords('Sales report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');

        $data['products'] = Product::whereIn('shop_id', $data['business'])
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get(
                [
                    DB::raw('name as name'),
                    DB::raw('shop_id as shop_id'),
                    DB::raw('date(created_at) as date'),
                    DB::raw('group_concat(id) as ids'),
                    DB::raw('COUNT(*) as "number"'),
                    DB::raw('SUM(quantity) as "quantity"'),
                    DB::raw('SUM(price) as "price"'),
                ]
            );

        // dd($search);
        // return $data['products'];
        return view('vendor.report.sales_report')->with($data);
    }

    public function transfers(Request $request)
    {
        $search = [
            'to' => Carbon::now()->format('Y-m-d'),
            'from' => Carbon::now()->subWeek()->format('Y-m-d'),
        ];
        $selectedDayNumeric = Business::getSelectedDayNumeric();
        $carbonStartOfWeek = Carbon::now()->startOfWeek($selectedDayNumeric);

        $now = Carbon::now()->addDay()->toDateString();
        $data['value1'] = $this->net_transfer_in2(Carbon::now());
        $data['value2'] = $this->net_transfer_in1(Carbon::now()->endOfWeek()->subWeek()->toDateString(), $now);
        $data['value3'] = $this->net_transfer_in1(Carbon::now()->startOfMonth()->toDateString(), $now);

        $data['value4'] = $this->net_transfer_out2(Carbon::now());
        $data['value5'] = $this->net_transfer_out1($carbonStartOfWeek->subWeek()->format('d/m/Y'));
        $data['value6'] = $this->net_transfer_out1(Carbon::now()->startOfMonth()->subMonth()->format('d/m/Y'));

        $data['business'] = [get_b()];
        $products = Product::whereIn('shop_id', $data['business']);

        if (!empty($request->from)) {
            $search['from'] = $request->get('from');
            $products = $products->whereDate('created_at', '>=', $search['from']);
        }

        if (!empty($request->to)) {
            $search['to'] = $request->get('to');
            $products = $products->whereDate('created_at', '<=', $search['to']);
        }

        Log::debug($search);

        $data['search'] = $search;
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        $data['title'] = ucwords('Transfer Report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');

        $data['products'] = Product::whereIn('shop_id', $data['business'])
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get([
                DB::raw('name as name'),
                DB::raw('shop_id as shop_id'),
                DB::raw('date(created_at) as date'),
                DB::raw('group_concat(id) as ids'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(quantity) as "quantity"'),
                DB::raw('SUM(price) as "price"'),
            ]);

        $startDate = Carbon::createFromFormat('Y-m-d', $search['from'])->format('Y-m-d');
        $endDate = Carbon::createFromFormat('Y-m-d', $search['to'])->format('Y-m-d');

        $data['products'] = $data['products']->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);

            $purchasedWithinDateRange = PurchaseProduct::whereIn('product_id', $productIds)
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->whereHas('purchase', function ($query) {
                    $query->where('type', 'Transfer');
                })
                ->get();

            $soldWithinDateRange = SalesProduct::whereIn('product_id', $productIds)
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->whereHas('sale', function ($query) {
                    $query->where('type', 'Transfer');
                })
                ->get();

            $product->purchase_quantity = $purchasedWithinDateRange->sum('quantity');
            $product->purchase_price = $purchasedWithinDateRange->sum('price');

            $product->sales_quantity = $soldWithinDateRange->sum('quantity');
            $product->sales_price = $soldWithinDateRange->sum('price');
            $product->price = $soldWithinDateRange->isNotEmpty() ? $soldWithinDateRange->first()->price : 0;

            return $product;
        });

        return view('vendor.report.transfers_report')->with($data);
    }

    /**
     * Summary of net_sales3.
     * @param mixed $date
     * @param mixed $now
     * @return mixed
     */
    public function net_sales3($date, $now)
    {
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->where('type', '=', 'NORMAL')->selectRaw('COALESCE(sum(amount),0) total')->
                whereDate('created_at', '>=', $date)->
                whereDate('created_at', '<=', $now)
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    /**
     * Summary of net_sales2.
     * @param mixed $date
     * @return mixed
     */
    public function net_sales2($date)
    {
        Log::debug($date);
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->where('type', '=', 'NORMAL')->selectRaw('COALESCE(sum(amount),0) total')->
                whereDate('created_at', $date)
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    public function net_transfer_in1($date, $now)
    {
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->
                whereDate('created_at', '>=', $date)->
                whereDate('created_at', '<=', $now)->
                where('type', 'Transfer')
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    /**
     * Summary of net_sales2.
     * @param mixed $date
     * @return mixed
     */
    public function net_transfer_in2($date)
    {
        Log::debug($date);
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->
                whereDate('created_at', $date)->
                where('type', 'Transfer')
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    public function net_transfer_out1($date)
    {
        $now = Carbon::now()->addDay()->format('d/m/Y');
        $business = Business::find(get_b());

        if ($business) {
            $purchases = $business->purchases()
                ->selectRaw('COALESCE(sum(amount), 0) total')
                ->whereDate('created_at', '>=', Carbon::createFromFormat('d/m/Y', $date))
                ->whereDate('created_at', '<=', Carbon::createFromFormat('d/m/Y', $now)->addDay()->format('Y-m-d'))
                ->where('type', 'Transfer') // Add this line to filter by 'type' = 'Transfer'
                ->get();

            return $purchases->first()->total;
        } else {
            return 0;
        }
    }

    /**
     * Summary of net_purchase2.
     * @param mixed $date
     * @return mixed
     */
    public function net_transfer_out2($date)
    {
        Log::debug($date);
        $business = Business::find(get_b());

        if ($business) {
            $purchases = $business->purchases()
                ->selectRaw('COALESCE(sum(amount), 0) total')
                ->whereDate('created_at', $date)
                ->where('type', 'Transfer') // Add this line to filter by 'type' = 'Transfer'
                ->get();

            return $purchases->first()->total;
        } else {
            return 0;
        }
    }

    /**
     * Summary of purchase.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function purchase(Request $request)
    {
        $search = [
            'to' => Carbon::now()->format('Y-m-d'),
            'from' => Carbon::now()->subWeek()->format('Y-m-d'),
        ];

        $data['business'] = [get_b()];

        Product::whereIn('shop_id', $data['business']);

        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
        }
        $selectedDayNumeric = Business::getSelectedDayNumeric();
        $carbonStartOfWeek = Carbon::now()->startOfWeek($selectedDayNumeric);

        $data['search'] = $search;

        $data['value1'] = $this->net_purchase2(Carbon::now());
        $data['value2'] = $this->net_purchase($carbonStartOfWeek->subWeek()->format('d/m/Y'));
        $data['value3'] = $this->net_purchase(Carbon::now()->startOfMonth()->subMonth()->format('d/m/Y'));

        $data['title'] = ucwords('Purchase report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');

        $startDate = Carbon::createFromFormat('Y-m-d', $search['from'])->format('Y-m-d');
        // Replace with your desired start date
        $endDate = Carbon::createFromFormat('Y-m-d', $search['to'])->format('Y-m-d');
        // Replace with your desired end date

        $data['products'] = Product::where('shop_id', $data['business'])
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get([
                DB::raw('name as name'),
                DB::raw('date(created_at) as date'),
                DB::raw('group_concat(id) as ids'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(quantity) as "quantity"'),
                DB::raw('SUM(price) as "price"'),
            ])
            ->map(function ($product) use ($startDate, $endDate) {

                $purchasedWithinDateRange = $product->where('created_at', '>=', $startDate)->where('created_at', '<=', $endDate)->
                    whereDate(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                    ->get();
                $product->quantity = $purchasedWithinDateRange->sum('pivot.quantity');
                $product->price = $purchasedWithinDateRange->sum('pivot.price');
                $product->number = $purchasedWithinDateRange->count('pivot.number');
                $product->id = $purchasedWithinDateRange->find('pivot.id');

                return $product;
            });

        return view('vendor.report.purchase_report')->with($data);
    }

    /**
     * Summary of net_purchase.
     * @param mixed $date
     * @return mixed
     */
    public function net_purchase($date)
    {
        $now = Carbon::now()->addDay()->format('d/m/Y');
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->purchases()->where('type', '=', 'NORMAL')->selectRaw('COALESCE(sum(amount),0) total')
                ->whereDate('created_at', '>=', Carbon::createFromFormat('d/m/Y', $date))
                ->whereDate('created_at', '<=', Carbon::createFromFormat('d/m/Y', $now)
                    ->addDay()->format('Y-m-d'))
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    /**
     * Summary of net_purchase2.
     * @param mixed $date
     * @return mixed
     */
    public function net_purchase2($date)
    {
        Log::debug($date);
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->purchases()->where('type', '=', 'NORMAL')->selectRaw('COALESCE(sum(amount),0) total')->
                whereDate('created_at', $date)
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    /**
     * Summary of general.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function general(Request $request)
    {
        $search = [
            'to' => date('d/m/Y'),
            'from' => Carbon::now()->subWeek()->format('d/m/Y'),
        ];
        $data['business_a'] = [get_b()];
        if (!empty($request->business)) {
            Log::debug($request->business);
            $data['business_a'] = [];
            foreach ($request->business as $id) {
                array_push($data['business_a'], $id);
            }
        }
        $data['business'] = [get_b()];
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
        }
        if ($request->get('to')) {
            $search['to'] = $request->get('to');
        }
        $data['results'] = TransactionType::all();
        $data['title'] = 'General report';

        return view('vendor.report.general_report')->with($data);
    }

    /**
     * Summary of category.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function category(Request $request)
    {
        $search = [
            'to' => Carbon::now(),
            // date('d/m/Y'),
            'type' => 'income',
            'from' => Carbon::now()->subWeek(),
            // ->format('d/m/Y')
        ];

        $data['business'] = [get_b()];
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
        }
        $search['type'] = $request->get('type', 'income');

        if ($request->get('type', 'income') == 'income') {
            $data['title'] = ucwords('Income category report');

            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'income')->whereHas(
                    'incomes',
                    function ($q) use ($search) {

                        $q->where('created_at', '>=', Carbon::make($search['from'])->format('Y-m-d'))
                            ->where('created_at', '<=', Carbon::make($search['to'])->format('Y-m-d'));
                    }
                )->paginate(20);
        } else {
            $data['title'] = ucwords('Expense category report');
            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'expense')->whereHas('expenses', function ($q) use ($search) {
                    $q->where('created_at', '>=', Carbon::make($search['from'])->format('Y-m-d'))
                        ->where('created_at', '<=', Carbon::make($search['to'])->format('Y-m-d'));
                })->paginate(20);
        }

        $data['search'] = $search;

        return view('vendor.report.category_report')->with($data);
    }

    /**
     * Summary of valuation.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function valuation(Request $request)
    {
        $data['date'] = date('Y-m-d');

        if ($request->date) {
            $data['date'] = $request->date;
        }
        $data['business'] = [get_b()];
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }
        $data['title'] = 'Valuation Report ' . ($request->sort ? 'sorted by ' : '') . $request->sort;
        $products = $products = Product::whereIn('shop_id', $data['business'])
            ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
            ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
            ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
            ->groupBy('products.name')
            ->selectRaw('group_concat(products.id) as ids')
            ->orderBy('products.name', 'ASC')->get();

        $data['products'] = $products;

        //        return $data['products'];
        return view('vendor.report.valuation')->with($data);
    }

    public function daily_sales(Request $request)
    {
        Log::debug($request);
    
        $data['date'] = $request->date ?: date('Y-m-d');
        $data['business'] = $request->business ?: [get_b()];
        $data['title'] = 'Daily Sales ' . ($request->sort ? 'sorted by ' : '') . $request->sort;
    
        // Base query for products
        $productsQuery = Product::whereIn('shop_id', $data['business']);
    
        // Sort and filter based on request
        switch ($request->sort) {
            case 'name':
                $productsQuery = $productsQuery
                    ->orderBy('name', 'ASC')
                    ->groupBy('name')
                    ->selectRaw('name, group_concat(id) as ids');
                break;
    
            case 'quantity':
                $productsQuery = $productsQuery
                    ->orderBy('name', 'ASC')
                    ->groupBy('name')
                    ->selectRaw('name, group_concat(id) as ids');
                break;
    
            case 'sold':
                $productsQuery = $productsQuery
                    ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
                    ->groupBy('products.name')
                    ->selectRaw('products.name as name, group_concat(products.id) as ids, COALESCE(sum(sales_product.quantity),0) as total')
                    ->orderBy('total', 'desc');
                break;
    
            case 'purchase':
                $productsQuery = $productsQuery
                    ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
                    ->groupBy('products.name')
                    ->selectRaw('products.name as name, group_concat(products.id) as ids, COALESCE(sum(purchase_product.quantity),0) as total')
                    ->orderBy('total', 'desc');
                break;
    
            default:
                $productsQuery = $productsQuery
                    ->orderBy('name', 'ASC')
                    ->groupBy('name')
                    ->selectRaw('name, group_concat(id) as ids');
                break;
        }
    
        $products = $productsQuery->get();
    
        // Initialize data for calculations
        $totals = [
            'sales' => ['quantity' => 0, 'price' => 0],
            'purchase' => ['quantity' => 0, 'price' => 0],
            'transfer_in' => ['quantity' => 0, 'price' => 0],
            'transfer_out' => ['quantity' => 0, 'price' => 0],
        ];
    
        // Process each product
        foreach ($products as $productGroup) {
            $productIds = explode(',', $productGroup->ids);
    
            $productData = Product::whereIn('id', $productIds)
                ->with(['salesProducts', 'purchaseProducts'])
                ->get();
    
            foreach ($productData as $product) {
                $salesData = $product->salesProducts->where('created_at', $data['date']);
                $purchaseData = $product->purchaseProducts->where('created_at', $data['date']);
    
                // Sales calculations
                $salesQuantity = $salesData->sum('quantity');
                $salesPrice = $salesData->sum('price');
                $totals['sales']['quantity'] += $salesQuantity;
                $totals['sales']['price'] += $salesPrice;
    
                // Purchase calculations
                $purchaseQuantity = $purchaseData->sum('quantity');
                $purchasePrice = $purchaseData->sum('price');
                $totals['purchase']['quantity'] += $purchaseQuantity;
                $totals['purchase']['price'] += $purchasePrice;
    
                // Transfer calculations
                foreach ($salesData as $sale) {
                    if ($sale->sales->type === 'TRANSFER') {
                        $totals['transfer_out']['quantity'] += $sale->quantity;
                        $totals['transfer_out']['price'] += $sale->price;
                    }
                }
    
                foreach ($purchaseData as $purchase) {
                    if ($purchase->purchase->type === 'TRANSFER') {
                        $totals['transfer_in']['quantity'] += $purchase->quantity;
                        $totals['transfer_in']['price'] += $purchase->price;
                    }
                }
            }
        }
    
        $data['totals'] = $totals;
        $data['products'] = $products;
        $data['sort'] = $request->sort;
    
        return view('vendor.report.daily_sales_report')->with($data);
    }
    
}
