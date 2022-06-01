<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('products/check_expire','Vendor\POS\PurchaseController@expiredPurchase');
Route::get('products/profits','TransactionController@oneMonth');
Route::get('products/topsales','API\SearchController@topProducts');
Route::get('translation/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'es', 'fr'])) {
        abort(400);
    }
    App::setLocale($locale);
    \Illuminate\Support\Facades\Log::debug(App::getLocale());
    \Illuminate\Support\Facades\Log::debug(session()->all());
    session()->put('locale', $locale);

});
