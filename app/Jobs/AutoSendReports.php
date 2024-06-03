<?php

namespace App\Jobs;

use App\Business;
use App\BusinessReport;
use App\Mail\BusinessReportsMail;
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
use Illuminate\Support\Str;

class AutoSendReports implements ShouldQueue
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
        $businesses = Business::all();
        foreach ($businesses as $business) {

            $lastSentAt = BusinessReport::where('business_id', $business->id)->value('last_sent_at');

            if ($lastSentAt != null) {
                $fromDate = Carbon::parse($lastSentAt)->addDay();
                $toDate = Carbon::now();
            } else {
                // Default interval if no previous report sent
                $fromDate = Carbon::now()->subWeek();
                $toDate = Carbon::now();
            }

            $salesReportTitle = ucwords('Sales Report from ') . $fromDate->format('d M, Y') . ' to ' . $toDate->format('d M, Y');
            $salesReportFilename = Str::slug($salesReportTitle) . '.pdf';
            $salesReportPath = storage_path('app/reports/' . $salesReportFilename);

            $purchaseReportTitle = 'Purchase Report from ' . $fromDate->format('d M, Y') . ' to ' . $toDate->format('d M, Y');
            $purchaseReportFilename = Str::slug($purchaseReportTitle) . '.pdf';
            $purchaseReportPath = storage_path('app/reports/' . $purchaseReportFilename);

            $salesData = $this->generateSalesReport($business, $fromDate, $toDate, $salesReportTitle);
            // $purchaseData = $this->generatePurchaseReport($business, $fromDate, $toDate, $purchaseReportTitle);

            $this->generateSalesPDFReport($salesData, $salesReportPath);
            // $this->generatepurchasePDFReport($purchaseData, $purchaseReportPath);

            // Send email with reports attached
            $email = $business->email;
            $subject = 'Business Reports';

            Mail::to($business->email)->send(new BusinessReportsMail($subject, $salesReportPath, $purchaseReportPath));

            // Update last_sent_at date
            BusinessReport::updateOrCreate(
                ['business_id' => $business->id],
                ['last_sent_at' => Carbon::now()]
            );
        }
    }

    private function generateSalesReport($business, $fromDate, $toDate, $salesReportTitle)
    {
        $data['title'] = $salesReportTitle;
        $data['business'] = $business;
        $data['products'] = Product::whereIn('shop_id', $business)
            ->whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate)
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

        Log::info('Sales Report Products:', $data['business']->toArray());

        return $data = [
            'title' => $data['title'],
            'products' => $data['products'],
            'business' => $data['business'],
        ];
    }

    // private function generatePurchaseReport($business, $fromDate, $toDate, $purchaseReportTitle)
    // {
    //     $data['title'] = $purchaseReportTitle;
    //     $data['business'] = $business;
    //     $data['products'] = Product::whereIn('shop_id', $business)
    //         ->whereDate('created_at', '>=', $fromDate)
    //         ->whereDate('created_at', '<=', $toDate)
    //          ->groupBy('name')
    //          ->orderBy('name', 'ASC')
    //          ->get([
    //              DB::raw('name as name'),
    //              DB::raw('date(created_at) as date'),
    //              DB::raw('group_concat(id) as ids'),
    //              DB::raw('COUNT(*) as "number"'),
    //              DB::raw('SUM(quantity) as "quantity"'),
    //              DB::raw('SUM(price) as "price"'),
    //          ])
    //          ->map(function ($product) use ($business, $fromDate, $toDate) {
    //              $purchasedWithinDateRange = $product->whereIn('shop_id', $business)
    //              ->where('created_at', '>=', $fromDate)
    //              ->where('created_at', '<=', $toDate)
    //              ->whereDate(DB::raw('DATE(created_at)'), [$fromDate, $toDate])
    //                 ->get();

    //              $product->quantity = $purchasedWithinDateRange->sum('pivot.quantity');
    //              $product->price = $purchasedWithinDateRange->sum('pivot.price');
    //              $product->number = $purchasedWithinDateRange->count('pivot.number');
    //              $product->id = $purchasedWithinDateRange->find('pivot.id');

    //              return $product;
    //          });

    //     return $data = [
    //         'title' => $data['title'],
    //         'products' => $data['products'],
    //         'business' => $data['business'],
    //     ];
    // }

    // private function generatePurchasePDFReport($data, $filePath)
    // {
    //     $pdf = Pdf::loadView('vendor.auto.purchase_autoreport', $data);

    //     $pdf->save($filePath);
    // }

    private function generateSalesPDFReport($data, $filePath)
    {
        $pdf = Pdf::loadView('vendor.auto.sales_autoreport', $data);

        $pdf->save($filePath);
    }
}
