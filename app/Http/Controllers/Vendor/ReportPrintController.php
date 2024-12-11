<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Sales;
use Carbon\Carbon;
use App\Shift;
use App\DefectsProduct;
use App\Product;
use App\Service;
use App\TransactionType;
use App\SalesProduct;
use App\PurchaseProduct;
use App\Helpers\CurrencyConverter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\SalesService;
use App\Business;

class ReportPrintController extends Controller
{
    public function printSalesReportPdf(Request $request)
    {
        // Initialize search criteria with default values
        $search = [
            'to' => Carbon::now()->format('Y-m-d'),
            'from' => Carbon::now()->subWeek()->format('Y-m-d'),
        
        ];

        // Override 'from' and 'to' if provided in the request
        if (!empty($request->from)) {
            $search['from'] = $request->get('from');
        }
        if (!empty($request->to)) {
            $search['to'] = $request->get('to');
        }

        // Handle business selection

        if (!empty($request->business)) {
            $businessIds = $request->business;
        }

        // Fetch sales within the date range
        $sales = Sales::whereIn('shop_id', $businessIds)
            ->whereDate('created_at', '>=', $search['from'])
            ->whereDate('created_at', '<=', $search['to'])
            ->with(['salesProduct.product', 'salesService.service'])
            ->get();

        // Extract product and service IDs from sales
        $productIds = $sales->flatMap(function ($sale) {
            return $sale->salesProduct->pluck('product_id');
        })->unique();
        $serviceIds = $sales->flatMap(function ($sale) {
            return $sale->salesService->pluck('service_id');
        })->unique();

        // Fetch products and services
        $products = Product::whereIn('id', $productIds)->get();
        $services = Service::whereIn('id', $serviceIds)->get();

        // Group sales products and services by their respective IDs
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

        // Prepare aggregated data for products
        $productsData = $products->map(function ($product) use ($salesProducts) {
            $productSales = $salesProducts->get($product->id, collect());
            $totalQuantity = $productSales->sum('quantity');
            $totalSales = $productSales->sum(function ($saleProduct) {
                return $saleProduct->price * $saleProduct->quantity;
            });
            $avgPrice = $totalQuantity > 0 ? $totalSales / $totalQuantity : 0;

            return [
                'product' => $product,
                'total_quantity' => $totalQuantity,
                'avg_price' => $avgPrice,
                'total_sales' => $totalSales,
            ];
        });

        // Prepare aggregated data for services
        $servicesData = $services->map(function ($service) use ($salesServices) {
            $serviceSales = $salesServices->get($service->id, collect());
            $totalQuantity = $serviceSales->sum('quantity');
            $totalSales = $serviceSales->sum(function ($saleService) {
                return $saleService->price * $saleService->quantity;
            });
            $avgPrice = $totalQuantity > 0 ? $totalSales / $totalQuantity : 0;

            return [
                'service' => $service,
                'total_quantity' => $totalQuantity,
                'avg_price' => $avgPrice,
                'total_sales' => $totalSales,
            ];
        });
        $mainbusiness = Business::find(get_b());

        // Prepare overall totals
    
        // Prepare data for the PDF view
        $data = [
            'productsData' => $productsData,
            'servicesData' => $servicesData,
            'businessIds' =>  $businessIds,
            'mainbusiness' => $mainbusiness,
            'search' => $search,
            'title' => 'Sales Report: ' . Carbon::parse($search['from'])->format('d M, Y') . 
                    ' - ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate the PDF using the prepared data
        $pdf = Pdf::loadView('vendor.reportprints.sales_autoreport', $data);

        // Stream the PDF to the browser for viewing
        return $pdf->stream('sales_report_' . now()->format('Ymd_His') . '.pdf');
    }
    public function printPurchaseReportPdf(Request $request)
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


        $data['title'] = ucwords('Purchase report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');

        $startDate = Carbon::createFromFormat('Y-m-d', $search['from'])->format('Y-m-d');
        $endDate = Carbon::createFromFormat('Y-m-d', $search['to'])->endOfDay()->format('Y-m-d H:i:s');

        // Fetch and process products
        $products = Product::whereIn('products.shop_id', $businessIds)
            ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
            ->leftJoin('purchases', 'purchase_product.purchase_id', '=', 'purchases.id')
            ->whereBetween('purchases.created_at', [$startDate, $endDate])
            ->groupBy('products.name')
            ->orderBy('products.name', 'ASC')
            ->get([
                'products.name',
                DB::raw('DATE(purchases.created_at) as date'),
                DB::raw('GROUP_CONCAT(products.id) as ids'),
                DB::raw('COUNT(purchase_product.product_id) as number'),
                DB::raw('SUM(purchase_product.quantity) as quantity'),
                DB::raw('SUM(purchase_product.price) as price')
            ]);

        // Process data for products
        $data['mainbusiness'] = Business::find(get_b());
        $data['products'] = $products->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);

            $purchasedWithinDateRange = PurchaseProduct::whereIn('product_id', $productIds)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('purchase', function ($query) {
                    $query->where('type', "NORMAL");
                })
                ->get();

            $product->quantity = $purchasedWithinDateRange->sum('quantity');
            $product->price = $purchasedWithinDateRange->sum('price');
            $product->number = $purchasedWithinDateRange->count();

            return $product;
        });

        $data['search'] = $search;
        $data['business'] = $businessIds;

        // Generate the PDF using the prepared data
        $pdf = Pdf::loadView('vendor.reportprints.purchase_autoreport', $data);

        // Stream the PDF to the browser for viewing
        return $pdf->stream('Purchase_report_' . now()->format('Ymd_His') . '.pdf');
    }

    public function printIncomeReportPdf(Request $request)
    {
        // Initialize search parameters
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
    
        // Get the current business
        $businessId = get_b();
        $data['business'] = $businessId;
        $data['businessa'] = Business::find($businessId);
    
        // Start the query for incomes
        $incomes = Business::find($businessId)->incomes();
    
        // Apply filters
        if ($search['category'] !== 'All Categories') {
            $incomes->where('income_category', $search['category']);
        }
    
        if (!empty($search['q'])) {
            $incomes->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search['q'] . '%')
                    ->orWhere('comment', 'like', '%' . $search['q'] . '%');
            });
        }
    
        if ($search['date_filter_type'] == 'period' && $search['month'] && $search['year']) {
            $fromDate = Carbon::create($search['year'], $search['month'], 1)->startOfMonth();
            $toDate = Carbon::create($search['year'], $search['month'], 1)->endOfMonth();
            $incomes->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            $fromDate = !empty($search['from']) ? Carbon::parse($search['from'])->startOfDay() : null;
            $toDate = !empty($search['to']) ? Carbon::parse($search['to'])->endOfDay() : null;
    
            if ($fromDate) {
                $incomes->whereDate('created_at', '>=', $fromDate);
            }
            if ($toDate) {
                $incomes->whereDate('created_at', '<=', $toDate);
            }
        }
    
       
    
            $data['incomes'] = $incomes->orderBy('created_at', 'asc')->get(); // Fetch all results
       
    
        // Calculate additional data
        $data['currencyCode'] = CurrencyConverter::getCurrencyCode();
        $data['netSales'] = CurrencyConverter::convert(Business::find(get_b())->isServiceShop() ? net_salesa(get_b()) : net_sales(get_b()));
        $data['netIncome'] = CurrencyConverter::convert(net_income(get_b()));
        $data['mainbusiness'] = Business::find(get_b());
        $data['search'] = $search;
        $data['title'] = ucwords('Income report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');
        $data['overall'] = $incomes->sum('amount'); // Sum all amounts
    
        // Load the view for PDF generation
        $pdf = Pdf::loadView('vendor.reportprints.income_autoreport', $data);
    
        // Stream the PDF to the browser for viewing
        return $pdf->stream('Income_report_' . now()->format('Ymd_His') . '.pdf');
    }
    
    public function printExpenseReportPdf(Request $request)
    {
        // Initialize search parameters
        $search = [
            'q' => $request->get('q', ''),
            'category' => $request->get('category', 'All Categories'),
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
    
        // Log to debug category filter
        Log::debug('Category Filter: ' . $search['category']);
    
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
    
        // Execute query and get results
        $data['expenses'] = $expensesQuery->orderBy('created_at', 'asc')->get();
    
        // Log to check if records are fetched
        Log::debug('Fetched Expenses: ' . $data['expenses']->count());
    
        $data['currencyCode'] = CurrencyConverter::getCurrencyCode();
        $data['mainbusiness'] = Business::find(get_b());
        $data['search'] = $search;
        $data['title'] = ucwords('Expense report from ') . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' .
            Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');
    
        // Load the view for PDF generation
        $pdf = Pdf::loadView('vendor.reportprints.expense_autoreport', $data);
    
        // Stream the PDF to the browser for viewing
        return $pdf->stream('Expense_report_' . now()->format('Ymd_His') . '.pdf');
    }

    public function printTransferReportPdf(Request $request)
    {
        // Define default search dates
        $defaultFrom = Carbon::now()->subWeek()->startOfDay()->format('Y-m-d H:i:s');
        $defaultTo = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        // Get search dates from request or use defaults
        $search = [
            'from' => $request->get('from', $defaultFrom),
            'to' => $request->get('to', $defaultTo),
           
        ];

        $startDate = Carbon::parse($search['from'])->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::parse($search['to'])->endOfDay()->format('Y-m-d H:i:s');

        // Retrieve additional data
        $data['businessa'] = Business::find(get_b());
        $data['currencyCode'] = CurrencyConverter::getCurrencyCode();

        // Fetch product data based on sales within the date range
        $data['products'] = Product::whereIn('products.shop_id', $request->get('business', [get_b()]))
            ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
            ->leftJoin('sales', 'sales_product.sales_id', '=', 'sales.id')
            ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
            ->leftJoin('purchases', 'purchase_product.purchase_id', '=', 'purchases.id')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('sales.created_at', [$startDate, $endDate])
                    ->orWhereBetween('purchases.created_at', [$startDate, $endDate]);
            })
            ->select(
                'products.name',
                'products.shop_id',
                DB::raw('DATE(IFNULL(sales.created_at, purchases.created_at)) as date'),
                DB::raw('GROUP_CONCAT(products.id) as ids'),
                DB::raw('COUNT(sales_product.product_id) as number'),
                DB::raw('SUM(sales_product.quantity) as quantity'),
                DB::raw('SUM(sales_product.price) as price'),
                DB::raw('COUNT(purchase_product.product_id) as purchase_number'),
                DB::raw('SUM(purchase_product.quantity) as purchase_quantity'),
                DB::raw('SUM(purchase_product.price) as purchase_price')
            )
            ->groupBy('products.name')
            ->orderBy('products.name', 'ASC')
            ->get();

        // Map additional data to products
        $data['productsorg'] = $data['products']->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);

            // Get purchase and sales data within date range
            $purchasedWithinDateRange = PurchaseProduct::whereIn('purchase_product.product_id', $productIds)
                ->whereBetween('purchase_product.created_at', [$startDate, $endDate])
                ->join('purchases', 'purchases.id', '=', 'purchase_product.purchase_id')
                ->where('purchases.type', "TRANSFER")
                ->get();

            $soldWithinDateRange = SalesProduct::whereIn('sales_product.product_id', $productIds)
                ->whereBetween('sales_product.created_at', [$startDate, $endDate])
                ->join('sales', 'sales.id', '=', 'sales_product.sales_id')
                ->where('sales.type', "TRANSFER")
                ->get();

            $product->purchase_quantity = $purchasedWithinDateRange->sum('quantity');
            $product->purchase_price = $purchasedWithinDateRange->sum('price');
            $product->sales_quantity = $soldWithinDateRange->sum('quantity');
            $product->sales_price = $soldWithinDateRange->sum('price');
            $product->price = $soldWithinDateRange->isNotEmpty() ? $soldWithinDateRange->first()->price : 0;

            return $product;
        });
        $data['mainbusiness'] = Business::find(get_b());

        // Aggregate the overall totals
        $data['overallTotalSalesQuantity'] = $data['productsorg']->sum('sales_quantity');
        $data['overallTotalSalesPrice'] = $data['productsorg']->sum('sales_price');
        $data['overallTotalPurchaseQuantity'] = $data['productsorg']->sum('purchase_quantity');
        $data['overallTotalPurchasePrice'] = $data['productsorg']->sum('purchase_price');

        $data['products'] = $data['productsorg']->filter(function ($product) {
            return $product->purchase_quantity > 0 || $product->sales_quantity > 0;
        });
        $data['businessIds'] = $request->get('business', [get_b()]);

        // Prepare title and search data
        $data['search'] = $search;
        $data['title'] = ucwords('Transfer Report from ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'));

        // Generate the PDF
        $pdf = Pdf::loadView('vendor.reportprints.transfers_autoreport', $data);

        // Stream the PDF to the browser
        return $pdf->stream('Transfer_report_' . now()->format('Ymd_His') . '.pdf');
    }

    public function printValuationReportPdf(Request $request)
    {
        // Initialize date and fetch business IDs
        $date = $request->get('date', date('Y-m-d'));
        $businessIds = $request->get('business', [get_b()]);

        // Prepare title based on sorting
        $sort = $request->get('sort');
        $title = ucwords('Valuation Report to ' . Carbon::parse($date)->format('d M, Y') );


        // Fetch all products with necessary relationships
        $products = Product::whereIn('shop_id', $businessIds)
            ->with([
                'sale' => function ($query) use ($date) {
                    $query->selectRaw('product_id, SUM(quantity) AS total_quantity, SUM(quantity * price) AS total_amount')
                        ->join('sales', 'sales.id', '=', 'sales_product.sales_id')
                        ->where('sales.status', "Paid")
                        ->whereDate('sales_product.created_at', '<=', $date)
                        ->groupBy('product_id');
                },
                'purchase' => function ($query) use ($date) {
                    $query->selectRaw('product_id, SUM(quantity) AS total_quantity, SUM(quantity * price) AS total_amount')
                        ->whereDate('created_at', '<=', $date)
                        ->groupBy('product_id');
                },
                'defect' => function ($query) use ($date) {
                    $query->selectRaw('product_id, SUM(quantity) AS total_quantity, SUM(quantity * amount) AS total_amount')
                        ->whereDate('created_at', '<=', $date)
                        ->groupBy('product_id');
                }
            ])
            ->get();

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
        $mainbusiness = Business::find(get_b());
        

        // Prepare data for the PDF
        $data = [
            'date' => $date,
            'business' => $businessIds,
            'title' => $title,
            'products' => $products,
            'totals' => $totals,
            'currencyCode' => $currencyCode,
            'mainbusiness' => $mainbusiness,
        ];

        // Generate the PDF
        $pdf = Pdf::loadView('vendor.reportprints.valuation_autoreport', $data);

        // Stream the PDF to the browser
        return $pdf->stream('Valuation_report_' . now()->format('Ymd_His') . '.pdf');
    }


    public function printGeneralReportPdf(Request $request)
    {
        // Initialize search parameters
        $now = Carbon::now();
    

        // Extract search parameters
    
        $month = $request->get('month', Carbon::now()->format('m'));
        $year = $request->get('year', Carbon::now()->format('Y'));
        
        // Fetch business IDs from request or use default
        $businessIds = $request->get('business', [get_b()]);
        
    
        // Prepare data for PDF
        $data = [
            'business_a' => $businessIds,
            'business_ids' => $businessIds,
            'results' => TransactionType::all(),
            'title' => ucwords('General Report for ' . Carbon::parse($year . '-' . $month . '-01')->format('F Y')),

            
            'month' => $month,
            'year' => $year,
            'mainbusiness' => Business::find(get_b()),
        ];

        // Load the view into PDF
        $pdf = Pdf::loadView('vendor.reportprints.general_autoreport', $data);

        // Stream the PDF to the browser
        return $pdf->stream('General_report_' . now()->format('Ymd_His') . '.pdf');
    }

    public function printRangeStockReportPdf(Request $request)
    {
        $search = [
            'q' => $request->get('q', null),
            'limit' => $request->get('limit', 20),

            
        ];
        $data['search'] = $search;
        // Initialize date and fetch business IDs
        $data['start'] = $request->start ? Carbon::parse($request->start)->startOfDay() : Carbon::now()->subWeek()->startOfDay();
        $data['end'] = $request->end ? Carbon::parse($request->end)->endOfDay() : Carbon::now()->endOfDay();
        $data['business'] = $request->get('business', [get_b()]);
        $date = $request->get('date', date('Y-m-d'));
        $businessIds = $request->get('business', [get_b()]);

        // Prepare title based on sorting
        $sort = $request->get('sort');
        $data['title'] = 'Date Range Report';


        

        // Fetch products with sales, purchases, and defects pre-aggregated without pagination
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
        ->get();  // Use get() to fetch all results without pagination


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

        $mainbusiness = Business::find(get_b());

        // Pass processed products and totals to the view
        $data = [
            'start' => $data['start']->format('Y-m-d'), // Format it for date input fields
            'end' => $data['end']->format('Y-m-d'),
            'business' => $data['business'],
            'title' => $data['title'],
            'mainbusiness' => $mainbusiness,
            'products' => $products, // Use paginated products
            'totals' => $totals,
            'search' => $search,
        ];

        // Load the view into PDF
        $pdf = Pdf::loadView('vendor.reportprints.stock_range_autoreport', $data)->setOption('orientation', 'landscape');;

        // Stream the PDF to the browser
        return $pdf->stream('Date_range_report_' . now()->format('Ymd_His') . '.pdf');


    }

    public function printStockReportPdf(Request $request)
    {
        


        $search = [
            'q' => $request->get('q', null),
        ];
        $data['search'] = $search;

        // Set the date and business defaults
        $data['date'] = $request->date ?? date('Y-m-d');
    
        $businessIds = $request->get('business', [get_b()]);
        $data['business'] = $businessIds;

        // Sorting and title preparation
        $sort = $request->get('sort', 'name');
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
        $data['mainbusiness'] = Business::find(get_b());
        $data['transfer_in'] = $transfer_in;
        $data['transfer_out'] = $transfer_out;
        $data['products'] = $products;

        // Load the view into PDF
        $pdf = Pdf::loadView('vendor.reportprints.stock_autoreport', $data);

        // Stream the PDF to the browser
        return $pdf->stream('Daily_profit_report_' . now()->format('Ymd_His') . '.pdf');



    }

    public function printDailySalesReportPdf(Request $request)
    {
         // Fetch the date from the request
         $date = $request->input('date', date('Y-m-d'));
         $data['date'] = $date;
         $data['business'] = [get_b()];
     
         if ($request->has('business')) {
             $data['business'] = $request->input('business');
         }
     
         $title = 'Daily Sales For ' . Carbon::parse($date)->format('j F Y');
         // Define time ranges
         $businessId = get_b();
         $timeRange = Shift::getTimeRanges($businessId);
         
         if ($timeRange) {
             // Output: ['morning' => ['07:00:00', '14:00:00'], ...]
             $timeRanges = $timeRange;
            
         } else {
             // Default time ranges
             $timeRanges = [
                 'morning' => ['08:00:00', '14:00:00'],
                 'afternoon' => ['14:00:00', '21:00:00'],
                 'night' => ['21:00:00', '07:00:00'],
             ];
             
         }
        
        
     
         if(!(\App\Business::find(get_b())->isServiceShop())){
 
         
             // Retrieve sales for the specified date, eager load products to avoid N+1 issue
             $sales = Sales::whereDate('created_at', $date)
                 ->where('shop_id', get_b())
                 ->where('status', "Paid")
                 ->with('products')
                 ->get();
         
             
             
         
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
             $getProductDetailsAndTotals = function ($sales, $startTime, $endTime) use ($date) {
                 $productIds = $sales->flatMap(function ($sale) {
                     return $sale->products->pluck('id');
                 })->unique();
             
                 // Define a helper function to filter by time range
                 $filterByTimeRange = function ($query) use ($startTime, $endTime) {
                     if ($startTime < $endTime) {
                         $query->whereTime('created_at', '>=', $startTime)
                               ->whereTime('created_at', '<', $endTime);
                     } else {
                         $query->where(function ($q) use ($startTime, $endTime) {
                             $q->whereTime('created_at', '>=', $startTime)
                               ->orWhereTime('created_at', '<', $endTime);
                         });
                     }
                 };
             
                 // Filtered sales data
                 $salesData = SalesProduct::whereIn('product_id', $productIds)
                     ->whereDate('created_at', $date)
                     ->where($filterByTimeRange)
                     ->selectRaw('product_id, COUNT(*) as sales_count, AVG(price) as avg_price, SUM(price) as sum_price')
                     ->groupBy('product_id')
                     ->get()->keyBy('product_id');
             
                 // Filtered purchases data
                 $purchasesData = PurchaseProduct::whereIn('product_id', $productIds)
                     ->whereDate('created_at', $date)
                     ->where($filterByTimeRange)
                     ->selectRaw('product_id, COUNT(*) as purchase_count')
                     ->groupBy('product_id')
                     ->get()->keyBy('product_id');
             
                 // Filtered defects data
                 $defectsData = DefectsProduct::whereIn('product_id', $productIds)
                     ->whereDate('created_at', $date)
                     ->where($filterByTimeRange)
                     ->selectRaw('product_id, COUNT(*) as defects_count')
                     ->groupBy('product_id')
                     ->get()->keyBy('product_id');
             
                 // Map product details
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
             
             // Call with time range
             $morningData = $getProductDetailsAndTotals($salesMorning, $timeRanges['morning'][0], $timeRanges['morning'][1]);
             $afternoonData = $getProductDetailsAndTotals($salesAfternoon, $timeRanges['afternoon'][0], $timeRanges['afternoon'][1]);
             $nightData = $getProductDetailsAndTotals($salesNight, $timeRanges['night'][0], $timeRanges['night'][1]);
             $mainbusiness = Business::find(get_b());
         
             // Get product details and totals for each time range
             // $morningData = $getProductDetailsAndTotals($salesMorning);
             // $afternoonData = $getProductDetailsAndTotals($salesAfternoon);
             // $nightData = $getProductDetailsAndTotals($salesNight);
         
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
                 'mainbusiness' => $mainbusiness,
 
                 'totalSoldNight' => $nightData['totalSold'],
                 'totalPurchasedNight' => $nightData['totalPurchased'],
                 'totalDefectsNight' => $nightData['totalDefects'],
                 'totalAmountNight' => $nightData['totalAmount'],
                 'date' => $date,
                 'timeRanges' => $timeRanges,
                 'title' => $title,
             ];
         }else {
             // Retrieve sales for the specified date, eager load services to avoid N+1 issue
             $sales = Sales::whereDate('created_at', $date)
                 ->where('shop_id', get_b())
                 ->where('status', "Paid")
                 ->where('type', "SERVICE")
                 ->with('services')
                 ->get();
         
            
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
         
             // Define function to get service details and calculate totals in one query for each time range
             $getProductDetailsAndTotals = function ($sales, $startTime, $endTime) use ($date) {
                 $serviceIds = $sales->flatMap(function ($sale) {
                     return $sale->services->pluck('id');
                 })->unique();
         
                 // Filter SalesService data based on time range
                 $salesData = SalesService::whereIn('service_id', $serviceIds)
                     ->whereDate('created_at', $date)
                     ->whereTime('created_at', '>=', $startTime)
                     ->whereTime('created_at', '<', $endTime)
                     ->whereHas('sale', function($query) {
                         $query->where('status', 'Paid');
                     })
                     ->selectRaw('service_id, COUNT(*) as sales_count, AVG(price) as avg_price, SUM(price) as sum_price')
                     ->groupBy('service_id')
                     ->get()
                     ->keyBy('service_id');
         
                 // Create service details with totals
                 $services = Service::whereIn('id', $serviceIds)->get()->map(function ($service) use ($salesData) {
                     $service->average_price = optional($salesData->get($service->id))->avg_price;
                     $service->number_of_sales = optional($salesData->get($service->id))->sales_count ?? 0;
                     $service->num_sum_price = optional($salesData->get($service->id))->sum_price ?? 0;
         
                     return $service;
                 });
         
                 // Calculate totals
                 $totalSold = $services->sum('number_of_sales');
                 $totalAmount = $services->sum('num_sum_price');
         
                 return [
                     'services' => $services,
                     'totalSold' => $totalSold,
                     'totalAmount' => $totalAmount,
                 ];
             };
         
             // Get service details and totals for each time range
             $morningData = $getProductDetailsAndTotals($salesMorning, $timeRanges['morning'][0], $timeRanges['morning'][1]);
             $afternoonData = $getProductDetailsAndTotals($salesAfternoon, $timeRanges['afternoon'][0], $timeRanges['afternoon'][1]);
             $nightData = $getProductDetailsAndTotals($salesNight, $timeRanges['night'][0], $timeRanges['night'][1]);
         
             $mainbusiness = Business::find(get_b());
             // Prepare the data to be passed to the view
             $data = [
                 'salesMorning' => $salesMorning,
                 'salesAfternoon' => $salesAfternoon,
                 'salesNight' => $salesNight,
                 'servicesMorning' => $morningData['services'],
                 'servicesAfternoon' => $afternoonData['services'],
                 'servicesNight' => $nightData['services'],
                 'totalSoldMorning' => $morningData['totalSold'],
                 'totalAmountMorning' => $morningData['totalAmount'],
         
                 'totalSoldAfternoon' => $afternoonData['totalSold'],
                 'totalAmountAfternoon' => $afternoonData['totalAmount'],
                 'mainbusiness' => $mainbusiness,
                 'totalSoldNight' => $nightData['totalSold'],
                 'totalAmountNight' => $nightData['totalAmount'],
                 'date' => $date,
                 'title' => $title,
                 'timeRanges' => $timeRanges,
             ];
         }
    
        // For PDF generation
        $pdf = Pdf::loadView('vendor.reportprints.dailysales_autoreport', $data);
    
        // Stream the PDF to the browser
        return $pdf->stream('Daily_sales_report_' . now()->format('Ymd_His') . '.pdf');
    }
    
    
    


    




}
