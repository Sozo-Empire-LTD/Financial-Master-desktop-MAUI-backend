<?php

namespace App\Console;

use App\Business;
use App\Jobs\AutoSendReports;
use App\Jobs\CheckBusinessReports;
use App\Jobs\SendVerification;
use App\Jobs\SuspendUnverifiedUser;
use App\Notifications\ProductExpired;
use App\Notifications\ProductFinished;
use App\Product;
use App\Purchase;
use App\ScheduledReport;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {

        $schedule->job(new CheckBusinessReports())->everySecond();
        // $schedule->job(new SendVerification())->daily();

        $schedule->command('promotions:delete-expired')->daily();

       /*
        * Job for Automatic Generation and Sending of Reports
        */
        // $schedule->call(function () {
        //     $businesses = Business::all();

        //     foreach ($businesses as $business) {
        //         try {
        //             $businessReport = ScheduledReport::where('business_id', $business->id)->first();

        //             // Skip businesses without a scheduled report
        //             if (!$businessReport) {
        //                 continue;
        //             }

        //             $interval = $businessReport->report_intervals ?? 'weekly';
        //             $lastSentAt = $businessReport->last_sent_at;
        //             $shouldDispatch = false;

        //             if ($lastSentAt === null) {
        //                 // No report sent yet, should dispatch
        //                 $shouldDispatch = true;
        //             } else {
        //                 // Check if enough time has elapsed based on the interval
        //                 $lastSent = Carbon::parse($lastSentAt);
        //                 $now = Carbon::now();

        //                 switch ($interval) {
        //                     case 'daily':
        //                         $shouldDispatch = $lastSent->lt($now->subDay());
        //                         break;
        //                     case 'weekly':
        //                         $shouldDispatch = $lastSent->lt($now->subWeek());
        //                         break;
        //                     case 'monthly':
        //                         $shouldDispatch = $lastSent->lt($now->subMonth());
        //                         break;
        //                     case 'quarterly':
        //                         $shouldDispatch = $lastSent->lt($now->subQuarter());
        //                         break;
        //                     case 'semiannually':
        //                         $shouldDispatch = $lastSent->lt($now->subMonths(6));
        //                         break;
        //                     case 'annually':
        //                         $shouldDispatch = $lastSent->lt($now->subYear());
        //                         break;
        //                 }
        //             }

        //             // Dispatch the job if conditions are met
        //             if ($shouldDispatch) {
        //                 AutoSendReports::dispatch($business);
        //             }
        //         } catch (\Exception $e) {
        //             // Log errors for debugging purposes
        //             \Log::error('Error processing report for business ID: ' . $business->id . ' - ' . $e->getMessage());
        //         }
        //     }
        // })->daily();

        $schedule->job(new AutoSendReports())->dailyAt('09:00')  ;


        

        $schedule->job(new SuspendUnverifiedUser())->everyMinute();

        /*
         * Run Expire products and Product Finish Job
         */
        $schedule->call(function () {
            $products = Product::all();
            foreach ($products as $product) {
                $quantity = $product->C_quantity();
                if ($product->min != null && $product->min >= $quantity) {
                    $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                    $users = \App\User::whereIn('id', $user_ids)->get();
                    $business = Business::findOrFail($product->shop_id);

                    foreach ($users as $user) {
                        $user->notify(new ProductFinished($product, $business, $user, $quantity));
                    }
                }
            }
            $products = Product::all();
            $now = Carbon::now();
            $yesterday = $now->subDay();
            $new_purchase_array = collect([]);

            foreach ($products as $product) {
                $purchases = $product->purchase()->latest()->get();
                $purchase_quantity = $product->total_purchases($now)->quantity;
                $purchase_quantity = $product->total_purchases($now)->quantity;
                $purchase_quantity_sum = 0;
                $product_left = $product->C_quantityDated($yesterday) + $purchase_quantity;
                $sales = $product->sale()->whereDate('updated_at', '=', $now)->get();
                $total_sales_quantity = $sales->pluck('quantity')->sum();

                foreach ($purchases as $index => $purchase) {
                    $purchase_quantity_sum += $purchase->quantity;
                    if ($purchase_quantity_sum >= $product_left) {
                        $purchase_last_index = $index;
                        if ($index != 0) {
                            $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                            if ($purchase->expires_on != null || !empty($purchase->expires_on)) {
                                $new_purchase_array->prepend($purchase);
                            }
                            break;
                        } else {
                            $purchase->quantity = $total_sales_quantity;
                            if ($purchase->expires_on != null || !empty($purchase->expires_on)) {
                                $new_purchase_array->prepend($purchase);
                            }
                            break;
                        }
                    } elseif ($purchase->expires_on != null || !empty($purchase->expires_on)) {
                        $new_purchase_array->prepend($purchase);
                    }
                }
            }

            foreach ($new_purchase_array as $purchaseProduct) {
                $product = Product::findOrFail($purchaseProduct->product_id);
                if ($purchaseProduct->expires_on != null) {
                    $now = Carbon::now();
                    $expire = Carbon::make($purchaseProduct->expires_on);
                    $notify_date = $now->addDays($product->signal);
                    if ($expire->lt($notify_date)) {
                        $business = Business::findOrFail($product->shop_id);
                        $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                        $users = \App\User::whereIn('id', $user_ids)->get();
                        $purchase = Purchase::findOrFail($purchaseProduct->purchase_id);
                        foreach ($users as $user) {
                            $user->notify(new ProductExpired($product, $business, $user, $purchase, $purchaseProduct));
                        }
                    }
                }
            }
        })->everyFourHours();

        \Log::debug('schedule run');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
