<?php

namespace App\Jobs;

use App\Business;
use App\ScheduledReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckBusinessReports implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        // Get all business records from the business table
        $businesses = Business::where('status', 'active')->get();

        foreach ($businesses as $businesx) {
            // Check if a corresponding report record exists for the business
            $existingReport = ScheduledReport::where('business_id', $businesx->id)->first();

            if (!$existingReport) {
                // If no corresponding report record exists, create a new one
                $newReport = new ScheduledReport();
                $newReport->business_id = $businesx->id;
                $newReport->valuation = "NO";
                $newReport->income = "NO";
                $newReport->expense = "NO";
                $newReport->sales = "NO";
                $newReport->transfers = "NO";
                $newReport->purchases = "NO";
                $newReport->general = "NO";
                $newReport->report_intervals = 'weekly';
                $newReport->last_sent_at = null;
                $newReport->save();
            }
        }
    }
}
