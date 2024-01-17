<?php

// app/Helpers/CurrencyConverter.php

namespace App\Helpers;

use App\Business;

class CurrencyConverter
{
    protected static $manualRates = [
        'NGN' => 1.60,
        'USD' => 0.0017,
        'EUR' => 0.0015,
    ];

    public static function convert($amount)
    {
        $businessId = get_b();
        $business = Business::find(get_b());

        $toCurrency = $business->business_currency; // Use business_currency if available, default to USD

        if ($toCurrency === 'XAF') {
            // No conversion needed if the target currency is XAF
            return $amount;
        }

        if (isset(self::$manualRates[$toCurrency])) {
            // Convert using manually specified rates
            $conversionRate = self::$manualRates[$toCurrency];
            $convertedAmount = $amount * $conversionRate;
            return number_format($convertedAmount, 2);
        } else {
            // Log a warning if the target currency is not found in the manually defined rates
            logger()->warning('Target currency not found in manually defined rates.');
            // You may want to return the original amount or handle this case differently
            return number_format($amount, 2);
        }
    }
    public static function getCurrencyCode()
    {
        // Fetch the business details
        $businessId = get_b();
        $business = Business::find(get_b());

        return $business->business_currency;
    }

    public static function invert($amount)
    {
        $businessId = get_b();
        $business = Business::find(get_b());

        $toCurrency = $business->business_currency; // Use business_currency if available, default to USD

        if ($toCurrency === 'XAF') {
            // No conversion needed if the target currency is XAF
            return $amount;
        }

        if (isset(self::$manualRates[$toCurrency])) {
            // Convert using manually specified rates
            $conversionRate = self::$manualRates[$toCurrency];
            return $amount / $conversionRate;
        } else {
            // Log a warning if the target currency is not found in the manually defined rates
            logger()->warning('Target currency not found in manually defined rates.');
            // You may want to return the original amount or handle this case differently
            return $amount;
        }
    }
}
