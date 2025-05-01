<?php

// app/Helpers/CurrencyConverter.php

namespace App\Helpers;

use App\Business;
use App\BusinessRate;
use App\Currency;

class CurrencyConverter
{
    public static function convert($amount, $businessId = null)
    {
        // Get the business ID
        if($businessId != null)
        {
            $businessId = $businessId;
        }
        else
        {
            $businessId = get_b();
        }


        // Default currency
        $defaultCurrency = 'XAF';
        $toCurrency = $defaultCurrency;

        if ($businessId) {
            // Fetch the business and determine target currency
            $business = Business::find($businessId);
            $toCurrency = $business->business_currency ?? $defaultCurrency;

            // Retrieve existing rates from the database
            $existingRates = BusinessRate::where('business_id', $businessId)
                ->whereIn('currency_id', [1, 2, 3, 4])
                ->pluck('rate', 'currency_id'); // Use pluck for better performance

            // Map currency IDs to names for quick lookup
            $currencyMap = [
                1 => 'XAF',
                2 => 'NGN',
                3 => 'USD',
                4 => 'EUR',
                // Add more mappings as needed
            ];

            $currencyId = array_search($toCurrency, $currencyMap);

            if ($currencyId !== false && isset($existingRates[$currencyId])) {
                // Use the rate from existing rates
                $conversionRate = $existingRates[$currencyId];
            } else {
                // Fetch the rate from the Currency model
                $conversionRate = Currency::where('name', $toCurrency)->value('rate');
            }
        } else {
            // No business ID found, default to 'XAF'
            $conversionRate = Currency::where('name', $defaultCurrency)->value('rate');
        }
        $amount = floatval($amount);

        // Convert amount or use default if rate is not found
        return round($amount * ($conversionRate ?? 1), 2);
    }


    // Remove the static property with manual rates
    public static function getCurrencyCode()
    {
        // Fetch the business details
        $businessId = get_b();
        $business = Business::find(get_b());

        return $business->business_currency;
    }
    public static function getShopCurrencyCode($business_id)
    {
        // Fetch the business details
        $businessId = get_b();
        $business = Business::find($business_id);

        return $business->business_currency;
    }
     public static function getCurrencyIcon($currencyCode)
    {
        switch ($currencyCode) {
            case 'XAF':
                return 'fe-dollar-sign';
            case 'NGN':
                return 'fe-dollar-signa';
            case 'USD':
                return 'fe-dollar-signb';
            case 'EUR':
                return 'fe-dollar-signc';
            default:
                return 'fe-dollar-sign';
        }
    }

    public static function invert($amount, $businessId = null)
    {
       // Get the business ID
       if($businessId != null)
       {
           $businessId = $businessId;
       }
       else
       {
           $businessId = get_b();
       }

        $business = Business::find($businessId);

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

            return round($convertedAmount, 2);
        } else {
            // Log a warning if the target currency is not found in the database
            logger()->warning('Target currency not found in the database.');

            // You may want to return the original amount or handle this case differently
            return round($amount, 2);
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
            return round($amount, 2);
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

            return round($convertedAmount, 2);
        } else {
            // Log a warning if the source currency is not found in the database
            logger()->warning('Source currency not found in the database.');

            // You may want to return the original amount or handle this case differently
            return round($amount, 2);
        }
    }
}
