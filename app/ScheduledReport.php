<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ScheduledReport extends Model
{
    protected $table = 'scheduled_reports';

    protected $fillable = [
        'business_id',
        'valuation',
        'income',
        'expense',
        'sales',
        'transfers',
        'purchases',
        'general',
        'report_intervals',
        'last_sent_at',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
