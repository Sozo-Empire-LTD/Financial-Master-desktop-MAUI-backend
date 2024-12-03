<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TransactionType extends Model
{
    // public function amount($business)
    // {
    //     Log::debug('$businessssda');
    //     Log::debug($business);
    //     Log::debug('$businessssda');
    //     $total = 0;
    //     $data['business'] = [get_b()];
    //     if (!empty($business)) {
    //         Log::debug($business);
    //         $data['business'] = [];

    //         foreach ($business as $id) {
    //             array_push($data['business'], $id);
    //         }
    //     }
    //     $ps = $this->transactions()->whereIn('business_id', $data['business'])->get();
    //     foreach ($ps as $p) {
    //         $total += $p->amount;
    //     }

    //     return $total;
    // }

    public function amountt($business, $month = null, $year = null)
    {
        Log::debug('Business IDs:', $business);

        // Set the default to contain the current business ID, but override if other businesses are selected
        $data['business'] = !empty($business) ? $business : [get_b()];

        // Logging the final business IDs for debugging
        Log::debug('Selected Business IDs: ' . implode(', ', $data['business']));

        // Initialize the query to filter by the selected business IDs
        $transactions = $this->transactions()->whereIn('business_id', $data['business']);
        
        // Apply the date range filtering if month and year are provided
        if ($month && $year) {
            $fromDate = Carbon::create($year, $month, 1)->startOfMonth();
            $toDate = Carbon::create($year, $month, 1)->endOfMonth();
            $transactions = $transactions->whereBetween('created_at', [$fromDate, $toDate]);
        }

        // Calculate the total amount for the filtered transactions
        $total = $transactions->sum('amount');

        return $total;
    }

    public function amounttdate($business, $startDate , $endDate)
    {
        Log::debug('Business IDs:', $business);

        // Set the default to contain the current business ID, but override if other businesses are selected
        $data['business'] = !empty($business) ? $business : [$business->id];

        // Logging the final business IDs for debugging
        Log::debug('Selected Business IDs: ' . implode(', ', $data['business']));

        // Initialize the query to filter by the selected business IDs
        $transactions = $this->transactions()->whereIn('business_id', $data['business']);
        
        // Apply the date range filtering if start and end dates are provided
        if ($startDate && $endDate) {
            $fromDate = Carbon::parse($startDate)->startOfDay();
            $toDate = Carbon::parse($endDate)->endOfDay();
            $transactions = $transactions->whereBetween('created_at', [$fromDate, $toDate]);
        }

        // Calculate the total amount for the filtered transactions
        $total = $transactions->sum('amount');

        return $total;
    }




    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'type_id');
    }
}
