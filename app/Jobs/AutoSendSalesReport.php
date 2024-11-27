<?php

namespace App\Jobs;

use App\ScheduledReport;
use App\Mail\SalesReportMail;
use App\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AutoSendSalesReport implements ShouldQueue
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

        $interval = $businessReport->report_intervals ? $businessReport->report_intervals : 'weekly';
        $lastSentAt = $businessReport->last_sent_at ? $businessReport->last_sent_at : null;

        if ($lastSentAt != null) {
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

        // Fetch data for the report
        $products = Product::where('shop_id', $this->business->id)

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

        // Prepare data for the view
        $data = [
            'search' => $search,
            'business' => $this->business,
            'products' => $products,
            'title' => 'Sales report from ' . $fromDate->format('d M, Y') . ' to ' . $toDate->format('d M, Y'),
        ];

        // Log::info($data);

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.sales_autoreport', with($data));

        // Save PDF to a specific path, e.g., storage/reports
        $pdfPath = storage_path('app/reports/sales_report_' . $this->business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        // Send the report via email
        // Mail::to($this->business->email)->send(new SalesReportMail($this->business, $pdfPath));

        // Update the last sent time
        ScheduledReport::updateOrCreate(
            ['business_id' => $this->business->id],
            [
                'last_sent_at' => Carbon::now(),
                'valuation' => "NO",
                'income' => "NO",
                'expense' => "NO",
                'sales' => "NO",
                'transfers' => "NO",
                'purchases' => "NO",
                'general' => "NO"
            ]
        );
        
    }
}
