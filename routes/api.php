<?php

use Illuminate\Http\Request;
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
Route::get('products/topsales','Vendor\POS\SalesController@topSales');

