<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'shifts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'business_id',
        'morning_start',
        'morning_end',
        'afternoon_start',
        'afternoon_end',
        'night_start',
        'night_end',
    ];

    /**
     * Get the business that owns the shift.
     */
    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public static function getTimeRanges($businessId)
    {
        $shift = self::where('business_id', $businessId)->first();

        if (!$shift) {
            return null; // or return a default structure
        }

        return [
            'morning' => [$shift->morning_start, $shift->morning_end],
            'afternoon' => [$shift->afternoon_start, $shift->afternoon_end],
            'night' => [$shift->night_start, $shift->night_end],
        ];
    }

    /**
     * Save time ranges in the shifts table.
     *
     * @param int $businessId
     * @param array $timeRanges
     * @return void
     */
    public static function saveTimeRanges($businessId, array $timeRanges)
    {
        self::updateOrCreate(
            ['business_id' => $businessId],
            [
                'morning_start' => $timeRanges['morning'][0],
                'morning_end' => $timeRanges['morning'][1],
                'afternoon_start' => $timeRanges['afternoon'][0],
                'afternoon_end' => $timeRanges['afternoon'][1],
                'night_start' => $timeRanges['night'][0],
                'night_end' => $timeRanges['night'][1],
            ]
        );
    }
}
