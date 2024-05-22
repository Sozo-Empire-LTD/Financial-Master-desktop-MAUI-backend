<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class TransactionType extends Model
{
    public function amount($business)
    {
        Log::debug('$businessssda');
        Log::debug($business);
        Log::debug('$businessssda');
        $total = 0;
        $data['business'] = [get_b()];
        if (!empty($business)) {
            Log::debug($business);
            $data['business'] = [];

            foreach ($business as $id) {
                array_push($data['business'], $id);
            }
        }
        $ps = $this->transactions()->whereIn('business_id', $data['business'])->get();
        foreach ($ps as $p) {
            $total += $p->amount;
        }

        return $total;
    }

    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'type_id');
    }
}
