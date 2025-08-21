<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BusinessController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ReportSettingsController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Vendor\AssetsController;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\ExpensesController;
use App\Http\Controllers\Vendor\ExportController;
use App\Http\Controllers\Vendor\IncomeController;
use App\Http\Controllers\Vendor\LiabilitiesController;
use App\Http\Controllers\Vendor\OrganisationController;
use App\Http\Controllers\Vendor\POS\AccountingController;
use App\Http\Controllers\Vendor\POS\AttendantController;
use App\Http\Controllers\Vendor\POS\CashierController;
use App\Http\Controllers\Vendor\POS\CategoriesController;
use App\Http\Controllers\Vendor\POS\DefectController;
use App\Http\Controllers\Vendor\POS\BudgetingController;
use App\Http\Controllers\Vendor\POS\ProductController;
use App\Http\Controllers\Vendor\POS\ServiceController;
use App\Http\Controllers\Vendor\POS\PromotionController;
use App\Http\Controllers\Vendor\POS\PurchaseController;
use App\Http\Controllers\Vendor\POS\PurchaseOrderController;
use App\Http\Controllers\Vendor\POS\SalesController;
use App\Http\Controllers\Vendor\POS\StockController;
use App\Http\Controllers\Vendor\POS\TransferController;
use App\Http\Controllers\Vendor\ReportController;
use App\Http\Controllers\Vendor\ReportPrintController;
use App\Http\Controllers\Vendor\UserController as VendorUserController;
use App\Http\Controllers\VerifyAccountController;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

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

Route::get('products/check_expire', 'Vendor\POS\PurchaseController@expiredPurchase');
Route::get('products/profits', 'TransactionController@oneMonth');
Route::get('products/topsales', 'API\SearchController@topProducts');
Route::get('translation/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'es', 'fr'])) {
        abort(400);
    }
    App::setLocale($locale);
    Illuminate\Support\Facades\Log::debug(App::getLocale());
    Illuminate\Support\Facades\Log::debug(session()->all());
    session()->put('locale', $locale);

});


    //LOGIN
    Route::get('login', [LoginController::class, 'login']);

     //Register
    Route::post('register', [RegisterController::class, 'register']);

    // FORGOT PASSWORD AND RESET PASSWORD
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.request');

    // RESET PASSWORD AND VERIFY

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password/{token}', [ResetPasswordController::class, 'reset'])->name('password.reset');
    Route::get('/verify-account/{token}', [VerifyAccountController::class, 'verify'])->name('verify.account');




    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('logout', [LoginController::class, 'logout']);

        Route::get('dashboard-details/{businessId}',[DashboardController::class, 'dashBoardDetails']);

         // RESGISTRATION
        Route::get('select-organisation', ['middleware' => 'doNotCacheResponse', 'uses' => 'Auth\LoginController@select'])->name('select');
        Route::post('/reset-password', [ProfileController::class, 'resetPwd']);


        //proucts api

        Route::get('/get-products/{businessId}', [ProductController::class, 'getProducts']);
        Route::post('/pos/products/create/{businessId}', [ProductController::class, 'storeProduct']);
        Route::put('/pos/products/update/{ProductSlug}/{businessId}', [ProductController::class, 'updateProduct']);

        Route::get('/products/categories/{businessId}', [ProductController::class, 'getProductsCategories']);
        Route::get('/products/product-Detail/{slug}', [ProductController::class, 'getProductDetail']);

        Route::get('/pos/sales/{businessId}', [SalesController::class, 'getSaleRecords']);
        Route::get('/search/saleproduct/{businessId}', [SearchController::class, 'salesProductsApi']);


        // Route::resource('sales', SalesController::class);
       Route::post('/pos/sales/create/{businessId}', [SalesController::class, 'createSale']);
       Route::post('/pos/sales/sync', [SalesController::class, 'syncOfflineSale']);
       Route::post('/pos/sales/sync-update', [SalesController::class, 'syncOfflineSaleUpdate']);
       Route::put('/pos/update-sale/{businessId}/{slug}', [SalesController::class, 'updateSale']);
       Route::get('/pos/sales-detail/{slug}', [SalesController::class, 'getSaleDetails']);
       Route::get('/pos/sales-products/{saleId}', [SalesController::class, 'getSaleProductsDetail']);

       Route::get('/pos/purchase/{businessId}', [PurchaseController::class, 'getPurchaseRecords']);
       Route::get('/pos/purchase-detail/{slug}', [PurchaseController::class, 'getPurchaseDetails']);
       Route::post('/pos/purchase/create/{businessId}', [PurchaseController::class, 'storePurchases']);
        Route::put('/pos/update-purchase/{businessId}/{slug}', [PurchaseController::class, 'updatePurchase']);
    });


