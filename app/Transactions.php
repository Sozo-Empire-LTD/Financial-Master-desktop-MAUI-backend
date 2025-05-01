<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $fillable = [
        'slug',
        'business_id',
        'logged_by',
        'amount',
        'type_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function type()
    {
        return $this->belongsTo(TransactionType::class, 'type_id');
    }

    public static function getBusinessTransactions($businessId)
    {
        return Transactions::where('business_id', $businessId)
                             ->join('users', 'transactions.logged_by', '=', 'users.id')
                             ->join('transaction_types', 'transactions.type_id', '=', 'transaction_types.id')
                             ->select('transactions.*', 'users.first_name as FirstName', 'users.last_name as LastName', 'transaction_types.name as type')
                             ->orderBy('transactions.created_at', 'desc')
                             ->limit(20)
                             ->get();
    }
}
