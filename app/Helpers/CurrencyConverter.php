<?php

// app/Helpers/CurrencyConverter.php

namespace App\Helpers;

use App\Business;
use App\Currency;
use App\BusinessRate;

class CurrencyConverter
{
    public static function convert($amount)
    {
        $businessId = get_b();
        $business = Business::find(get_b());

        $toCurrency = $business->business_currency; // Use business_currency if available, default to USD


        // Fetch conversion rate from the database
        $existingRates = BusinessRate::where('business_id', $businessId)
            ->whereIn('currency_id', [1, 2, 3, 4])
            ->get();

        if ($existingRates->isNotEmpty()) {
            // Find the rate for the specified currency in the existing rates
            $matchingRate = $existingRates->first(function ($rate) use ($toCurrency) {
                $currencyName = '';
                // Assign currency names based on currency_id values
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

                // Check if the currency name matches the target currency
                return $currencyName === $toCurrency;
            });

            if ($matchingRate) {
                // If a matching rate is found, use it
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
            return round($convertedAmount, 2);
        } else {
            // Log a warning if the target currency is not found in the database
            logger()->warning('Target currency not found in the database.');
            // You may want to return the original amount or handle this case differently
            return round($amount, 2);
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
<<<<<<< HEAD
            return number_format($convertedAmount, 2);
=======
            return round($convertedAmount, 2);
>>>>>>> up/main
        } else {
            // Log a warning if the target currency is not found in the database
            logger()->warning('Target currency not found in the database.');
            // You may want to return the original amount or handle this case differently
<<<<<<< HEAD
            return number_format($amount, 2);
=======
            return round($amount, 2);
>>>>>>> up/main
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
<<<<<<< HEAD
            return number_format($amount, 2);
=======
            return round($amount, 2);
>>>>>>> up/main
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
<<<<<<< HEAD
            return number_format($convertedAmount, 2);
=======
            return round($convertedAmount, 2);
>>>>>>> up/main
        } else {
            // Log a warning if the source currency is not found in the database
            logger()->warning('Source currency not found in the database.');
            // You may want to return the original amount or handle this case differently
<<<<<<< HEAD
            return number_format($amount, 2);
=======
            return round($amount, 2);
>>>>>>> up/main
        }
    }
}
