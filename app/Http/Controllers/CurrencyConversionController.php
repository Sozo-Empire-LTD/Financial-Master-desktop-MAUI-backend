<?php

// app/Http/Controllers/ConversionController.php

namespace App\Http\Controllers;

use App\Helpers\CurrencyConverter;
use Illuminate\Http\Request;

class ConversionController extends Controller
{
    public function convert(Request $request)
    {
        $amount = $request->input('amount');
        $convertedAmount = CurrencyConverter::convert($amount);

        return response()->json(['convertedAmount' => $convertedAmount]);
    }
}
