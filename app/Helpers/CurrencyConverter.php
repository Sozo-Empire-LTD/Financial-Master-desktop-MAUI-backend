<?php

// app/Helpers/CurrencyConverter.php

namespace App\Helpers;

use App\Business;
use App\BusinessRate;
use App\Currency;

class CurrencyConverter
{
    public static function convert($amount)
    {
        $businessId = get_b();

        if ($businessId) {
            $business = Business::find($businessId);

            $toCurrency = $business->business_currency ?? 'XAF'; // Default to USD if business_currency is not available

            $existingRates = BusinessRate::where('business_id', $businessId)
                ->whereIn('currency_id', [1, 2, 3, 4])
                ->get();

            if ($existingRates->isNotEmpty()) {
                $matchingRate = $existingRates->first(function ($rate) use ($toCurrency) {
                    $currencyName = '';

                    switch ($rate->currency_id) {
                        case 1:
                            $currencyName = 'XAF';
                            break;
                        case 2:
                            $currencyName = 'NGN';
                            break;
                        case 3:
                            $currencyName = 'USD';
                            break;
                        case 4:
                            $currencyName = 'EUR';
                            break;
                            // Add more cases as needed
                    }

                    return $currencyName === $toCurrency;
                });

                $conversionRate = $matchingRate ? $matchingRate->rate : Currency::where('name', $toCurrency)->value('rate');
            } else {
                $conversionRate = Currency::where('name', $toCurrency)->value('rate');
            }

            return $conversionRate ? round($amount * $conversionRate, 2) : round($amount, 2);
        } else {
            // If no business ID is found, default to 'XAF'
            $toCurrency = 'XAF';
            $conversionRate = Currency::where('name', $toCurrency)->value('rate');

            if ($conversionRate) {
                // Convert using the fetched rate
                $convertedAmount = $amount * $conversionRate;

                return round($convertedAmount, 2);
            } else {
                logger()->warning('Default currency rate not found in the database.');

                return round($amount, 2);
            }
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
