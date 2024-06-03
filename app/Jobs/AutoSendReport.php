<?php

namespace App\Jobs;

use App\Business;
use App\BusinessReport;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AutoSendReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $signature = 'reports:schedule-emails';

    protected $description = 'Schedule and send report emails';

    private $reportService;
    private $emailService;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(ReportService $reportService, EmailService $emailService)
    {
        parent::__construct();
        $this->reportService = $reportService;
        $this->emailService = $emailService;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //  $users = User::all();
        $businesses = Business::all();

        // foreach ($businesses as $business) {

        //     $intervals = getUserPreferences($user);
        //     $report_pref = BusinessReport::where('business_id', $business->id)->first();
        //     $endd = $business->endWeek;
        //     $from = Carbon::today();
        //     $to = $from->subDays(7);

        //     if($report_pref === 'daily'){
        //         //
        //         //

        //     }elseif ($report_pref === 'weekly' && $from->dayOfWeek === $endd) {
        //         // $start_date = $today->copy()->subDays(6);
        //         // $end_date = $today;
        //         // $sales_report = $this->reportService->generateSalesReport($start_date, $end_date);
        //         // $purchase_report = $this->reportService->generatePurchaseReport($start_date, $end_date);
        //         // $this->emailService->sendReportEmail(
        //         //     $user->email,
        //         //     'Weekly Sales and Purchase Report',
        //         //     'Please find attached the weekly sales and purchase report.',
        //         //     [$sales_report, $purchase_report]
        //         // );
        //     } elseif ($report_pref === 'monthly' && $today->day === 1) {
        //         // $start_date = $today->copy()->startOfMonth();
        //         // $end_date = $today;
        //         // $sales_report = $this->reportService->generateSalesReport($start_date, $end_date);
        //         // $purchase_report = $this->reportService->generatePurchaseReport($start_date, $end_date);
        //         // $this->emailService->sendReportEmail(
        //         //     $user->email,
        //         //     'Monthly Sales and Purchase Report',
        //         //     'Please find attached the monthly sales and purchase report.',
        //         //     [$sales_report, $purchase_report]
        //         // );
        //     } elseif ($interval === 'annually' && $today->month === 1 && $today->day === 1) {
        //         // $start_date = $today->copy()->startOfYear();
        //         // $end_date = $today;
        //         // $sales_report = $this->reportService->generateSalesReport($start_date, $end_date);
        //         // $purchase_report = $this->reportService->generatePurchaseReport($start_date, $end_date);
        //         // $this->emailService->sendReportEmail(
        //         //     $user->email,
        //         //     'Annual Sales and Purchase Report',
        //         //     'Please find attached the annual sales and purchase report.',
        //         //     [$sales_report, $purchase_report]
        //         // );
        //     }
        //     // Add similar logic for other intervals (quarterly, semi-annually)

        //     // Update the last scheduled report date for the user
        //     updateLastScheduledReportDate($user, $today);
        // }
    }
}
