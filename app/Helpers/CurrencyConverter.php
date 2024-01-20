<?php

// app/Helpers/CurrencyConverter.php

namespace App\Helpers;

use App\Business;
use App\Currency;
use App\BusinessRate;

class CurrencyConverter
{
    // Remove the static property with manual rates
    // protected static $manualRates = [
    //     'NGN' => 1.60,
    //     'USD' => 0.0017,
    //     'EUR' => 0.0015,
    // ];

    public static function convert($amount)
    {
        $businessId = get_b();
        $business = Business::find(get_b());

        $toCurrency = $business->business_currency; // Use business_currency if available, default to USD

        if ($toCurrency === 'XAF') {
            // No conversion needed if the target currency is XAF
            return $amount;
        }

        // Fetch conversion rate from the database
        $existingRates = BusinessRate::where('business_id', $businessId)
            ->whereIn('currency_id', [1, 2, 3, 4])
            ->get();

        if ($existingRates->isNotEmpty()) {
            // Find the rate for the specified currency in the existing rates
            $matchingRate = $existingRates->first(function ($rate) use ($toCurrency) {
                return $rate->currency->name === $toCurrency;
            });

            // If a matching rate is found, use it
            if ($matchingRate) {
                $conversionRate = $matchingRate->rate;
            } else {
                // If no matching rate is found, fetch the rate from the Currency table
                $conversionRate = Currency::where('name', $toCurrency)->value('rate');
            }
        } else {
            // If there are no existing rates, fetch the conversion rate from the default currency
            $conversionRate = Currency::where('name', $toCurrency)->value('rate');
        }

        // Now, $conversionRate contains the appropriate rate for the conversion

       
       
        
        if ($conversionRate) {
            // Convert using the fetched rate
            $convertedAmount = $amount * $conversionRate;
            return number_format($convertedAmount, 2);
        } else {
            // Log a warning if the target currency is not found in the database
            logger()->warning('Target currency not found in the database.');
            // You may want to return the original amount or handle this case differently
            return number_format($amount, 2);
        }
    }

    // Remove the static property with manual rates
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

        // Fetch conversion rate from the database
        $existingRates = BusinessRate::where('business_id', $businessId)
            ->whereIn('currency_id', [1, 2, 3, 4])
            ->get();

        if ($existingRates->isNotEmpty()) {
            // Find the rate for the specified currency in the existing rates
            $matchingRate = $existingRates->first(function ($rate) use ($toCurrency) {
                return $rate->currency->name === $toCurrency;
            });

            // If a matching rate is found, use it
            if ($matchingRate) {
                $conversionRate = $matchingRate->rate;
            } else {
                // If no matching rate is found, fetch the rate from the Currency table
                $conversionRate = Currency::where('name', $toCurrency)->value('rate');
            }
        } else {
            // If there are no existing rates, fetch the conversion rate from the default currency
            $conversionRate = Currency::where('name', $toCurrency)->value('rate');
        }


        if ($conversionRate) {
            // Convert using the fetched rate
            $convertedAmount = $amount / $conversionRate;
            return number_format($convertedAmount, 2);
        } else {
            // Log a warning if the target currency is not found in the database
            logger()->warning('Target currency not found in the database.');
            // You may want to return the original amount or handle this case differently
            return number_format($amount, 2);
        }
    }

    public static function impinvert($amount, $fromCurrency)
    {
        $businessId = get_b();
        $business = Business::find($businessId);

        // Set default 'toCurrency' to XAF if not provided
        $toCurrency = 'XAF';

        if ($fromCurrency === $toCurrency) {
            // No conversion needed if the currencies are the same
            return number_format($amount, 2);
        }

        // Fetch conversion rate from the database
        $existingRates = BusinessRate::where('business_id', $businessId)
            ->whereIn('currency_id', [1, 2, 3, 4])
            ->get();

        if ($existingRates->isNotEmpty()) {
            // Find the rate for the specified currency in the existing rates
            $matchingRate = $existingRates->first(function ($rate) use ($toCurrency) {
                return $rate->currency->name === $toCurrency;
            });

            // If a matching rate is found, use it
            if ($matchingRate) {
                $conversionRate = $matchingRate->rate;
            } else {
                // If no matching rate is found, fetch the rate from the Currency table
                $conversionRate = Currency::where('name', $toCurrency)->value('rate');
            }
        } else {
            // If there are no existing rates, fetch the conversion rate from the default currency
            $conversionRate = Currency::where('name', $toCurrency)->value('rate');
        }

        if ($conversionRate) {
            // Convert using the fetched rate
            $convertedAmount = $amount / $conversionRate;
            return number_format($convertedAmount, 2);
        } else {
            // Log a warning if the source currency is not found in the database
            logger()->warning('Source currency not found in the database.');
            // You may want to return the original amount or handle this case differently
            return number_format($amount, 2);
        }
    }
}
