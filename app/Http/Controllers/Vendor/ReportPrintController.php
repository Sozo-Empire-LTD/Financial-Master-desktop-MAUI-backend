<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Sales;
use Carbon\Carbon;
use App\Shift;
use App\DefectsProduct;
use App\BudgetSection;
use App\Product;
use App\Category;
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
           
            'date_filter_type' => $request->get('date_filter_type', 'range'),
            'month' => $request->get('month'),
            'year' => $request->get('year'),
            'quartyear' => $request->get('quartyear'),
            'to' => $request->get('to'),
            'from' => $request->get('from'),
            'quarter' => $request->get('quarter', 1),
            'business' => $request->get('business', [get_b()]), // Simplified to reuse businessId
        ];
    
        // Determine date range or period
        $fromDate = null;
        $toDate = null;
        $titleDateRange = '';
    
        if ($search['date_filter_type'] === 'period' && $search['month'] && $search['year']) {
            // Use month and year for filtering
            $fromDate = Carbon::create($search['year'], $search['month'], 1)->startOfMonth();
            $toDate = Carbon::create($search['year'], $search['month'], 1)->endOfMonth();
            $search['from'] = null;
            $search['to'] = null;
            $search['quartyear'] = null;
            $titleDateRange = 'for ' . $fromDate->format('F Y');
        } elseif ($search['date_filter_type'] === 'quarter' && $search['quarter'] && $search['quartyear']) {
            // Use quarter and year for filtering
            $quarters = [
                1 => ['start' => '01-01', 'end' => '03-31'],
                2 => ['start' => '04-01', 'end' => '06-30'],
                3 => ['start' => '07-01', 'end' => '09-30'],
                4 => ['start' => '10-01', 'end' => '12-31'],
            ];
        
            if (array_key_exists($search['quarter'], $quarters)) {
                $fromDate = Carbon::createFromFormat('Y-m-d', $search['quartyear'] . '-' . $quarters[$search['quarter']]['start'])->startOfDay();
                $toDate = Carbon::createFromFormat('Y-m-d', $search['quartyear'] . '-' . $quarters[$search['quarter']]['end'])->endOfDay();
                $search['month'] = null;
                $search['year'] = null;
                $search['from'] = null;
                $search['to'] = null;
                $titleDateRange = 'for Q' . $search['quarter'] . ' ' . $search['year'];
            } else {
                throw new InvalidArgumentException('Invalid quarter provided.');
            }
        } elseif ($search['date_filter_type'] === 'range' && $search['from'] && $search['to']) {
            // Use from and to dates for filtering
            $fromDate = Carbon::parse($search['from'])->startOfDay();
            $toDate = Carbon::parse($search['to'])->endOfDay();
            $search['month'] = null;
            $search['year'] = null;
            $titleDateRange = 'from ' . $fromDate->format('d M, Y') . ' to ' . $toDate->format('d M, Y');
        } else {
            // Default to the current week if neither is provided
            $fromDate = Carbon::now()->startOfWeek()->subWeek()->startOfDay();
            $toDate = Carbon::now()->endOfDay();
            $titleDateRange = 'from ' . $fromDate->format('d M, Y') . ' to ' . $toDate->format('d M, Y');
        }
        
    
        // Start the query for incomes (optional: eager load relationships if necessary)
        $businessId = get_b();
        $data['business'] = $businessId;
        $data['businessa'] = Business::find($businessId);
    
        $incomes = Business::find($businessId)->incomes();
    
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
    
        // Apply date range filtering
        if ($fromDate && $toDate) {
            $incomes->whereBetween('created_at', [$fromDate, $toDate]);
        }
    
    
        // Calculate additional data
        $data['currencyCode'] = CurrencyConverter::getCurrencyCode();
        $data['netSales'] = CurrencyConverter::convert(Business::find(get_b())->isServiceShop() ? net_salesa(get_b()) : net_sales(get_b()));
        $data['netIncome'] = CurrencyConverter::convert(net_income(get_b()));
        $data['mainbusiness'] = Business::find(get_b());
        $data['search'] = $search;
        $data['title'] ='All Income ' . $titleDateRange;
        $data['overall'] = $incomes->sum('amount'); // Sum all amounts
        $data['incomes'] = $incomes->orderBy('created_at', 'asc')->get();
    
        // Load the view for PDF generation
        $pdf = Pdf::loadView('vendor.reportprints.income_autoreport', $data);
    
        // Stream the PDF to the browser for viewing
        return $pdf->stream('Income_report_' . now()->format('Ymd_His') . '.pdf');
    }
    
    public function printExpenseReportPdf(Request $request)
    {
        $search = [
            'q' => $request->get('q', ''),
            'category' => $request->get('category', 'All Categories'),
           
            'date_filter_type' => $request->get('date_filter_type', 'range'),
            'month' => $request->get('month'),
            'year' => $request->get('year'),
            'quartyear' => $request->get('quartyear'),
            'quarter' => $request->get('quarter', 1),
            'to' => $request->get('to'),
            'from' => $request->get('from'),
            'business' => $request->get('business', [get_b()]),
        ];
    
        $businessId = get_b();
        $businessa = Business::find($businessId);
        $expensesQuery = $businessa->expenses();
    
        // Determine date range or period
        $fromDate = null;
        $toDate = null;
        $titleDateRange = '';
    
        if ($search['date_filter_type'] === 'period' && $search['month'] && $search['year']) {
            // Use month and year for filtering
            $fromDate = Carbon::create($search['year'], $search['month'], 1)->startOfMonth();
            $toDate = Carbon::create($search['year'], $search['month'], 1)->endOfMonth();
            $search['from'] = null;
            $search['to'] = null;
            $search['quartyear'] = null;
            $titleDateRange = 'for ' . $fromDate->format('F Y');
        } elseif ($search['date_filter_type'] === 'quarter' && $search['quarter'] && $search['quartyear']) {
            // Use quarter and year for filtering
            $quarters = [
                1 => ['start' => '01-01', 'end' => '03-31'],
                2 => ['start' => '04-01', 'end' => '06-30'],
                3 => ['start' => '07-01', 'end' => '09-30'],
                4 => ['start' => '10-01', 'end' => '12-31'],
            ];
        
            if (array_key_exists($search['quarter'], $quarters)) {
                $fromDate = Carbon::createFromFormat('Y-m-d', $search['quartyear'] . '-' . $quarters[$search['quarter']]['start'])->startOfDay();
                $toDate = Carbon::createFromFormat('Y-m-d', $search['quartyear'] . '-' . $quarters[$search['quarter']]['end'])->endOfDay();
                $search['month'] = null;
                $search['year'] = null;
                $search['from'] = null;
                $search['to'] = null;
                $titleDateRange = 'for Q' . $search['quarter'] . ' ' . $search['year'];
            } else {
                throw new InvalidArgumentException('Invalid quarter provided.');
            }
        } elseif ($search['date_filter_type'] === 'range' && $search['from'] && $search['to']) {
            // Use from and to dates for filtering
            $fromDate = Carbon::parse($search['from'])->startOfDay();
            $toDate = Carbon::parse($search['to'])->endOfDay();
            $search['month'] = null;
            $search['quartyear'] = null;
            $search['year'] = null;
            $titleDateRange = 'from ' . $fromDate->format('d M, Y') . ' to ' . $toDate->format('d M, Y');
        } else {
            // Default to the current week if neither is provided
            $fromDate = Carbon::now()->startOfWeek()->subWeek()->startOfDay();
            $toDate = Carbon::now()->endOfDay();
            $titleDateRange = 'from ' . $fromDate->format('d M, Y') . ' to ' . $toDate->format('d M, Y');
        }
        
    
        // Filter by category if specified
        if ($search['category'] !== 'All Categories') {
            $expensesQuery->where('expenses_category', $search['category']);
        }
    
        // Filter by search query
        if (!empty($search['q'])) {
            $expensesQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search['q'] . '%')
                    ->orWhere('comment', 'like', '%' . $search['q'] . '%');
            });
        }
    
        // Apply date range filtering
        if ($fromDate && $toDate) {
            $expensesQuery->whereBetween('created_at', [$fromDate, $toDate]);
        }
    
        // Calculate total amount before pagination
        $total = $expensesQuery->clone()->sum('amount'); // Clone to avoid modifying the original query
    
        // Paginate expenses
        $expenses = $expensesQuery->orderBy('created_at', 'asc')->get();
        // Get expense categories
        $expensecata = $businessa->x_categories;
        $currencyCode = CurrencyConverter::getCurrencyCode();
        $netPurch = CurrencyConverter::convert(net_purchases(get_b()));
        $netExp = CurrencyConverter::convert(net_expense(get_b()));
        $totExp = $netPurch + $netExp;
    
        // Prepare data for the view
        $data = [
            'business' => $businessId,
            'businessa' => $businessa,
            'search' => $search,
            'overall' => $total,
            'title' => 'All Expenditures ' . $titleDateRange,
            'expenses' => $expenses,
            'expensecata' => $expensecata,
            'currencyCode' => $currencyCode,
            'mainbusiness' => Business::find(get_b()),
            'netPurch' => $netPurch,
            'netExp' => $netExp,
            'totExp' => $totExp,
        ];
    
    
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
        $pdf = Pdf::loadView('vendor.reportprints.stock_range_autoreport', $data)->setOption('orientation', 'landscape');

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
    

    public function printCategoryReportPdf(Request $request)
    {
      

        $data['mainbusiness'] = Business::find(get_b());

        $search = [
           

            'limit' => $request->get('limit', 20000000000),
            
            'date_filter_type' => $request->get('date_filter_type', 'range'),
            'month' => $request->get('month', Carbon::now()->month), // Default to the current month
            
            'year' => $request->get('year', Carbon::now()->year),    // Default to the current year
            'to' => Carbon::parse($request->get('to', Carbon::today()))->endOfDay()->format('Y-m-d'),
            'from' => Carbon::parse($request->get('from', Carbon::now()->subWeek()))->startOfDay()->format('Y-m-d'),

            'quarter' => $request->get('quarter', 1),
            // date('d/m/Y'),
            'type' => 'income',
            // ->format('d/m/Y')
        ];

        $data['business'] = [get_b()];
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        // Determine filtering based on date_filter_type
        $dateFilterType = $request->get('date_filter_type', 'range'); // Default to 'range'

        // Handle filtering logic
        if ($dateFilterType === 'range') {
            // Date range filtering
            if ($request->get('from')) {
                $search['from'] = Carbon::parse($request->get('from'))->startOfDay()->format('Y-m-d');
            }
            if ($request->get('to')) {
                $search['to'] = Carbon::parse($request->get('to'))->endOfDay()->format('Y-m-d');
            }
        } elseif ($dateFilterType === 'period') {
            // Month and year filtering
            if ($request->get('month') && $request->get('year')) {
                $year = $request->get('year');
                $month = $request->get('month');
                $search['from'] = Carbon::create($year, $month, 1)->startOfMonth();
                $search['to'] = Carbon::create($year, $month, 1)->endOfMonth();
            }
        } elseif ($dateFilterType === 'quarter') {
            // Quarter filtering
            if ($request->get('quarter') && $request->get('year')) {
                $year = $request->get('year');
                $quarter = $request->get('quarter');
                $quarterMonths = [
                    1 => [1, 3],   // Q1: Jan to Mar
                    2 => [4, 6],   // Q2: Apr to Jun
                    3 => [7, 9],   // Q3: Jul to Sep
                    4 => [10, 12], // Q4: Oct to Dec
                ];
                if (array_key_exists($quarter, $quarterMonths)) {
                    $startMonth = $quarterMonths[$quarter][0];
                    $endMonth = $quarterMonths[$quarter][1];
                    $search['from'] = Carbon::create($year, $startMonth, 1)->startOfMonth();
                    $search['to'] = Carbon::create($year, $endMonth, 1)->endOfMonth();
                }
            }
        }

         
        $search['type'] = $request->get('type', 'income');

        $categoryType = $request->get('category_type', 'normal');
        $type = $request->get('type', 'income'); // Get the type or default to 'income'
        

        if ($type === 'income' && $categoryType === 'parent') {
            $data['title'] = 'Income Category Report';

            // Overall total amount for all results (not paginated)
            $overallTotalAmount = Category::whereIn('business_id', $data['business'])
            ->where('type', 'income') // Ensure it's an 'income' category
            ->where('parent', 1) // Only consider parent categories
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('categories as sub_categories')
                    ->whereColumn('sub_categories.category_id', 'categories.id'); // Check if id matches category_id
            })
            ->with(['subCategories' => function ($query) use ($search) {
                $query->whereHas('incomes', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                });
            }])
            ->get()
            ->sum(function ($category) use ($search) {
                return $category->subCategories->sum(function ($subCategory) use ($search) {
                    return $subCategory->incomes()
                        ->whereBetween('created_at', [
                            Carbon::make($search['from']),
                            Carbon::make($search['to']),
                        ])
                        ->sum('amount');
                });
            });
        
            $data['categories'] = Category::whereIn('business_id', $data['business'])
            ->where('type', 'income') // Ensure it's an 'income' category
            ->where('parent', 1) // Only consider parent categories
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('categories as sub_categories')
                    ->whereColumn('sub_categories.category_id', 'categories.id'); // Check if id matches category_id
            })
            ->with(['subCategories' => function ($query) use ($search) {
                $query->whereHas('incomes', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                });
            }])
            ->get()
            ->map(function ($category) use ($search) {
                // Calculate total incomes for subcategories
                $totalAmount = $category->subCategories->sum(function ($subCategory) use ($search) {
                    return $subCategory->incomes()
                        ->whereBetween('created_at', [
                            Carbon::make($search['from']),
                            Carbon::make($search['to']),
                        ])
                        ->sum('amount');
                });
        
                // Add the total amount to the category object
                $category->total_amount = $totalAmount;
        
                return $category;
            })->paginate($search['limit'])->appends($request->all());

            // Add the overall total amount to the response data
            $data['overall_total_amount'] = $overallTotalAmount;
        
        }elseif ($type === 'income' && $categoryType === 'normal') {
            $data['title'] = 'Income Category Report';

            $overallTotalAmount = Category::whereIn('business_id', $data['business'])
            ->where('type', 'income')
            ->where('parent', 0)
            ->whereHas('incomes', function ($q) use ($search) {
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            })
            ->withSum(['incomes as total_amount' => function ($q) use ($search) {
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            }], 'amount') // Sum incomes.amount as total_amount
            ->get()
            ->sum('total_amount');


            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'income')
                ->where('parent', 0)
                ->whereHas('incomes', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                })
                ->withSum(['incomes as total_amount' => function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                }], 'amount') // Sum incomes.amount as total_amount
                ->paginate($search['limit'])->appends($request->all());

                $data['overall_total_amount'] = $overallTotalAmount;


        
        }elseif ($type === 'expense' && $categoryType === 'parent') {
            $data['title'] = 'Expense Category Report';

            $overallTotalAmount = Category::whereIn('business_id', $data['business'])
            ->where('type', 'expense') // Ensure it's an 'expense' category
            ->where('parent', 1) // Only consider parent categories
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('categories as sub_categories')
                    ->whereColumn('sub_categories.category_id', 'categories.id'); // Check if id matches category_id
            })
            ->with(['subCategories' => function ($query) use ($search) {
                $query->whereHas('expenses', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from'])->format('Y-m-d'),
                        Carbon::make($search['to'])->format('Y-m-d'),
                    ]);
                });
            }])
            ->get()
            ->sum(function ($category) use ($search) {
                return $category->subCategories->sum(function ($subCategory) use ($search) {
                    return $subCategory->expenses()
                        ->whereBetween('created_at', [
                            Carbon::make($search['from'])->format('Y-m-d'),
                            Carbon::make($search['to'])->format('Y-m-d'),
                        ])
                        ->sum('amount');
                });
            });
        
            $data['categories'] = Category::whereIn('business_id', $data['business'])
            ->where('type', 'expense') // Ensure it's an 'income' category
            ->where('parent', 1) // Only consider parent categories
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('categories as sub_categories')
                    ->whereColumn('sub_categories.category_id', 'categories.id'); // Check if id matches category_id
            })
            ->with(['subCategories' => function ($query) use ($search) {
                $query->whereHas('expenses', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                });
            }])
            ->get()
            ->map(function ($category) use ($search) {
                // Calculate total incomes for subcategories
                $totalAmount = $category->subCategories->sum(function ($subCategory) use ($search) {
                    return $subCategory->expenses()
                        ->whereBetween('created_at', [
                            Carbon::make($search['from'])->format('Y-m-d'),
                            Carbon::make($search['to'])->format('Y-m-d'),
                        ])
                        ->sum('amount');
                });
        
                // Add the total amount to the category object
                $category->total_amount = $totalAmount;
        
                return $category;
            })->paginate($search['limit'])->appends($request->all());

            $data['overall_total_amount'] = $overallTotalAmount;
        
        }elseif ($type === 'expense' && $categoryType === 'normal') {
            $data['title'] = 'Expense Category Report';

            $overallTotalAmount = Category::whereIn('business_id', $data['business'])
                ->where('type', 'expense')
                ->where('parent', 0)
                ->whereHas('expenses', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from'])->format('Y-m-d'),
                        Carbon::make($search['to'])->format('Y-m-d'),
                    ]);
                })
                ->withSum(['expenses as total_amount' => function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from'])->format('Y-m-d'),
                        Carbon::make($search['to'])->format('Y-m-d'),
                    ]);
                }], 'amount')
                ->get() // Get all results to calculate the total sum
                ->sum('total_amount'); // Sum the total_amount for all categories


            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'expense')
                ->where('parent', 0)
                ->whereHas('expenses', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                })
                ->withSum(['expenses as total_amount' => function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                }], 'amount') // Sum incomes.amount as total_amount
                ->paginate($search['limit'])->appends($request->all());

                $data['overall_total_amount'] = $overallTotalAmount;

        
        }elseif ($type === 'service' && $categoryType === 'parent') {
            $data['title'] = 'Service Category Report';

            // Calculate overall total amount for all results (not paginated)
            $overallTotalAmount = Category::whereIn('business_id', $data['business'])
            ->where('type', 'service') // Ensure it's a 'service' category
            ->where('parent', 1) // Only consider parent categories
            ->whereHas('subCategories.services.salesfrserv', function ($query) use ($search) {
                // Check if there are any salesfr records for products within the given date range
                $query->whereBetween('sales_service.created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            })
            ->get()
            ->sum(function ($category) use ($data, $search) {
                // Calculate the total amount for all subcategories
                return Service::whereIn('category_id', $category->subCategories->pluck('id'))
                    ->whereIn('business_id', $data['business'])
                    ->join('sales_service', 'services.id', '=', 'sales_service.service_id')
                    ->whereBetween('sales_service.created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ])
                    ->sum(DB::raw('sales_service.price'));
            });


            // Fetch parent categories (type = 'service' and parent = 1)
            $data['categories'] = Category::whereIn('business_id', $data['business'])
            ->where('type', 'service') // Ensure it's a 'product' category
            ->where('parent', 1) // Only consider parent categories
            ->whereHas('subCategories.services.salesfrserv', function ($query) use ($search) {
                // Check if there are any salesfr records for products within the given date range
                $query->whereBetween('sales_service.created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            })
            ->get()
            ->map(function ($category) use ($data, $search) {
                // Now calculate the total amount for the category from the sales within the period
                $totalAmount = Service::whereIn('category_id', $category->subCategories->pluck('id'))
                ->whereIn('business_id', $data['business'])
                ->join('sales_service', 'services.id', '=', 'sales_service.service_id')
                ->whereBetween('sales_service.created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ])
                ->sum(DB::raw('sales_service.price'));
          
            
                
                // Add the total amount to the category object
                $category->total_amount = number_format($totalAmount, 2, '.', '');
        
                return $category;
            })
            ->paginate($search['limit'])->appends($request->all());

            $data['overall_total_amount'] = $overallTotalAmount;
        

        }elseif ($type === 'service' && $categoryType === 'normal') {
            $data['title'] = 'Service Category Report';
            
            $overallTotalAmount = Category::whereIn('business_id', $data['business'])
            ->where('type', 'service') // Filter for 'service' type categories
            ->where('parent', 0) // Only consider top-level categories
            ->whereHas('services.salesfrserv', function ($q) use ($search) {
                // Ensure we filter salesfrserv by the given date range
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            })
            ->with(['services.salesfrserv' => function ($q) use ($search) {
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            }])
            ->get()
            ->sum(function ($category) use ($search) {
                // Sum prices from all related salesfrserv records across all categories
                return $category->services->sum(function ($service) {
                    return $service->salesfrserv->sum(function ($sale) {
                        return $sale->price; // Total price for each sale
                    });
                });
            });


            // Fetch service categories that have sales between the specified date range
            $data['categories'] = Category::whereIn('business_id', $data['business'])
            ->where('type', 'service') // Filter for 'service' type categories
            ->where('parent', 0) // Only consider top-level categories
            ->whereHas('services.salesfrserv', function ($q) use ($search) {
                // Ensure we filter salesfrserv by the given date range
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            })
            ->with(['services.salesfrserv' => function ($q) use ($search) {
                // Filter services by salesfrserv records in the given date range
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            }])
            ->paginate($search['limit'])->appends($request->all());
        
            // Calculate total_amount for each category from filtered salesfrserv records
            foreach ($data['categories'] as $category) {
                $category->total_amount = $category->services->sum(function ($service) use ($search) {
                    // Sum the prices from the related salesfrserv records within the given date range
                    return $service->salesfrserv->sum(function ($sale) {
                        return $sale->price; // Calculate total for each sale (price * quantity)
                    });
                });
                    
                }

            // Add the overall total amount to the response data
            $data['overall_total_amount'] = $overallTotalAmount;

                // get the sales for these services made in the period
        } elseif ($type === 'product' && $categoryType === 'parent') {
                $data['title'] = 'Product Category Report';
            
                // Calculate overall total amount for all results (not paginated)
                $data['overall_total_amount'] = Category::whereIn('business_id', $data['business'])
                    ->where('type', 'product') // Ensure it's a 'product' category
                    ->where('parent', 1) // Only consider parent categories
                    ->whereHas('subCategories.products.salesfr', function ($query) use ($search) {
                        // Check if there are any salesfr records for products within the given date range
                        $query->whereBetween('sales_product.created_at', [
                            Carbon::make($search['from']),
                            Carbon::make($search['to']),
                        ]);
                    })
                    ->get()
                    ->sum(function ($category) use ($data, $search) {
                        // Calculate the total amount for each category
                        return Product::whereIn('category_id', $category->subCategories->pluck('id')) // Filter products by subcategories' IDs
                            ->whereIn('shop_id', $data['business']) // Filter products by business/shop_id
                            ->join('sales_product', 'products.id', '=', 'sales_product.product_id') // Join the SalesProduct table on product_id
                            ->whereBetween('sales_product.created_at', [
                                Carbon::make($search['from']),
                                Carbon::make($search['to']),
                            ]) // Filter sales records by date range
                            ->sum(DB::raw('sales_product.price * sales_product.quantity')); // Sum price * quantity
                    });
            
                // Fetch paginated results with total amount per category
                $data['categories'] = Category::whereIn('business_id', $data['business'])
                    ->where('type', 'product') // Ensure it's a 'product' category
                    ->where('parent', 1) // Only consider parent categories
                    ->whereHas('subCategories.products.salesfr', function ($query) use ($search) {
                        // Check if there are any salesfr records for products within the given date range
                        $query->whereBetween('sales_product.created_at', [
                            Carbon::make($search['from']),
                            Carbon::make($search['to']),
                        ]);
                    })
                    ->get()
                    ->map(function ($category) use ($data, $search) {
                        // Calculate the total amount for the category from the sales within the period
                        $totalAmount = Product::whereIn('category_id', $category->subCategories->pluck('id')) // Filter products by subcategories' IDs
                            ->whereIn('shop_id', $data['business']) // Filter products by business/shop_id
                            ->join('sales_product', 'products.id', '=', 'sales_product.product_id') // Join the SalesProduct table on product_id
                            ->whereBetween('sales_product.created_at', [
                                Carbon::make($search['from']),
                                Carbon::make($search['to']),
                            ]) // Filter sales records by date range
                            ->sum(DB::raw('sales_product.price * sales_product.quantity')); // Sum price * quantity
                        
                        // Add the total amount to the category object
                        $category->total_amount = $totalAmount;
            
                        return $category;
                    })
                    ->paginate($search['limit'])->appends($request->all());
        }elseif ($type === 'product' && $categoryType === 'normal') {
            $data['title'] = 'Product Category Report';
        
            $overallTotalAmountQuery = Category::whereIn('business_id', $data['business'])
            ->where('type', 'product')
            ->where('parent', 0)
            ->whereHas('products.salesfr', function ($q) use ($search) {
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            })
            ->with(['products.salesfr' => function ($q) use ($search) {
                $q->whereBetween('created_at', [
                    Carbon::make($search['from']),
                    Carbon::make($search['to']),
                ]);
            }]);


            // Fetch product categories that have sales made between the specified date range
           
            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'product')
                ->where('parent', 0)
                ->whereHas('products.salesfr', function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                })
                ->with(['products.salesfr' => function ($q) use ($search) {
                    $q->whereBetween('created_at', [
                        Carbon::make($search['from']),
                        Carbon::make($search['to']),
                    ]);
                }])->paginate($search['limit'])->appends($request->all());

                // Calculate total_amount for each category from filtered salesfr
                foreach ($data['categories'] as $category) {
                $category->total_amount = $category->products->sum(function ($product) {
                    return $product->salesfr->sum(function ($sale) {
                        return $sale->price * $sale->quantity;
                        });
                    });
                }

                $overallTotalAmount = $overallTotalAmountQuery->get()->sum(function ($category) {
                    return $category->products->sum(function ($product) {
                        return $product->salesfr->sum(function ($sale) {
                            return $sale->price * $sale->quantity;
                        });
                    });
                });
    

            $data['overall_total_amount'] = $overallTotalAmount;

        
        }elseif ($type === 'location'  && $categoryType === 'parent') {
            $data['title'] = 'Location Category Report';
            
            if(\App\Business::find(get_b())->isServiceShop()){

                 // Calculate overall total amount for all results (not paginated)
                 $overallTotalAmount = Category::whereIn('business_id', $data['business'])
                 ->where('type', 'location') // Ensure it's a 'service' category
                 ->where('parent', 1) // Only consider parent categories
                 ->get()
                 ->sum(function ($category) use ($data, $search) {
                     // Initialize the total amount for the category
                     $categoryTotalAmount = 0;
             
                     // Iterate over each subcategory within the category
                     foreach ($category->subCategories as $subCategory) {
                         // Get services for each subcategory where the subcategory ID exists in the service's locations
                         $services = Service::whereIn('business_id', $data['business'])
                             ->whereRaw("FIND_IN_SET(?, locations)", [$subCategory->id]) // Ensure the location contains the subcategory ID
                             ->join('sales_service', 'services.id', '=', 'sales_service.service_id') // Join with the sales_service table
                             ->whereBetween('sales_service.created_at', [
                                 Carbon::make($search['from']),
                                 Carbon::make($search['to']),
                             ]) // Filter by the date range
                             ->sum(DB::raw('sales_service.price')); // Sum the prices from sales_service
             
                         // Add the services' total amount to the category's total
                         $categoryTotalAmount += $services;
                     }
             
                     // Return the total amount for this category
                     return $categoryTotalAmount;
                 });
             


                    // Fetch parent categories (type = 'service' and parent = 1)
                
                    
                    $data['categories'] = Category::whereIn('business_id', $data['business'])
                        ->where('type', 'location') // Ensure it's a 'location' category
                        ->where('parent', 1) // Only consider parent categories
                        ->get()
                        ->map(function ($category) use ($data, $search) {
                            // Initialize the total amount for the category
                            $totalAmount = 0;

                            // Iterate over each subcategory and calculate its sales
                            foreach ($category->subCategories as $subCategory) {
                                $services = Service::whereIn('business_id', $data['business'])
                                    ->whereRaw("FIND_IN_SET(?, locations)", [$subCategory->id]) // Ensure the location contains the subcategory ID
                                    ->join('sales_service', 'services.id', '=', 'sales_service.service_id') // Join with the sales_service table
                                    ->whereBetween('sales_service.created_at', [
                                        Carbon::make($search['from']),
                                        Carbon::make($search['to']),
                                    ]) // Filter by the date range
                                    ->sum(DB::raw('sales_service.price')); // Sum the prices from sales_service

                                // Add the services' total amount to the category total
                                $totalAmount += $services;
                            }

                            // Assign the calculated total amount to the category object
                            $category->total_amount = number_format($totalAmount, 2, '.', '');
                            return $category;
                        })
                        // Filter out categories with total_amount == 0
                        ->filter(function ($category) {
                            return $category->total_amount > 0;
                        })
                        ->values() // Reset keys after filtering
                        ->paginate($search['limit']) // Paginate results
                        ->appends(request()->all()); // Append all query parameters to pagination links

                
                
                
                    $data['overall_total_amount'] = $overallTotalAmount;

            }else{

                $overallTotalAmount = Category::whereIn('business_id', $data['business'])
                ->where('type', 'location') // Ensure it's a 'location' category
                ->where('parent', 1) // Only consider subcategories (parent = 1)
                ->get()
                ->sum(function ($category) use ($data, $search) {
                    $categoryTotalAmount = 0;
            
                    // Iterate over each subcategory and calculate its total sales
                    foreach ($category->subCategories as $subCategory) {
                        $products = Product::whereIn('shop_id', $data['business'])
                            ->where('location', $subCategory->name) // Match product's location with the subcategory name
                            ->join('sales_product', 'products.id', '=', 'sales_product.product_id') // Join with the sales_product table
                            ->whereBetween('sales_product.created_at', [
                                Carbon::make($search['from']),
                                Carbon::make($search['to']),
                            ]) // Filter by the date range
                            ->sum(DB::raw('sales_product.price')); // Sum the prices from sales_product
            
                        // Add the subcategory's total amount to the category's total
                        $categoryTotalAmount += $products;
                    }
            
                    return $categoryTotalAmount;
                });
            

                        $data['categories'] = Category::whereIn('business_id', $data['business'])
                        ->where('type', 'location') // Ensure it's a 'location' category
                        ->where('parent', 1) // Only consider subcategories (parent = 1)
                        ->get()
                        ->map(function ($category) use ($data, $search) {
                            // Initialize the total amount for the category
                            $categoryTotalAmount = 0;
                    
                            // Iterate over each subcategory and calculate its total sales
                            foreach ($category->subCategories as $subCategory) {
                                $products = Product::whereIn('shop_id', $data['business'])
                                    ->where('location', $subCategory->name) // Match product's location with the subcategory name
                                    ->join('sales_product', 'products.id', '=', 'sales_product.product_id') // Join with the sales_product table
                                    ->whereBetween('sales_product.created_at', [
                                        Carbon::make($search['from']),
                                        Carbon::make($search['to']),
                                    ]) // Filter by the date range
                                    ->sum(DB::raw('sales_product.price')); // Sum the prices from sales_product
                    
                                // Add the subcategory's total amount to the category's total
                                $categoryTotalAmount += $products;
                            }
                    
                            // Assign the calculated total amount to the category object
                            $category->total_amount = number_format($categoryTotalAmount, 2, '.', '');
                            return $category;
                        })
                        // Filter out subcategories with total_amount == 0
                        ->filter(function ($subCategory) {
                            return $subCategory->total_amount > 0;
                        })
                        ->values() // Reset keys after filtering
                        ->paginate($search['limit']) // Paginate results
                        ->appends(request()->all()); // Append all query parameters to pagination links
                    


                $data['overall_total_amount'] = $overallTotalAmount;

            }
      
        
        } elseif ($type === 'location'  && $categoryType === 'normal') {
            
            $data['title'] = 'Location Category Report';

            if(\App\Business::find(get_b())->isServiceShop()){

                $overallTotalAmount = Category::whereIn('business_id', $data['business'])
                    ->where('type', 'location') // Ensure it's a 'location' category
                    ->where('parent', 0) // Only consider root categories (parent = 0)
                    ->get()
                    ->sum(function ($category) use ($data, $search) {
                        return Service::whereIn('business_id', $data['business'])
                            ->whereRaw("FIND_IN_SET(?, locations)", [$category->id]) // Ensure the location contains the category ID
                            ->join('sales_service', 'services.id', '=', 'sales_service.service_id') // Join with the sales_service table
                            ->whereBetween('sales_service.created_at', [
                                Carbon::make($search['from']),
                                Carbon::make($search['to']),
                            ]) // Filter by the date range
                            ->sum(DB::raw('sales_service.price')); // Sum the prices from sales_service
                    });


                $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'location') // Ensure it's a 'location' category
                ->where('parent', 0) // Only consider root categories (parent = 0)
                ->get()
                ->map(function ($category) use ($data, $search) {
                    // Calculate the total amount for services in this category
                    $totalAmount = Service::whereIn('business_id', $data['business'])
                        ->whereRaw("FIND_IN_SET(?, locations)", [$category->id]) // Ensure the location contains the category ID
                        ->join('sales_service', 'services.id', '=', 'sales_service.service_id') // Join with the sales_service table
                        ->whereBetween('sales_service.created_at', [
                            Carbon::make($search['from']),
                            Carbon::make($search['to']),
                        ]) // Filter by the date range
                        ->sum(DB::raw('sales_service.price')); // Sum the prices from sales_service

                    // Assign the calculated total amount to the category object
                    $category->total_amount = number_format($totalAmount, 2, '.', '');
                    return $category;
                })
                // Filter out categories with total_amount == 0
                ->filter(function ($category) {
                    return $category->total_amount > 0;
                })
                ->values() // Reset keys after filtering
                ->paginate($search['limit']) // Paginate results
                ->appends(request()->all()); // Append all query parameters to pagination links

                $data['overall_total_amount'] = $overallTotalAmount;


            }else{
                $overallTotalAmount = Category::whereIn('business_id', $data['business'])
                    ->where('type', 'location') // Ensure it's a 'location' category
                    ->where('parent', 0) // Only consider root categories (parent = 0)
                    ->get()
                    ->sum(function ($category) use ($data, $search) {
                        return Product::whereIn('shop_id', $data['business'])
                            ->where('location', $category->name) // Match product's location with the category name
                            ->join('sales_product', 'products.id', '=', 'sales_product.product_id') // Join with the sales_product table
                            ->whereBetween('sales_product.created_at', [
                                Carbon::make($search['from']),
                                Carbon::make($search['to']),
                            ]) // Filter by the date range
                            ->sum(DB::raw('sales_product.price')); // Sum the prices from sales_product
                    });

                    $data['categories'] = Category::whereIn('business_id', $data['business'])
                        ->where('type', 'location') // Ensure it's a 'location' category
                        ->where('parent', 0) // Only consider root categories (parent = 0)
                        ->get()
                        ->map(function ($category) use ($data, $search) {
                            // Calculate the total amount for the category
                            $totalAmount = Product::whereIn('shop_id', $data['business'])
                                ->where('location', $category->name) // Match product's location with the category name
                                ->join('sales_product', 'products.id', '=', 'sales_product.product_id') // Join with the sales_product table
                                ->whereBetween('sales_product.created_at', [
                                    Carbon::make($search['from']),
                                    Carbon::make($search['to']),
                                ]) // Filter by the date range
                                ->sum(DB::raw('sales_product.price')); // Sum the prices from sales_product

                            // Assign the calculated total amount to the category object
                            $category->total_amount = number_format($totalAmount, 2, '.', '');
                            return $category;
                        })
                        // Filter out categories with total_amount == 0
                        ->filter(function ($category) {
                            return $category->total_amount > 0;
                        })
                        ->values() // Reset keys after filtering
                        ->paginate($search['limit']) // Paginate results
                        ->appends(request()->all()); // Append all query parameters to pagination links


                        $data['overall_total_amount'] = $overallTotalAmount;
                
            }

        }
        

        $data['search'] = $search;

       // For PDF generation
       $pdf = Pdf::loadView('vendor.reportprints.category_autoreport', $data);
    
       // Stream the PDF to the browser
       return $pdf->stream('Category_report_' . now()->format('Ymd_His') . '.pdf');
    }

    public function printBudgetingReportPdf(Request $request)
    {

        // Define default search dates
        $defaultFrom = Carbon::now()->subWeek()->format('Y-m-d');
        $defaultTo = Carbon::now()->format('Y-m-d');
    
        // Get search dates from request or use defaults
        $search = [
            'from' => $request->get('from', $defaultFrom),
            'to' => $request->get('to', $defaultTo),
            'limit' => $request->get('limit', 20000),
            'year' => $request->get('year', now()->year),
        ];
        $selectedYear = $request->get('year', now()->year);

        // Create a Carbon instance for the selected year
        $selectedYearCarbon = Carbon::createFromDate($selectedYear, 1, 1);
    
        // Get business IDs from request or default
        
    
            $data['title'] = ucwords('Budget report for ') .  $search['year'];

            $business = Business::find(get_b());  // Fetch the business, replace with your logic
            $startOfLastYear = $selectedYearCarbon->subYear()->startOfYear(); // Start of last year
            $endOfLastYear = $selectedYearCarbon->subYear()->endOfYear(); // End of last year

            // Calculate the total incomes for last year
                $data['incomesLastYear'] = $business->budgeting()
                ->whereBetween('created_at', [$startOfLastYear, $endOfLastYear])
                ->where('budget_type', 'Income') // Filter for income budgets
                ->with(['category.incomes' => function ($query) use ($startOfLastYear, $endOfLastYear) {
                    $query->whereBetween('created_at', [$startOfLastYear, $endOfLastYear]);
                }])
                ->get()
                ->sum(function ($budgeting) {
                    return $budgeting->category->incomes->sum('amount');
                });

            // Calculate the total expenses for last year
            $data['expensesLastYear'] = $business->budgeting()
                ->whereBetween('created_at', [$startOfLastYear, $endOfLastYear])
                ->where('budget_type', 'Expense') // Filter for expense budgets
                ->with(['category.expenses' => function ($query) use ($startOfLastYear, $endOfLastYear) {
                    $query->whereBetween('created_at', [$startOfLastYear, $endOfLastYear]);
                }])
                ->get()
                ->sum(function ($budgeting) {
                    return $budgeting->category->expenses->sum('amount');
                });

            // Calculate carryover
            $data['carryover'] = $data['incomesLastYear'] - $data['expensesLastYear'];
        
            // Fetch and process products
            $data['budgetIncomeSections'] = BudgetSection::where('business_id', get_b())
                ->where('type', 'income')
                ->whereYear('updated_at', $selectedYear)
                ->with(['budgetings' => function ($query) {
                    $query->with(['budgetGroup', 'category']);
                }])
                ->get();

            $data['budgetExpenseSections'] = BudgetSection::where('business_id', get_b())
                ->where('type', 'expense')
                ->whereYear('updated_at', $selectedYear)
                ->with(['budgetings' => function ($query) {
                    $query->with(['budgetGroup', 'category']);
                }])
                ->get();


    
    
        $data['search'] = $search;

       $data['mainbusiness'] = Business::find(get_b());
        


        

        // Load the view into PDF
        $pdf = Pdf::loadView('vendor.reportprints.budgeting_autoreport', $data)->setOption('orientation', 'landscape');

        // Stream the PDF to the browser
        return $pdf->stream('Daily_profit_report_' . now()->format('Ymd_His') . '.pdf');



    }
    



}
