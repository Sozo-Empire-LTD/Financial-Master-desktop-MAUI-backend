<?php

namespace App\Console;

use App\Business;
use App\Notifications\ProductExpired;
use App\Notifications\ProductFinish;
use App\Product;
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
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            $products = Product::all();
            foreach ($products as $product){
                $quantity = $product->C_quantity();
                if($product->min != null && $product->min >= $quantity){
                    $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                    $users = \App\User::whereIn('id', $user_ids)->get();
                    $business = Business::findOrFail($product->shop_id);

                    foreach ($users as $user){
                        $user->notify(new ProductFinish($product, $business, $user, $quantity));
                    }
                }
                if($product->expires_on != null){
                    $now = Carbon::now();
                    $expire = Carbon::make($product->expires_on);
                    $notify_date = $now->addDays($product->signal);
                    if($expire->lt($notify_date)){
                        $business = Business::findOrFail($product->shop_id);
                        $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                        $users = \App\User::whereIn('id', $user_ids)->get();
                        foreach ($users as $user){
                            $user->notify(new ProductExpired($product, $business, $user));
                        }
                    }
                }
            }
        })->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
