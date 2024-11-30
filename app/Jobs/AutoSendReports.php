<?php
namespace App\Jobs;

use App\Business;
use App\Expenses;
use App\Income;
use App\Sales;
use App\Mail\SalesReportMail;
use App\PurchaseProduct;
use App\Product;
use App\generatePuhaseProduct;
use App\SalesProduct;
use App\ScheduledReport;
use App\TransactionType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Helpers\CurrencyConverter;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AutoSendReports implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job for all businesses.
     */
    public function handle(): void
    {
        $businesses = Business::all();

        foreach ($businesses as $business) {
            
            try {
                $businessReport = ScheduledReport::where('business_id', $business->id)->first();

                // Skip businesses without a scheduled report
                if (!$businessReport) {
                    continue;
                }

                $interval = $businessReport->report_intervals ?? 'weekly';
                $lastSentAt = $businessReport->last_sent_at;
                $shouldDispatch = false;

                if ($lastSentAt === null) {
                    // No report sent yet, should dispatch
                    $shouldDispatch = true;
                } else {
                    // Check if enough time has elapsed based on the interval
                    $lastSent = Carbon::parse($lastSentAt);
                    $now = Carbon::now();

                    switch ($interval) {
                        case 'daily':
                            $shouldDispatch = $lastSent->lt($now->subDay());
                            break;
                        case 'weekly':
                            $shouldDispatch = $lastSent->lt($now->subWeek());
                            break;
                        case 'monthly':
                            $shouldDispatch = $lastSent->lt($now->subMonth());
                            break;
                        case 'quarterly':
                            $shouldDispatch = $lastSent->lt($now->subQuarter());
                            break;
                        case 'semiannually':
                            $shouldDispatch = $lastSent->lt($now->subMonths(6));
                            break;
                        case 'annually':
                            $shouldDispatch = $lastSent->lt($now->subYear());
                            break;
                    }
                }

                // Dispatch the job if conditions are met
                if ($shouldDispatch) {
                   

                    $fromDate = $lastSentAt
                    ? Carbon::parse($lastSentAt)->addDay()
                    : $this->getStartDateByInterval($interval);

                    $toDate = Carbon::now();


                    $search = [
                        'to' => $toDate->endOfDay()->format('Y-m-d H:i:s'),
                        'from' => $fromDate->format('Y-m-d'),
                    ];

                    $pdfPaths = [];

                    // Generate reports based on business settings
                    // if ($businessReport->sales === 'YES') {
                    //     $pdfPaths[] = $this->generateSalesReport($search, $business);
                    // }
                    // if ($businessReport->purchases === 'YES') {
                    //     $pdfPaths[] = $this->generatePurchaseReport($search, $business);
                    // }
                    // if ($businessReport->income === 'YES') {
                    //     $pdfPaths[] = $this->generateIncomeReport($search, $business);
                    // }
                    // if ($businessReport->expense === 'YES') {
                    //     $pdfPaths[] = $this->generateExpenseReport($search, $business);
                    // }
                    // if ($businessReport->transfers === 'YES') {
                    //     $pdfPaths[] = $this->generateTransferReport($search, $business);
                    // }
                    if ($businessReport->valuation === 'YES') {
                        $pdfPaths[] = $this->generateValuationReport($search, $business);
                    }
                    if ($businessReport->general === 'YES') {
                        $pdfPaths[] = $this->generateGeneralReport($search, $business);
                    }
                

                    // Send email with PDFs if paths are generated
                    if (!empty($pdfPaths)) {
                        $this->sendEmailWithReports($pdfPaths, $business);
                        // Update the last sent time
                    
                    }

                }
               
                
            } catch (\Exception $e) {
                \Log::error('Error processing report for business ID: ' . $business->id . ' - ' . $e->getMessage());
            }
        }
    }

    protected function getStartDateByInterval(string $interval): Carbon
    {
        switch ($interval) {
            case 'daily':
                return Carbon::now()->startOfDay();
            case 'monthly':
                return Carbon::now()->subMonth();
            case 'quarterly':
                return Carbon::now()->subQuarter();
            case 'semiannually':
                return Carbon::now()->subMonths(6);
            case 'annually':
                return Carbon::now()->subYear();
            case 'weekly':
            default:
                return Carbon::now()->subWeek();
        }
    }

    protected function generateSalesReport(array $search, $business): string
    {
       
        $data = [
            'search' => $search,
            'business' => $business,
            'title' => 'SALES REPORT FROM ' . Carbon::parse($search['from'])->format('d M, Y') . ' to ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        $pdf = Pdf::loadView('vendor.auto.sales_autoreport', $data);
        $pdfPath = storage_path('app/reports/sales_report_' . $business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generatePurchaseReport(array $search, $business): string
    {

        $search = [
            'from' => Carbon::parse($search['from'])->format('Y-m-d'),
            'to' => Carbon::parse($search['to'])->format('Y-m-d'),
        ];
        
        $data = [
            'search' => $search,
            'business' => $business,
            'title' => 'PURCHASE REPORT FROM ' . Carbon::parse($search['from'])->format('d M, Y') . ' TO ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        $pdf = Pdf::loadView('vendor.auto.purchase_autoreport', $data);
        $pdfPath = storage_path('app/reports/purchase_report_' . $business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;

    }

    protected function generateIncomeReport(array $search, $business): string
    {
        

        // Prepare data for the view
        $data = [
            'search' => $search,
            'business' => $business,
            'title' => 'INCOME REPORT FROM ' . Carbon::parse($search['from'])->format('d M, Y') . ' TO ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.income_autoreport', $data);
        $pdfPath = storage_path('app/reports/income_report_' . $business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateExpenseReport(array $search, $business): string
    {
       
        // Prepare data for the view
        $data = [
            'search' => $search,
            'business' => $business,
            'title' => 'EXPENSE REPORT FROM ' . Carbon::parse($search['from'])->format('d M, Y') . ' TO ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.expense_autoreport', $data);
        $pdfPath = storage_path('app/reports/expense_report_' . $business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateTransferReport(array $search, $business): string
    {
       

        $data = [
            'search' => $search,
            'business' => $business,
            'title' => 'TRANSFER REPORT FROM ' . Carbon::parse($search['from'])->format('d M, Y') . ' TO ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.transfers_autoreport', $data);
        $pdfPath = storage_path('app/reports/transfer_report_' . $business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateValuationReport(array $search, $business): string
    {
       
        $data = [
            'search' => $search,
            'business' => $business,
            'title' => 'VALUATION REPORT FROM ' . Carbon::parse($search['from'])->format('d M, Y') . ' TO ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('vendor.auto.valuation_autoreport', $data);
        $pdfPath = storage_path('app/reports/valuation_report_' . $business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function generateGeneralReport(array $search, $business): string
    {
       
        $search = [
            'from' => $search['from'] ?? Carbon::now()->subWeek()->format('d/m/Y'),
            'to' => $search['to'] ?? date('d/m/Y'),
        ];
        

        $results = TransactionType::all();
        $data['title'] = 'GENERAL REPORT FOR : ' . $business->name . '';
        $data = [
            'search' => $search,
            'business' => $business,
            'business_a' => [$business->id],
            'results' =>  $results,
            'title' => 'GENERAL REPORT REPORT FROM ' . Carbon::parse($search['from'])->format('d M, Y') . ' TO ' . Carbon::parse($search['to'])->format('d M, Y'),
        ];


        $pdf = Pdf::loadView('vendor.auto.general_autoreport', $data);
        $pdfPath = storage_path('app/reports/general_report_' . $business->name . '_' . Carbon::now()->format('Ymd_His') . '.pdf');
        $pdf->save($pdfPath);

        return $pdfPath;
    }

    protected function sendEmailWithReports(array $pdfPaths, $business): void
    {
        try {
            // Mail::to($business->email)->send(new SalesReportMail($business, $pdfPaths));
            ScheduledReport::updateOrCreate(
                ['business_id' => $business->id],
                [
                    'last_sent_at' => Carbon::now(),
                    
                ]
            );
            
        } catch (\Exception $e) {
            \Log::error('Reports email sending failed for ' . $business->id . ': ' . $e->getMessage());
        }
    }

   
}
