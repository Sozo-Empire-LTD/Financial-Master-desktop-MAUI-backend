<?php

namespace App\Helpers;

class NumberToWords
{
    private static $ones = [
        '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine',
        'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen',
        'seventeen', 'eighteen', 'nineteen'
    ];

    private static $tens = [
        '', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'
    ];

    private static $thousands = ['', 'thousand', 'million', 'billion', 'trillion'];

    public static function convert($number)
    {
        if ($number == 0) {
            return 'zero';
        }

        $integerPart = (int)$number;
        $decimalPart = ($number - $integerPart) * 100;

        $words = self::convertToWords($integerPart);
        
        if ($decimalPart > 0) {
            $words .= ' and ' . self::convertToWords((int)$decimalPart) . ' cents';
        }

        return ucfirst($words);
    }

    private static function convertToWords($number)
    {
        if ($number < 20) {
            return self::$ones[$number];
        } elseif ($number < 100) {
            return self::$tens[(int)($number / 10)] . ' ' . self::$ones[$number % 10];
        } elseif ($number < 1000) {
            return self::$ones[(int)($number / 100)] . ' hundred ' . self::convertToWords($number % 100);
        } else {
            $baseUnit = (int) log($number, 1000);
            $unit = pow(1000, $baseUnit);
            return self::convertToWords((int)($number / $unit)) . ' ' . self::$thousands[$baseUnit] . ' ' . self::convertToWords($number % $unit);
        }
    }

   
}
