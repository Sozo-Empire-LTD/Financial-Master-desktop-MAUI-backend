<?php

namespace App\Jobs;

use App\Expenses;
use App\Income;
use App\Mail\SalesReportMail;
use App\Product;
use App\PurchaseProduct;
use App\SalesProduct;
use App\ScheduledReport;
use App\TransactionType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AutoSendReports implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $business;

    /**
     * Create a new job instance.
     */
    public function __construct($business)
    {
        $this->business = $business;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $businessReport = ScheduledReport::where('business_id', $this->business->id)->first();

        $interval = $businessReport ? $businessReport->report_intervals : 'weekly';
        $lastSentAt = $businessReport ? $businessReport->last_sent_at : null;

        if ($lastSentAt) {
            $fromDate = Carbon::parse($lastSentAt)->addDay();
        } else {
            switch ($interval) {
                case 'daily':
                    $fromDate = Carbon::now()->subDay();
                    break;
                case 'monthly':
                    $fromDate = Carbon::now()->subMonth();
                    break;
                case 'quarterly':
                    $fromDate = Carbon::now()->subQuarter();
                    break;
                case 'semiannually':
                    $fromDate = Carbon::now()->subMonths(6);
                    break;
                case 'annually':
                    $fromDate = Carbon::now()->subYear();
                    break;
                case 'weekly':
                default:
                    $fromDate = Carbon::now()->subWeek();
                    break;
            }
        }
        $toDate = Carbon::now();

        $search = [
            'to' => $toDate->format('Y-m-d'),
            'from' => $fromDate->format('Y-m-d'),
        ];

        $pdfPaths = [];

        // Generate reports and collect PDF paths
        if ($businessReport->sales === 'YES') {
            $pdfPaths[] = $this->generateSalesReport($search);
        }

        if ($businessReport->purchases === 'YES') {
            $pdfPaths[] = $this->generatePurchaseReport($search);
        }

        if ($businessReport->income === 'YES') {
            $pdfPaths[] = $this->generateIncomeReport($search);
        }

        if ($businessReport->expense === 'YES') {
            $pdfPaths[] = $this->generateExpenseReport($search);
        }

        if ($businessReport->transfers === 'YES') {
            $pdfPaths[] = $this->generateTransferReport($search);
        }

        if ($businessReport->valuation === 'YES') {
            $pdfPaths[] = $this->generateValuationReport($search);
        }

        if ($businessReport->general === 'YES') {
            $pdfPaths[] = $this->generateGeneralReport($search);
        }

        try {
            // Send all PDFs in one email
            Mail::to($this->business->email)->send(new SalesReportMail($this->business, $pdfPaths));
        } catch (\Exception $e) {
            // Log the error for debugging purposes
            \Log::error('Reports email sending failed: ' . $e->getMessage());
        
            // You can flash an error message to the session or log it as needed
            session()->flash('error', 'Reports email not sent. Check Internet connection.');
        }
        
        
        

        // Update the last sent time
        ScheduledReport::updateOrCreate(
            ['business_id' => $this->business->id],
            ['last_sent_at' => Carbon::now()]
        );

    }

    protected function generateSalesReport($search)
    {
        // Fetch data for the report
        $products = Product::where('shop_id', $this->business->id)
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get(
                [
                    DB::raw('name as name'),
                    DB::raw('group_concat(id) as ids'),
                ]
            );

        // Prepare data for the view
        $data = [
            'search' => $search,
            'business' => $this->business,
            'products' => $products,
            'title' => 'Sales report from ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.sales_autoreport', $data);
        $pdfPath = storage_path('app/reports/sales_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;

    }

    protected function generatePurchaseReport($search)
    {
        $startDate = Carbon::createFromFormat('Y-m-d', $search['from'])->format('Y-m-d');
        $endDate = Carbon::createFromFormat('Y-m-d', $search['to'])->format('Y-m-d');

        $products = Product::where('shop_id', $this->business->id)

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
                $purchasedWithinDateRange = Product::where('id', $product->id)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();

                $product->quantity = $purchasedWithinDateRange->sum('quantity');
                $product->price = $purchasedWithinDateRange->sum('price');
                $product->number = $purchasedWithinDateRange->count();
                $product->id = $purchasedWithinDateRange->pluck('id')->first();

                return $product;
            });

        $data = [
            'search' => $search,
            'business' => $this->business,
            'products' => $products,
            'title' => 'Purchase report from ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        $pdf = Pdf::loadView('vendor.auto.purchase_autoreport', $data);
        $pdfPath = storage_path('app/reports/purchase_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;

    }

    protected function generateIncomeReport($search)
    {
        $businessId = $this->business->id;

        // Parse the date range from the search array
        $fromDate = Carbon::parse($search['from'])->startOfDay();
        $toDate = Carbon::parse($search['to'])->endOfDay();

        // Fetch income records for the given business_id and date range
        $incomes = Income::where('business_id', $businessId)
        ->whereBetween('created_at', [$fromDate, $toDate])
            ->get();

        // Prepare data for the view
        $data = [
            'search' => $search,
            'business' => $this->business,
            'incomes' => $incomes,
            'title' => 'Income report from ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.income_autoreport', $data);
        $pdfPath = storage_path('app/reports/income_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateExpenseReport($search)
    {
        $businessId = $this->business->id;

        // Parse the date range from the search array
        $fromDate = Carbon::parse($search['from'])->startOfDay();
        $toDate = Carbon::parse($search['to'])->endOfDay();

        // Fetch income records for the given business_id and date range
        $expenses = Expenses::where('business_id', $businessId)
        ->whereBetween('created_at', [$fromDate, $toDate])
            ->get();

        // Prepare data for the view
        $data = [
            'search' => $search,
            'business' => $this->business,
            'expenses' => $expenses,
            'title' => 'Expense report from ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.expense_autoreport', $data);
        $pdfPath = storage_path('app/reports/expense_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateTransferReport($search)
    {
        $businessId = $this->business->id;

        $startDate = $search['from'];
        $endDate = $search['to'];

        $products = Product::where('shop_id', $businessId)
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get([
                DB::raw('name as name'),
                DB::raw('shop_id as shop_id'),
                DB::raw('group_concat(id) as ids'),
            ]);

        $products = $products->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);

            $purchasedWithinDateRange = PurchaseProduct::whereIn('product_id', $productIds)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('purchase', function ($query) {
                    $query->where('type', 'TRANSFER');
                })->get();

            $soldWithinDateRange = SalesProduct::whereIn('product_id', $productIds)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('sale', function ($query) {
                    $query->where('type', 'TRANSFER');
                })->get();

            $product->purchase_quantity = $purchasedWithinDateRange->sum('quantity');
            $product->purchase_price = $purchasedWithinDateRange->sum('price');

            $product->sales_quantity = $soldWithinDateRange->sum('quantity');
            $product->sales_price = $soldWithinDateRange->sum('price');
            $product->price = $soldWithinDateRange->isNotEmpty() ? $soldWithinDateRange->first()->price : 0;

            return $product;
        });

        $data = [
            'search' => $search,
            'business' => $this->business,
            'products' => $products,
            'title' => 'Transfer report from ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.transfers_autoreport', $data);
        $pdfPath = storage_path('app/reports/transfer_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateValuationReport($search)
    {
        $businessId = $this->business->id;

        $startDate = Carbon::createFromFormat('Y-m-d', $search['from'])->startOfDay();
        $endDate = Carbon::createFromFormat('Y-m-d', $search['to'])->endOfDay();

        $products = Product::where('shop_id', $businessId)
            ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
            ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) as total_sales_quantity')
            ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
            ->groupBy('products.name')
            ->selectRaw('group_concat(products.id) as ids')
            ->orderBy('products.name', 'ASC')
            ->get();

        $data = [
            'search' => $search,
            'business' => $this->business,
            'products' => $products,
            'title' => 'Valuation Report from ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.valuation_autoreport', $data);
        $pdfPath = storage_path('app/reports/valuation_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateGeneralReport($search)
    {
        $data['business_a'] = [$this->business->id];
        $data['business'] = $this->business;

        $search['from'] = $search['from'] ?? Carbon::now()->subWeek()->format('d/m/Y');
        $search['to'] = $search['to'] ?? date('d/m/Y');

        $data['results'] = TransactionType::all();
        $data['title'] = 'General report For : ' . $this->business->name . '';

        $pdf = Pdf::loadView('vendor.auto.general_autoreport', $data);
        $pdfPath = storage_path('app/reports/general_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }
}

// php artisan schedule:run >> storage/logs/laravel.log
