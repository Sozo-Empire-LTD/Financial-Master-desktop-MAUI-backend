<?php

namespace App\Http\Controllers;

use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function compareTransactionsForOneDay($user_id)
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $today_money = 0;
        $yesterday_money = 0;
        /**
         * Transaction Types.
         */
        $today_money_collection = 0;
        $today_money_disbursement = 0;
        $today_money_remittance = 0;
        $yesterday_money_collection = 0;
        $yesterday_money_disbursement = 0;
        $yesterday_money_remittance = 0;

        /**
         * Transaction Status.
         */
        $today_money_success = 0;
        $today_money_pending = 0;
        $today_money_failed = 0;
        $yesterday_money_success = 0;
        $yesterday_money_pending = 0;
        $yesterday_money_failed = 0;

        $transactions_today = DB::table('transactions')->where('user_id', $user_id)->whereDay('created_at', $today)->get();
        $transactions_yesterday = DB::table('transactions')->where('user_id', $user_id)->whereDay('created_at', $yesterday)->get();
        $transactions_today_success = DB::table('transactions')
            ->where('user_id', $user_id)
            ->where('status', 'SUCCESSFUL')
            ->whereDay('created_at', $today)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('hour(created_at) as date'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        $transactions_today_pending = DB::table('transactions')
            ->where('user_id', $user_id)
            ->where('status', 'PENDING')
            ->whereDay('created_at', $today)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('hour(created_at) as date'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        $transactions_today_failed = DB::table('transactions')
            ->where('user_id', $user_id)
            ->where('status', 'FAILURE')
            ->whereDay('created_at', $today)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('hour(created_at) as date'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        /*
         * Foreach Today Transactions
         */
        foreach ($transactions_today as $transaction) {
            if ($transaction->type == 'Collection') {
                $today_money_collection += $transaction->amount;
            } elseif ($transaction->type == 'Disbursement') {
                $today_money_disbursement += $transaction->amount;
            } else {
                $today_money_remittance += $transaction->amount;
            }

            if ($transaction->status == 'SUCCESSFUL') {
                $today_money_success += $transaction->amount;
            } elseif ($transaction->status == 'PENDING') {
                $today_money_pending += $transaction->amount;
            } else {
                $today_money_failed += $transaction->amount;
            }

            $today_money += $transaction->amount;
        }

        /*
         *
         * Foreach Yesterdays Transactions
         */
        foreach ($transactions_yesterday as $transaction) {
            if ($transaction->type == 'Collection') {
                $yesterday_money_collection += $transaction->amount;
            } elseif ($transaction->type == 'Disbursement') {
                $yesterday_money_disbursement += $transaction->amount;
            } else {
                $yesterday_money_remittance += $transaction->amount;
            }

            if ($transaction->status == 'SUCCESSFUL') {
                $yesterday_money_success += $transaction->amount;
            } elseif ($transaction->status == 'PENDING') {
                $yesterday_money_pending += $transaction->amount;
            } else {
                $yesterday_money_failed += $transaction->amount;
            }
            $yesterday_money += $transaction->amount;
        }

        /*
         *
         * Check Money
         */
        if ($today_money == 0) {
            if ($yesterday_money == 0) {
                $percentage_transactions = 0;
            } else {
                $percentage_transactions = -$yesterday_money * 100;
            }
        } elseif ($yesterday_money == 0) {
            $percentage_transactions = $today_money * 100;
        } else {
            $percentage_transactions = ($today_money - $yesterday_money) / $yesterday_money * 100;
        }

        /*
         *
         * Check Money Collection
         */
        if ($today_money_collection == 0) {
            if ($yesterday_money_collection == 0) {
                $percentage_collection = 0;
            } else {
                $percentage_collection = -$yesterday_money_collection * 100;
            }
        } elseif ($yesterday_money_collection == 0) {
            $percentage_collection = $today_money_collection * 100;
        } else {
            $percentage_collection = ($today_money_collection - $yesterday_money_collection) / $yesterday_money_collection * 100;
        }

        /*
         *
         * Check money Disbursement
         */
        if ($today_money_disbursement == 0) {
            if ($yesterday_money_disbursement == 0) {
                $percentage_disbursement = 0;
            } else {
                $percentage_disbursement = -$yesterday_money_disbursement * 100;
            }
        } elseif ($yesterday_money_disbursement == 0) {
            $percentage_disbursement = $today_money_disbursement * 100;
        } else {
            $percentage_disbursement = ($today_money_disbursement - $yesterday_money_disbursement) / $yesterday_money_disbursement * 100;
        }

        /*
         *
         * Check Money Remittance
         */

        if ($today_money_remittance == 0) {
            if ($yesterday_money_remittance == 0) {
                $percentage_remittance = 0;
            } else {
                $percentage_remittance = -$yesterday_money_remittance * 100;
            }
        } elseif ($yesterday_money_remittance == 0) {
            $percentage_remittance = $today_money_remittance * 100;
        } else {
            $percentage_remittance = ($today_money_remittance - $yesterday_money_remittance) / $yesterday_money_disbursement * 100;
        }

        /*
         *
         * Check Money Success
         */

        if ($today_money_success == 0) {
            if ($yesterday_money_success == 0) {
                $percentage_success = 0;
            } else {
                $percentage_success = -$yesterday_money_success * 100;
            }
        } elseif ($yesterday_money_success == 0) {
            $percentage_success = $today_money_success * 100;
        } else {
            $percentage_success = ($today_money_success - $yesterday_money_success) / $yesterday_money_success * 100;
        }

        /*
         *
         * Check Money Pending
         */

        if ($today_money_pending == 0) {
            if ($yesterday_money_pending == 0) {
                $percentage_pending = 0;
            } else {
                $percentage_pending = -$yesterday_money_pending * 100;
            }
        } elseif ($yesterday_money_pending == 0) {
            $percentage_pending = $today_money_pending * 100;
        } else {
            $percentage_pending = ($today_money_pending - $yesterday_money_pending) / $yesterday_money_pending * 100;
        }

        /*
         *
         * Check Money Failure
         */

        if ($today_money_failed == 0) {
            if ($yesterday_money_failed == 0) {
                $percentage_failed = 0;
            } else {
                $percentage_failed = -$yesterday_money_failed * 100;
            }
        } elseif ($yesterday_money_failed == 0) {
            $percentage_failed = $today_money_failed * 100;
        } else {
            $percentage_failed = ($today_money_failed - $yesterday_money_failed) / $yesterday_money_failed * 100;
        }

        return $this->successResponse([
            'now_collection' => $today_money_collection,
            'now_disbursement' => $today_money_disbursement,
            'now_remittance' => $today_money_remittance,
            'now_total' => $today_money,
            'now_success' => $transactions_today_success,
            'now_pending' => $transactions_today_pending,
            'now_failed' => $transactions_today_failed,
            'transactions_now' => $transactions_today,
            'transactions_yesterday' => $transactions_yesterday,
            'percentage_transactions' => $percentage_transactions,
            'percentage_collection' => $percentage_collection,
            'percentage_disbursement' => $percentage_disbursement,
            'percentage_remittance' => $percentage_remittance,
            'percentage_success' => $percentage_success,
            'percentage_failure' => $percentage_failed,
            'percentage_pending' => $percentage_pending,
        ]);
    }

    public function oneWeekApi($business_id)
    {
        $today = Carbon::now();
        $oneWeek = $today->subWeek();
        $business_id = $business_id;


                        // Fetch sales
                $sales = DB::table('sales')
                ->where('shop_id', $business_id)
                ->whereDate('created_at', '>', $oneWeek)
                ->groupBy('date')
                ->orderBy('date', 'DESC')
                ->get([
                    DB::raw('date(created_at) as date'),
                    DB::raw('CONCAT(id) as id'),
                    DB::raw('COUNT(*) as number'),
                    DB::raw('SUM(amount) as amount')
                ]);

                // Fetch purchases
                $purchases = DB::table('purchases')
                    ->where('shop_id', $business_id)
                    ->whereDate('created_at', '>', $oneWeek)
                    ->groupBy('date')
                    ->orderBy('date', 'DESC')
                    ->get([
                        DB::raw('date(created_at) as date'),
                        DB::raw('COUNT(*) as number'),
                        DB::raw('SUM(amount) as amount')
                    ]);

                // Fetch sales grouped by ID
                $sales_product = DB::table('sales')
                    ->where('shop_id', $business_id)
                    ->whereDate('created_at', '>', $oneWeek)
                    ->groupBy('id')
                    ->orderBy('date', 'DESC')
                    ->get([
                        DB::raw('date(created_at) as date'),
                        DB::raw('id as id'),
                        DB::raw('COUNT(*) as number'),
                        DB::raw('SUM(amount) as amount')
                    ]);

                // Compute profits for each sale
                foreach ($sales_product as $sale) {
                    $sale->profit = $this->dailyProfits($sale->date, $sale->id);
                }

                // Group sales by date and calculate total profit per day
                $finalSales = [];
                foreach ($sales_product->groupBy('date') as $date => $salesGroup) {
                    $profit = $salesGroup->sum('profit');
                    $finalSales[] = ['date' => $date, 'profit' => $profit];
                }

                // Return JSON response
                return response()->json([
                    'profits' => $finalSales,
                    'sales' => $sales,
                    'purchases' => $purchases
                ], 200);

    }

    public function oneWeek()
    {
        $today = Carbon::now();
        $oneWeek = $today->subWeek();
        $business_id = get_b();

        $sales = DB::table('sales')
            ->where('shop_id', $business_id)
            ->whereDate('created_at', '>', $oneWeek)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('date(created_at) as date'),
                DB::raw('CONCAT(id) as id'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        $purchase = DB::table('purchases')
            ->where('shop_id', $business_id)
            ->whereDate('created_at', '>', $oneWeek)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('date(created_at) as date'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);
        $sales_product = DB::table('sales')
            ->where('shop_id', $business_id)
            ->whereDate('created_at', '>', $oneWeek)
            ->groupBy('id')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('date(created_at) as date'),
                DB::raw('id as id'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);
        $sales_id = $sales->pluck('id');
        $sales_dates = $sales->pluck('date');

        foreach ($sales_product as $sale) {
            $sale->profit = $this->dailyProfits($sale->date, $sale->id);
        }
        $finaleSales = [];

        foreach ($sales_product->groupBy('date') as $collec) {
            $profit = 0;
            $date = '';
            foreach ($collec as $item) {
                $profit += $item->profit;
                $date = $item->date;
            }
            $new_collect = ['date' => $date, 'profit' => $profit];
            array_push($finaleSales, $new_collect);
        }

        return ['profits' => $finaleSales, 'sales' => $sales, 'purchases' => $purchase];

        return $sales_product->groupBy('date')->toArray();

        //        return $this->dailyProfits($today, $sales_id);
    }

    public function oneDay()
    {
        $today = Carbon::now();
        $business_id = get_b();
        $sales = DB::table('sales')
            ->where('shop_id', $business_id)
            ->whereDate('created_at', $today)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('hour(created_at) as date'),
                DB::raw('CONCAT(id) as id'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        $purchase = DB::table('purchases')
            ->where('shop_id', $business_id)
            ->whereDate('created_at', $today)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('hour(created_at) as date'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);
        $sales_product = DB::table('sales')
            ->where('shop_id', $business_id)
            ->whereDate('created_at', $today)
            ->groupBy('id')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('hour(created_at) as date'),
                DB::raw('id as id'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        foreach ($sales_product as $sale) {
            $sale->profit = $this->dailyProfits($sale->date, $sale->id);
        }
        $finaleSales = [];

        foreach ($sales_product->groupBy('date') as $collec) {
            $profit = 0;
            $date = '';
            foreach ($collec as $item) {
                $profit += $item->profit;
                $date = $item->date;
            }
            $new_collect = ['date' => $date, 'profit' => $profit];
            array_push($finaleSales, $new_collect);
        }

        return ['profits' => $finaleSales, 'sales' => $sales, 'purchases' => $purchase];

        return $sales_product->groupBy('date')->toArray();

        //        return $this->dailyProfits($today, $sales_id);
    }

    public function oneMonth(Request $request)
    {
        $value = $request->param;
        $today = Carbon::now();
        $oneMonth = $today->subDays($value);
        $sales = DB::table('sales')
            ->where('shop_id', get_b())
            ->whereDate('created_at', '>', $oneMonth)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('day(created_at) as date'),
                DB::raw('CONCAT(id) as id'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        $purchase = DB::table('purchases')
            ->where('shop_id', get_b())
            ->whereDate('created_at', '>', $oneMonth)
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('day(created_at) as date'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);
        $sales_product = DB::table('sales')
            ->where('shop_id', get_b())
            ->whereDate('created_at', '>', $oneMonth)
            ->groupBy('id')
            ->orderBy('date', 'DESC')
            ->get([
                DB::raw('date(created_at) as date'),
                DB::raw('day(created_at) as dates'),
                DB::raw('id as id'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(amount) as "amount"')]);

        foreach ($sales_product as $sale) {
            $sale->profit = $this->dailyProfits($sale->date, $sale->id);
        }
        $finaleSales = [];

        foreach ($sales_product->groupBy('date') as $collec) {
            $profit = 0;
            $date = '';
            foreach ($collec as $item) {
                $profit += $item->profit;
                $date = $item->dates;
            }
            $new_collect = ['date' => $date, 'profit' => $profit];
            array_push($finaleSales, $new_collect);
        }

        return ['profits' => $finaleSales, 'sales' => $sales, 'purchases' => $purchase];

        return $sales_product->groupBy('date')->toArray();

        //        return $this->dailyProfits($today, $sales_id);
    }

    public function dailyTransactions()
    {
        $today = Carbon::today();
    }

    public function dailyProfits($date, $sale_id)
    {
        //        $product = Product::where('name', 'Red Beans')->first();
        $product_ids = [];
        $salesDay = DB::table('sales_product')->where('sales_id', $sale_id)->whereDate('created_at', $date)->get();
        foreach ($salesDay as $index => $sale) {
            if (!in_array($sale->product_id, $product_ids)) {
                array_push($product_ids, $sale->product_id);
            }
        }
        $total_profit = 0;
        foreach ($product_ids as $product_id) {
            $product = Product::findOrFail($product_id);
            $total_profit += $this->getProfit($date, $product, $sale_id);
        }

        return $total_profit;

        return ['profit' => $total_profit, 'product_ids' => $product_ids];
    }

    public function getProfit($date, $product, $sales_id)
    {
        $now = Carbon::make($date);
        $yesterday = $now->subDay();
        $purchases = $product->purchase()->latest()->get();
        $sales = $product->sale()->whereDate('updated_at', '=', $date)->where('sales_id', $sales_id)->get();
        $defects = $product->total_defects($date)->price;
        $purchase_quantity = $product->total_purchases($date)->quantity;
        $profit = 0;
        $purchase_last_index = null;
        $purchase_quantity_sum = 0;
        $product_left = $product->C_quantityDated($yesterday) + $purchase_quantity;
        $new_purchase_array = collect([]);
        $total_sales_quantity = $sales->pluck('quantity')->sum();
        $total_sales_array = $sales->map(function ($item, $key) {
            return $item->quantity * $item->price;
        });
        $total_sales_price = collect($total_sales_array)->sum();
        foreach ($purchases as $index => $purchase) {
            $purchase_quantity_sum += $purchase->quantity;
            if ($purchase_quantity_sum >= $product_left) {
                $purchase_last_index = $index;
                if ($index != 0) {
                    $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                    $new_purchase_array->prepend($purchase);
                    break;
                } else {
                    $purchase->quantity = $total_sales_quantity;
                    $new_purchase_array->prepend($purchase);
                    break;
                }
            } else {
                $new_purchase_array->prepend($purchase);
            }
        }

        $purchase_sum_price = 0;
        $purchase_new_sum_quantity = 0;
        if (count($sales) > 0) {
            foreach ($new_purchase_array as $index => $purchase) {
                $new_purchase_sum = $purchase_new_sum_quantity + $purchase->quantity;
                if ($new_purchase_sum > $total_sales_quantity) {
                    if ($index == 0) {
                        $price = $total_sales_quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    } else {
                        $quantity = $total_sales_quantity + $purchase->quantity - $new_purchase_sum;
                        $price = $quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    }
                    break;
                } elseif ($new_purchase_sum == $total_sales_quantity) {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    break;
                } else {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    $purchase_new_sum_quantity = $new_purchase_sum;
                }
            }
        }

        return $total_sales_price - $purchase_sum_price - $defects;
    }
}
