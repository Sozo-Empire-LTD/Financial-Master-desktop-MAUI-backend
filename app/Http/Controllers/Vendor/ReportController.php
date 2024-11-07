<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\BusinessAllow;
use App\Category;
use App\Expenses;
use App\Http\Controllers\Controller;
use App\Income;
use App\Sales;
use App\Purchase;
use App\Product;
use App\PurchaseProduct;
use App\SalesProduct;
use App\ServicePlan;
use App\SalesService;
use App\Service;
use App\DefectsProduct;
use App\TransactionType;
use App\Helpers\CurrencyConverter;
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
        // Initialize search parameters
        $search = [
            'q' => $request->get('q', ''),
            'category' => $request->get('category', 'All Categories'),
            'limit' => min($request->get('limit', 20), 50), // Limit to a max of 50
            'to' => $request->get('to', Carbon::now()->toDateString()),
            'from' => $request->get('from', Carbon::now()->startOfWeek()->subWeek()->toDateString()),
            'month' => $request->get('month'),
            'year' => $request->get('year'),
            'date_filter_type' => $request->get('date_filter_type', 'range'),
            'business' => $request->get('business', [get_b()]),
        ];

        $businessId = get_b();
        $businessa = Business::find($businessId);
        $expensesQuery = $businessa->expenses();

        // Filter by category if specified
        if ($search['category'] !== 'All Categories') {
            $expensesQuery->where('expenses_category', $search['category']);
        }

        // Filter by search query (optimize with full-text search if possible)
        if (!empty($search['q'])) {
            $expensesQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search['q'] . '%')
                    ->orWhere('comment', 'like', '%' . $search['q'] . '%');
            });
        }

        // Handle date filtering
        if ($search['date_filter_type'] == 'period' && !empty($search['month']) && !empty($search['year'])) {
            $startOfMonth = Carbon::create($search['year'], $search['month'])->startOfMonth();
            $endOfMonth = Carbon::create($search['year'], $search['month'])->endOfMonth();
            $expensesQuery->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
        } else {
            $fromDate = Carbon::parse($search['from'])->startOfDay();
            $toDate = Carbon::parse($search['to'])->endOfDay();
            $expensesQuery->whereBetween('created_at', [$fromDate, $toDate]);
        }

        // Calculate total amount before pagination
        $total = $expensesQuery->clone()->sum('amount'); // Clone to avoid modifying the original query

        // Paginate expenses
        $expenses = $expensesQuery->paginate($search['limit']);

        // Get expense categories
        $expensecata = $businessa->x_categories;
        $currencyCode = CurrencyConverter::getCurrencyCode();
        $netPurch = CurrencyConverter::convert(net_purchases(get_b()));
        $netExp = CurrencyConverter::convert(net_expense(get_b()));
        $totExp = $netPurch +  $netExp;

        // Prepare data for the view
        $data = [
            'business' => $businessId,
            'businessa' => $businessa,
            'search' => $search,
            'title' => 'All Expenses from ' . Carbon::parse($search['from'])->format('d M, Y')
                        . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
            'expenses' => $expenses,
            'total' => $total,
            'expensecata' => $expensecata,
            'currencyCode' => $currencyCode,
            'netPurch' => $netPurch,
            'netExp' => $netExp,
            'totExp' => $totExp,
        ];

        return view('vendor.report.expense_report')->with($data);
    }

    
    
    


    /**
     * Summary of income.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function income(Request $request)
    {
        // Initialize search parameters
        $search = [
            'q' => $request->get('q', ''),
            'category' => $request->get('category', 'All Categories'),
            'limit' => $request->get('limit', 50),
            'to' => $request->get('to', Carbon::now()->toDateString()),
            'from' => $request->get('from', Carbon::now()->startOfWeek()->subWeek()->toDateString()),
            'month' => $request->get('month'),
            'year' => $request->get('year'),
            'date_filter_type' => $request->get('date_filter_type', 'range'),
            'business' => $request->get('business', [get_b()]), // Simplified to reuse businessId
        ];

        // Store business ID once
        $businessId = get_b();
        $data['business'] = $businessId;

        // Start the query for incomes (optional: eager load relationships if necessary)
        $incomes = Business::find($businessId)->incomes();
        $data['businessa'] = Business::find($businessId);

        // Filter by category if specified and not 'All Categories'
        if ($search['category'] !== 'All Categories') {
            $incomes->where('income_category', $search['category']);
        }

        // Filter by search query 'q'
        if (!empty($search['q'])) {
            $incomes->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search['q'] . '%')
                    ->orWhere('comment', 'like', '%' . $search['q'] . '%');
            });
        }

        // Handle date filter type
        if ($search['date_filter_type'] == 'period' && $search['month'] && $search['year']) {
            // Filter by period (month and year)
            $fromDate = Carbon::create($search['year'], $search['month'], 1)->startOfMonth();
            $toDate = Carbon::create($search['year'], $search['month'], 1)->endOfMonth();
            $incomes->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            // Filter by range (from and to dates)
            $fromDate = !empty($search['from']) ? Carbon::parse($search['from'])->startOfDay() : null;
            $toDate = !empty($search['to']) ? Carbon::parse($search['to'])->endOfDay() : null;

            if ($fromDate) {
                $incomes->whereDate('created_at', '>=', $fromDate);
            }
            if ($toDate) {
                $incomes->whereDate('created_at', '<=', $toDate);
            }
        }

        // Apply pagination and retrieve the filtered incomes
        $data['value1'] = $this->net_income2(Carbon::now()) + $this->net_sales2(Carbon::now()) ;

        $data['currencyCode'] = CurrencyConverter::getCurrencyCode();

        $data['netSales'] = CurrencyConverter::convert((\App\Business::find(get_b())->isServiceShop()) ? net_salesa(get_b()) : net_sales(get_b()) );
        $data['netIncome'] = CurrencyConverter::convert(net_income(get_b()));
        $data['todIncome'] = CurrencyConverter::convert($data['value1']);

        $data['search'] = $search;
        $data['title'] = 'All Income from ';
       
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
    
        if (!empty($request->from)) {
            $search['from'] = $request->get('from');
        }
    
        if (!empty($request->to)) {
            $search['to'] = $request->get('to');
        }
    
        $data['business'] = [get_b()];
        $data['businessa'] = Business::find(get_b());
    
        if (!empty($request->business)) {
            $data['business'] = $request->business;
        }
    
        // Fetch sales within the date range and businesses
        $sales = Sales::whereIn('shop_id', $data['business'])
        ->whereDate('created_at', '>=', $search['from'])
        ->whereDate('created_at', '<=', $search['to'])
        ->with(['salesProduct.product']) // Eager load the associated products
        ->with(['salesService.service']) // Eager load the associated services
        ->get();

        // Extract unique product IDs from sales records
        $productIds = $sales->flatMap(function ($sale) {
            return $sale->salesProduct->pluck('product_id');
        })->unique();
        $serviceIds = $sales->flatMap(function ($sale) {
            return $sale->salesService->pluck('service_id');
        })->unique();
    
        // Fetch associated products, ensuring no duplicates
        $products = Product::whereIn('id', $productIds)->get();
        $services = Service::whereIn('id', $serviceIds)->get();
    
        // Fetch SalesProduct records within the period for each product
        $salesProducts = SalesProduct::whereIn('product_id', $productIds)
            ->whereHas('sale', function ($query) use ($search) {
                $query->whereDate('created_at', '>=', $search['from'])
                      ->whereDate('created_at', '<=', $search['to']);
            })
            ->get()
            ->groupBy('product_id');

        $salesServices = SalesService::whereIn('service_id', $serviceIds)
            ->whereHas('sale', function ($query) use ($search) {
                $query->whereDate('created_at', '>=', $search['from'])
                      ->whereDate('created_at', '<=', $search['to']);
            })
            ->get()
            ->groupBy('service_id');
    
        // Aggregate sales data for each product
        if (\App\Business::find(get_b())->isServiceShop()){
            $aggregatedData = $services->map(function ($service) use ($salesServices) {
                $serviceSales = $salesServices->get($service->id, collect());

                
        
                return [
                    'service' => $service,
                    'total_quantity' => $serviceSales->count(),
                    'avg_price' => $serviceSales->avg('price'),
                    'total_sales' => $serviceSales->sum(function ($saleService) {
                        return $saleService->price * $saleService->quantity;
                    }),
                ];
            });

            $data['servicesData'] = $aggregatedData;

        }else{
            $aggregatedData = $products->map(function ($product) use ($salesProducts) {
                $productSales = $salesProducts->get($product->id, collect());

                
        
                return [
                    'product' => $product,
                    'total_quantity' => $productSales->sum('quantity'),
                    'avg_price' => $productSales->avg('price'),
                    'total_sales' => $productSales->sum(function ($saleProduct) {
                        return $saleProduct->price * $saleProduct->quantity;
                    }),
                ];
            });

            $data['productsData'] = $aggregatedData;

        }
           

        $data['currencyCode'] = CurrencyConverter::getCurrencyCode();
    
        // Prepare data for the view
        $data['search'] = $search;
        $data['title'] = ucwords('Sales report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');
        
        
        

      
        $now = Carbon::now()->addDay()->toDateString();
        $data['value1'] = $this->net_sales2(Carbon::now());
        $data['value2'] = $this->net_sales3(Carbon::now()->endOfWeek()->subWeek()->toDateString(), $now);
        $data['value3'] = $this->net_sales3(Carbon::now()->startOfMonth()->toDateString(), $now);
        $data['busdat'] = $data['business'];
    
        return view('vendor.report.sales_report')->with($data);
    }
    

    public function transfers(Request $request)
    {
        // Define default search dates
        $defaultFrom = Carbon::now()->subWeek()->format('Y-m-d');
        $defaultTo = Carbon::now()->format('Y-m-d');
    
        // Get search dates from request or use defaults
        $search = [
            'from' => $request->get('from', $defaultFrom),
            'to' => $request->get('to', $defaultTo),
        ];
    
        $startDate = $search['from'];
        $endDate = $search['to'];
        $data['businessa'] = Business::find(get_b());
        $data['currencyCode'] = CurrencyConverter::getCurrencyCode();

    
        // Calculate necessary values
        $now = Carbon::now()->addDay()->toDateString();
        $selectedDayNumeric = Business::getSelectedDayNumeric();
        $carbonStartOfWeek = Carbon::now()->startOfWeek($selectedDayNumeric);
    
        $data['value1'] = CurrencyConverter::convert($this->net_transfer_in2(Carbon::now()));
        $data['value2'] = CurrencyConverter::convert($this->net_transfer_in1(Carbon::now()->endOfWeek()->subWeek()->toDateString(), $now));
        $data['value3'] = CurrencyConverter::convert($this->net_transfer_in1(Carbon::now()->startOfMonth()->toDateString(), $now));
    
        $data['value4'] = CurrencyConverter::convert($this->net_transfer_out2(Carbon::now()));
        $data['value5'] = CurrencyConverter::convert($this->net_transfer_out1($carbonStartOfWeek->subWeek()->format('d/m/Y')));
        $data['value6'] = CurrencyConverter::convert($this->net_transfer_out1(Carbon::now()->startOfMonth()->subMonth()->format('d/m/Y')));
       
    
        // Get business IDs from request or default
        $businessIds = $request->get('business', [get_b()]);
    
        // Fetch product data
        $data['products'] = Product::whereIn('shop_id', $businessIds)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->select(
                'name',
                'shop_id',
                DB::raw('DATE(created_at) as date'),
                DB::raw('GROUP_CONCAT(id) as ids'),
                DB::raw('COUNT(*) as number'),
                DB::raw('SUM(quantity) as quantity'),
                DB::raw('SUM(price) as price')
            )
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get();
    
        // Debug search parameters
        Log::debug($search);
                $data['search'] =$search;
        // Title for the report
        $data['title'] = ucwords('Transfer Report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');
    
        // Map additional data to products
        $data['products'] = $data['products']->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);
    
            // Get purchase data within date range
            $purchasedWithinDateRange = PurchaseProduct::whereIn('product_id', $productIds)
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->whereHas('purchase', function ($query) {
                    $query->where('type', 'Transfer');
                })
                ->get();
    
            // Get sales data within date range
            $soldWithinDateRange = SalesProduct::whereIn('product_id', $productIds)
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->whereHas('sale', function ($query) {
                    $query->where('type', 'Transfer');
                })
                ->get();
    
            // Calculate quantities and prices
            $product->purchase_quantity = $purchasedWithinDateRange->sum('quantity');
            $product->purchase_price = $purchasedWithinDateRange->sum('price');
    
            $product->sales_quantity = $soldWithinDateRange->sum('quantity');
            $product->sales_price = $soldWithinDateRange->sum('price');
            $product->price = $soldWithinDateRange->isNotEmpty() ? $soldWithinDateRange->first()->price : 0;
    
            return $product;
        });
    
        // Return view with data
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
            $sales = $business->sales()->whereIn('type', ['NORMAL', 'SERVICE'])->selectRaw('COALESCE(sum(amount),0) total')->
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
            $sales = $business->sales()->whereIn('type', ['NORMAL', 'SERVICE'])->selectRaw('COALESCE(sum(amount),0) total')->
                whereDate('created_at', $date)
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

   

    public function net_income2($date)
    {
        Log::debug($date);
        $business = Business::find(get_b());
        
        if ($business) {
            // Fetch total income from the Income table based on the business ID and date
            $total_income = Income::where('business_id', $business->id)
                ->whereDate('created_at', $date)
                ->sum('amount');

            return $total_income; // Return the total income
        } else {
            return 0; // Return 0 if the business is not found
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
        // Define default search dates
        $defaultFrom = Carbon::now()->subWeek()->format('Y-m-d');
        $defaultTo = Carbon::now()->format('Y-m-d');
    
        // Get search dates from request or use defaults
        $search = [
            'from' => $request->get('from', $defaultFrom),
            'to' => $request->get('to', $defaultTo),
        ];
    
        // Get business IDs from request or default
        $businessIds = $request->get('business', [get_b()]);
    
        // Calculate necessary values
        $selectedDayNumeric = Business::getSelectedDayNumeric();
        $carbonStartOfWeek = Carbon::now()->startOfWeek($selectedDayNumeric);
    
        $data['value1'] = $this->net_purchase2(Carbon::now());
        $data['value2'] = $this->net_purchase($carbonStartOfWeek->subWeek()->format('d/m/Y'));
        $data['value3'] = $this->net_purchase(Carbon::now()->startOfMonth()->subMonth()->format('d/m/Y'));
    
        $data['title'] = ucwords('Purchase report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');
    
        $startDate = Carbon::createFromFormat('Y-m-d', $search['from'])->format('Y-m-d');
        // Set endDate to end of the specified day
        $endDate = Carbon::createFromFormat('Y-m-d', $search['to'])->endOfDay()->format('Y-m-d H:i:s');
    
        // Fetch and process products
        $products = Product::whereIn('shop_id', $businessIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get([
                'name',
                DB::raw('DATE(created_at) as date'),
                DB::raw('GROUP_CONCAT(id) as ids'),
                DB::raw('COUNT(*) as number'),
                DB::raw('SUM(quantity) as quantity'),
                DB::raw('SUM(price) as price'),
            ]);
    
        // Process additional data for each product
        $data['products'] = $products->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);
    
            // Fetch purchase data within date range
            $purchasedWithinDateRange = PurchaseProduct::whereIn('product_id', $productIds)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('purchase', function ($query) {
                    $query->where('type', 'Purchase');
                })
                ->get();
    
            // Calculate aggregated data
            $product->quantity = $purchasedWithinDateRange->sum('quantity');
            $product->price = $purchasedWithinDateRange->sum('price');
            $product->number = $purchasedWithinDateRange->count();
    
            return $product;
        });
    
        $data['search'] = $search;
        $data['business'] = $businessIds;
    
        // Return view with data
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
        // Initialize search parameters
        $now = Carbon::now();
        $search = [
            'to' => $request->get('to', $now->format('d/m/Y')),
            'from' => $request->get('from', $now->subWeek()->format('d/m/Y')),
            'month' => $request->get('month'),
            'year' => $request->get('year'),
            
        ];

        
    
        // Fetch business IDs from request or use default
        $businessIds = $request->get('business', [get_b()]);
    
        // Prepare data for view
        $data = [
            'business_a' => $businessIds,
            'business' => $businessIds,
            'results' => TransactionType::all(),
            'title' => 'General report',
            'search' => $search,
        ];
    
        return view('vendor.report.general_report', $data);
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

        $type = $request->get('type', 'income'); // Get the type or default to 'income'

        if ($type === 'income') {
            $data['title'] = 'Income Category Report';
            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'income')
                ->whereHas('incomes', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from'])->format('Y-m-d'),
                        Carbon::make($search['to'])->format('Y-m-d')
                    ]);
                })->paginate(20);
        
        } elseif ($type === 'service') {
            $data['title'] = 'Service Category Report';
            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'service')
                ->whereHas('services', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from'])->format('Y-m-d'),
                        Carbon::make($search['to'])->format('Y-m-d')
                    ]);
                })->paginate(20);
        
        } else {
            $data['title'] = 'Expense Category Report';
            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'expense')
                ->whereHas('expenses', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from'])->format('Y-m-d'),
                        Carbon::make($search['to'])->format('Y-m-d')
                    ]);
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
        // Initialize date and fetch business IDs
        $date = $request->get('date', date('Y-m-d'));
        $businessIds = $request->get('business', [get_b()]);
    
        // Prepare title based on sorting
        $sort = $request->get('sort');
        $title = 'Valuation Report' . ($sort ? ' sorted by ' . $sort : '');
    
        // Define pagination parameters
        $perPage = 20;
        $page = $request->get('page', 1);
    
        // Fetch products with sales, purchases, and defects pre-aggregated
        $products = Product::whereIn('shop_id', $businessIds)
            ->with([
                'sale' => function ($query) use ($date) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * price) as total_amount')
                        ->whereDate('created_at', '<=', $date)
                        ->groupBy('product_id');
                },
                'purchase' => function ($query) use ($date) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * price) as total_amount')
                        ->whereDate('created_at', '<=', $date)
                        ->groupBy('product_id');
                },
                'defect' => function ($query) use ($date) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * amount) as total_amount')
                        ->whereDate('created_at', '<=', $date)
                        ->groupBy('product_id');
                }
            ])
            ->paginate($perPage, ['*'], 'page', $page)
            ->appends([
                'date' => $date,
                'business' => $businessIds
            ]);
    
        // Initialize totals
        $totals = [
            'quantity' => 0,
            'sold' => 0,
            'purchased' => 0,
            'defected' => 0,
            'valuation' => 0,
            'selling_valuation' => 0,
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
    
            // Only process products with available quantity
            if ($quantity > 0) {
                $totals['quantity'] += $quantity;
                $totals['sold'] += $salesQuantity;
                $totals['purchased'] += $purchasesQuantity;
                $totals['defected'] += $defectsQuantity;
                $totals['valuation'] += $cp * $quantity;
                $totals['selling_valuation'] += $sp * $quantity;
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
        }
        $currencyCode = CurrencyConverter::getCurrencyCode();
    
        // Pass processed products and totals to the view
        return view('vendor.report.valuation', [
            'date' => $date,
            'business' => $businessIds,
            'title' => $title,
            'products' => $products,
            'totals' => $totals,
            'currencyCode' => $currencyCode,
        ]);
    }
    
    

    
    
    
    
    

    public function daily_sales(Request $request)
    {
        // Fetch the date from the request
        $date = $request->input('date', date('Y-m-d'));
        $data['date'] = $date;
        $data['business'] = [get_b()];
    
        if ($request->has('business')) {
            $data['business'] = $request->input('business');
        }
    
        $title = 'Daily Sales For ' . Carbon::parse($date)->format('j F Y');
    
        if(!(\App\Business::find(get_b())->isServiceShop())){

        
            // Retrieve sales for the specified date, eager load products to avoid N+1 issue
            $sales = Sales::whereDate('created_at', $date)
                ->where('status', 'paid')
                ->where('shop_id', get_b())
                ->with('products')
                ->get();
        
            // Define time ranges
            $timeRanges = [
                'morning' => ['07:00:00', '14:00:00'],
                'afternoon' => ['14:00:00', '21:00:00'],
                'night' => ['21:00:00', '07:00:00'],
            ];
        
            // Filter sales based on time ranges using one-time Carbon parsing
            $salesByTimeRange = function($sales, $startTime, $endTime) {
                return $sales->filter(function ($sale) use ($startTime, $endTime) {
                    $saleTime = Carbon::parse($sale->created_at)->format('H:i:s');
                    if ($startTime < $endTime) {
                        return $saleTime >= $startTime && $saleTime < $endTime;
                    } else {
                        return $saleTime >= $startTime || $saleTime < $endTime;
                    }
                });
            };
        
            $salesMorning = $salesByTimeRange($sales, $timeRanges['morning'][0], $timeRanges['morning'][1]);
            $salesAfternoon = $salesByTimeRange($sales, $timeRanges['afternoon'][0], $timeRanges['afternoon'][1]);
            $salesNight = $salesByTimeRange($sales, $timeRanges['night'][0], $timeRanges['night'][1]);
        
            // Define function to get product details and calculate totals in one query
            $getProductDetailsAndTotals = function ($sales) use ($date) {
                $productIds = $sales->flatMap(function ($sale) {
                    return $sale->products->pluck('id');
                })->unique();
        
                // Bulk query to get sales, purchases, and defects for the products
                $salesData = SalesProduct::whereIn('product_id', $productIds)
                    ->whereDate('created_at', $date)
                    ->selectRaw('product_id, COUNT(*) as sales_count, AVG(price) as avg_price, SUM(price) as sum_price')
                    ->groupBy('product_id')
                    ->get()->keyBy('product_id');
        
                $purchasesData = PurchaseProduct::whereIn('product_id', $productIds)
                    ->whereDate('created_at', $date)
                    ->selectRaw('product_id, COUNT(*) as purchase_count')
                    ->groupBy('product_id')
                    ->get()->keyBy('product_id');
        
                $defectsData = DefectsProduct::whereIn('product_id', $productIds)
                    ->whereDate('created_at', $date)
                    ->selectRaw('product_id, COUNT(*) as defects_count')
                    ->groupBy('product_id')
                    ->get()->keyBy('product_id');
        
                // Create product details with totals
                $products = Product::whereIn('id', $productIds)->get()->map(function ($product) use ($salesData, $purchasesData, $defectsData) {
                    $product->average_price = optional($salesData->get($product->id))->avg_price;
                    $product->number_of_sales = optional($salesData->get($product->id))->sales_count ?? 0;
                    $product->number_of_purchases = optional($purchasesData->get($product->id))->purchase_count ?? 0;
                    $product->number_of_defects = optional($defectsData->get($product->id))->defects_count ?? 0;
                    $product->num_sum_price = optional($salesData->get($product->id))->sum_price ?? 0;
        
                    return $product;
                });
        
                // Calculate totals
                $totalSold = $products->sum('number_of_sales');
                $totalPurchased = $products->sum('number_of_purchases');
                $totalDefects = $products->sum('number_of_defects');
                $totalAmount = $products->sum('num_sum_price');
        
                return [
                    'products' => $products,
                    'totalSold' => $totalSold,
                    'totalPurchased' => $totalPurchased,
                    'totalDefects' => $totalDefects,
                    'totalAmount' => $totalAmount,
                ];
            };
        
            // Get product details and totals for each time range
            $morningData = $getProductDetailsAndTotals($salesMorning);
            $afternoonData = $getProductDetailsAndTotals($salesAfternoon);
            $nightData = $getProductDetailsAndTotals($salesNight);
        
            // Prepare the data to be passed to the view
            $data = [
                'salesMorning' => $salesMorning,
                'salesAfternoon' => $salesAfternoon,
                'salesNight' => $salesNight,
                'productsMorning' => $morningData['products'],
                'productsAfternoon' => $afternoonData['products'],
                'productsNight' => $nightData['products'],
                'totalSoldMorning' => $morningData['totalSold'],
                'totalPurchasedMorning' => $morningData['totalPurchased'],
                'totalDefectsMorning' => $morningData['totalDefects'],
                'totalAmountMorning' => $morningData['totalAmount'],

                'totalSoldAfternoon' => $afternoonData['totalSold'],
                'totalPurchasedAfternoon' => $afternoonData['totalPurchased'],
                'totalDefectsAfternoon' => $afternoonData['totalDefects'],
                'totalAmountAfternoon' => $afternoonData['totalAmount'],

                'totalSoldNight' => $nightData['totalSold'],
                'totalPurchasedNight' => $nightData['totalPurchased'],
                'totalDefectsNight' => $nightData['totalDefects'],
                'totalAmountNight' => $nightData['totalAmount'],
                'date' => $date,
                'title' => $title,
            ];
        }else{
                // Retrieve sales for the specified date, eager load products to avoid N+1 issue
                $sales = Sales::whereDate('created_at', $date)
                ->where('status', 'paid')
                ->where('shop_id', get_b())
                ->where('type', "SERVICE")
                ->with('services')
                ->get();
        
            // Define time ranges
            $timeRanges = [
                'morning' => ['07:00:00', '14:00:00'],
                'afternoon' => ['14:00:00', '21:00:00'],
                'night' => ['21:00:00', '07:00:00'],
            ];
        
            // Filter sales based on time ranges using one-time Carbon parsing
            $salesByTimeRange = function($sales, $startTime, $endTime) {
                return $sales->filter(function ($sale) use ($startTime, $endTime) {
                    $saleTime = Carbon::parse($sale->created_at)->format('H:i:s');
                    if ($startTime < $endTime) {
                        return $saleTime >= $startTime && $saleTime < $endTime;
                    } else {
                        return $saleTime >= $startTime || $saleTime < $endTime;
                    }
                });
            };
        
            $salesMorning = $salesByTimeRange($sales, $timeRanges['morning'][0], $timeRanges['morning'][1]);
            $salesAfternoon = $salesByTimeRange($sales, $timeRanges['afternoon'][0], $timeRanges['afternoon'][1]);
            $salesNight = $salesByTimeRange($sales, $timeRanges['night'][0], $timeRanges['night'][1]);
        
            // Define function to get product details and calculate totals in one query
            $getProductDetailsAndTotals = function ($sales) use ($date) {
                $serviceIds = $sales->flatMap(function ($sale) {
                    return $sale->services->pluck('id');
                })->unique();
        
                // Bulk query to get sales, purchases, and defects for the products
                $salesData = SalesService::whereIn('service_id', $serviceIds)
                    ->whereDate('created_at', $date)
                    ->selectRaw('service_id, COUNT(*) as sales_count, AVG(price) as avg_price, SUM(price) as sum_price')
                    ->groupBy('service_id')
                    ->get()->keyBy('service_id');
        
                
        
                // Create service details with totals
                $services = Service::whereIn('id', $serviceIds)->get()->map(function ($service) use ($salesData) {
                    $service->average_price = optional($salesData->get($service->id))->avg_price;
                    $service->number_of_sales = optional($salesData->get($service->id))->sales_count ?? 0;
                   
                    $service->num_sum_price = optional($salesData->get($service->id))->sum_price ?? 0;
        
                    return $service;
                });
        
                // Calculate totals
                $totalSold = $services->sum('number_of_sales');
                $totalPurchased = $services->sum('number_of_purchases');
                $totalDefects = $services->sum('number_of_defects');
                $totalAmount = $services->sum('num_sum_price');
        
                return [
                    'services' => $services,
                    'totalSold' => $totalSold,
                    'totalPurchased' => $totalPurchased,
                    'totalDefects' => $totalDefects,
                    'totalAmount' => $totalAmount,
                ];
            };
        
            // Get service details and totals for each time range
            $morningData = $getProductDetailsAndTotals($salesMorning);
            $afternoonData = $getProductDetailsAndTotals($salesAfternoon);
            $nightData = $getProductDetailsAndTotals($salesNight);
        
            // Prepare the data to be passed to the view
            $data = [
                'salesMorning' => $salesMorning,
                'salesAfternoon' => $salesAfternoon,
                'salesNight' => $salesNight,
                'servicesMorning' => $morningData['services'],
                'servicesAfternoon' => $afternoonData['services'],
                'servicesNight' => $nightData['services'],
                'totalSoldMorning' => $morningData['totalSold'],
                'totalPurchasedMorning' => $morningData['totalPurchased'],
                'totalDefectsMorning' => $morningData['totalDefects'],
                'totalAmountMorning' => $morningData['totalAmount'],

                'totalSoldAfternoon' => $afternoonData['totalSold'],
                'totalPurchasedAfternoon' => $afternoonData['totalPurchased'],
                'totalDefectsAfternoon' => $afternoonData['totalDefects'],
                'totalAmountAfternoon' => $afternoonData['totalAmount'],

                'totalSoldNight' => $nightData['totalSold'],
                'totalPurchasedNight' => $nightData['totalPurchased'],
                'totalDefectsNight' => $nightData['totalDefects'],
                'totalAmountNight' => $nightData['totalAmount'],
                'date' => $date,
                'title' => $title,
            ];
        }
    
        // Return the view with the data
        return view('vendor.report.daily_sales_report')->with($data);
    }
    
    
}
