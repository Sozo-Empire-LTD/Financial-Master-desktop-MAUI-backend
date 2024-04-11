<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BusinessController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\RolesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendor\AssetsController;
use App\Http\Controllers\Vendor\LiabilitiesController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\VerifyAccountController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Vendor\POS\CashierController;
use App\Http\Controllers\Vendor\POS\AttendantController;
use App\Http\Controllers\Vendor\IncomeController;
use App\Http\Controllers\Vendor\POS\SalesController;
use App\Http\Controllers\Vendor\ExpensesController;
use App\Http\Controllers\Vendor\POS\CategoriesController;
use App\Http\Controllers\Vendor\POS\PurchaseController;
use App\Http\Controllers\Vendor\POS\DefectController;
use App\Http\Controllers\Vendor\POS\PurchaseOrderController;
use App\Http\Controllers\Vendor\POS\PromotionController;

/*======================= ADMIN DASHBOARD AND FUNCTIONS ===================*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::group(['middleware' => 'admin'], function () {
        Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Admin\DashboardController@index']);

        Route::group(['prefix' => 'business', 'as' => 'business.'], function () {

            Route::get('/pending', [BusinessController::class, 'pending'])->name('pending');
            Route::get('/deleted', [BusinessController::class, 'deleted'])->name('deleted');
            Route::post('/{status}', [BusinessController::class, 'update'])->name('status.update');
            Route::post('rate/{status}', [BusinessController::class, 'updateRateChange'])->name('rate.update');
            Route::post('splitsale/{status}', [BusinessController::class, 'pdateSplitSale'])->name('splitsale.update');
            Route::post('stockborrow/{status}', [BusinessController::class, 'updateStockBorrow'])->name('stockborrow.update');
            Route::post('companies_debts/{status}', [BusinessController::class, 'updateCompaniesDebtsAllow'])->name('allowcomdebts.update');
            Route::post('accounting/{status}', [BusinessController::class, 'updateAccounting'])->name('accounting.update');
            Route::get('{status}', [BusinessController::class, 'status'])->name('status');
            Route::get('', [BusinessController::class, 'index'])->name('all');
            Route::post('update/shop_member/', [BusinessController::class, 'update_business_members'])->name('update_member');
            Route::post('update/shop_products/', [BusinessController::class, 'update_business_products'])->name('update_products');
        });

        Route::resource('account', AdminController::class);

        /* ================== USEER CONTROL FROM ADMIN PANEL=================== */
        Route::group(['prefix' => '/users', 'as' => 'users.'], function () {

            Route::post('/{id}', [UserController::class, 'update'])->name('status.update');
            Route::get('/{id}', [UserController::class, 'status'])->name('status');
            Route::get('', [UserController::class, 'index'])->name('all');
        });
    });
});

/* ==================== USER ROUTES AND LISTENING ==================== */
Route::name('user.')->group(function () {

    //LOGIN
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('logout', [LoginController::class, 'logout'])->name('logout');

    // RESGISTRATION
    Route::get('select-organisation', ['middleware' => 'doNotCacheResponse', 'uses' => 'Auth\LoginController@select'])->name('select');
    Route::post('register', [RegisterController::class, 'register'])->name('register.submit');
    Route::get('register', [RegisterController::class, 'registerForm'])->name('register');

    // FORGOT PASSWORD AND RESET PASSWORD
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.request');

    // RESET PASSWORD AND VERIFY
    Route::post('/reset-password', [ProfileController::class, 'resetPwd'])->name('profile.password.reset');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password/{token}', [ResetPasswordController::class, 'reset'])->name('password.reset');
    Route::get('/verify-account/{token}', [VerifyAccountController::class, 'verify'])->name('verify.account');

    // restore products
    Route::post('pos/products/restore/{product_id}', 'Vendor\POS\ProductController@restore')->name('products.restore');
    Route::get('pos/products/restore', 'Vendor\POS\ProductController@restoreProduct');

    Route::group(['middleware' => [
        'auth:user'
        /**, 'verified'**/
    ]], function () {
        Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Vendor\DashboardController@index']);

        Route::resource('org', 'Vendor\OrganisationController');
        Route::group(['middleware' => ['active_shop']], function () {
            Route::group(['as' => 'shop.', 'prefix' => 'pos'], function () {

                Route::resource('products', 'Vendor\POS\ProductController');
                Route::post('products/{slug}/addSub', 'Vendor\POS\ProductController@addSub')->name('products.addSub');
                Route::get('products/{slug}/addSub', 'Vendor\POS\ProductController@show')->name('products.addSub');
                Route::resource('categories', CategoriesController::class);
                Route::resource('sales', SalesController::class);
                Route::resource('attendant', AttendantController::class);
                Route::resource('cashier', CashierController::class);
                Route::resource('income', IncomeController::class);
                Route::resource('expenses', ExpensesController::class);
                Route::resource('liabilities', LiabilitiesController::class);
                Route::resource('shop/assets', AssetsController::class);

                Route::resource('defects', DefectController::class);
                Route::resource('purchase', PurchaseController::class);
                Route::resource('promotions', PromotionController::class);
                Route::resource('purchase_order', PurchaseOrderController::class);
                Route::resource('companies', 'CompanyController');
                Route::resource('customers', 'CustomerController');
                Route::resource('debts', 'DebtController');

                Route::get('debts/pay_debt/{debt_id}', 'DebtController@payDebt')->name('debts.pay');

                Route::get('transfers', 'Vendor\POS\TransferController@index')->name('transfers.index');
                Route::get('transfers/create', 'Vendor\POS\TransferController@create')->name('transfers.create');
                Route::post('transfers', 'Vendor\POS\TransferController@store')->name('transfers.store');

                Route::get('transfers/{transfer_id}', 'Vendor\POS\TransferController@show')->name('transfers.show');
                Route::delete('transfersS/{transfer_id}', 'Vendor\POS\TransferController@destroyS')->name('transfers.destroyS');
                Route::delete('transfersP/{transfer_id}', 'Vendor\POS\TransferController@destroyP')->name('transfers.destroyP');

                Route::put('transfers/{transfer_id}', 'Vendor\POS\TransferController@update')->name('transfers.update');
                Route::patch('transfers/{transfer_id}', 'Vendor\POS\TransferController@update')->name('transfers.update');
                Route::delete('transfers/{transfer_id}', 'Vendor\POS\TransferController@destroy')->name('transfers.delete');

                Route::get('/purchase/purchase_order/table', 'Vendor\POS\SalesController@topPurchase')->name('purchase.purchaseTable');
                Route::get('/purchase/sales_order/table', 'Vendor\POS\SalesController@topSales')->name('sales.purchaseTable');
                //                    Route::get('/stocks/purchase/order', 'Vendor\POS\PurchaseController@purchaseOrder');

                Route::post('stock/vendor/promotion_product', 'Vendor\POS\PromotionController@promotionProduct')->name('purchase_order');
                Route::delete('stock/vendor/promotion_product/{product_id}/{promotion_id}', 'Vendor\POS\PromotionController@promotionProductDelete');
                Route::post('stock/vendor/promotion_update/{promotion_id}', 'Vendor\POS\PromotionController@promotionProductAssign');
                Route::get('stock/vendor/promotion_update/{promotion_id}', 'Vendor\POS\PromotionController@promotionProductsShow');


                Route::get('stock', 'Vendor\POS\StockController@stock')->name('stock');
                Route::get('balance_sheet', 'Vendor\POS\AccountingController@balanceSheet')->name('balance_sheet_report');
                Route::get('profit_loss', 'Vendor\POS\AccountingController@PLStatement')->name('p_l_statement');



                Route::get('stock/vendor/purchase_order', 'Vendor\POS\StockController@purchaseOrder')->name('purchase_order');
                Route::get('stock/vendor/purchase_order/create', 'Vendor\POS\StockController@createPurchaseOrder')->name('purchase_order_create');
                Route::get('stock/vendor/purchase_order/purchase/{purchase_order_id}', 'Vendor\POS\PurchaseOrderController@purchaseOrderPurchase')->name('purchase_order_purchase');
                Route::get('stock/vendor/purchase_order/store', 'Vendor\POS\StockController@storePurchaseOrder')->name('purchase_order_store');
                Route::get('stock/vendor/purchase_order/view/all', 'Vendor\POS\StockController@allPurchaseOrders')->name('purchase_order.all');
                Route::get('stock_range', 'Vendor\POS\StockController@stock_range')->name('stock_range');

                Route::get('export_product', 'Vendor\ExportController@index')->name('export_product');
                Route::post('export_product', 'Vendor\ExportController@export')->name('export_product');

                Route::get('export_income', 'Vendor\ExportController@incometitle')->name('export_income');
                Route::post('export_income', 'Vendor\ExportController@exportinc')->name('export_income');
                Route::get('income', 'Vendor\IncomeController@index')->name('vendor.income.index');
                Route::get('shop_assets', 'Vendor\AssetsController@index')->name('vendor.shop_assets.index');
                Route::get('liabilities', 'Vendor\LiabilitiesController@index')->name('vendor.liabilities.index');


                Route::get('export_expenses', 'Vendor\ExportController@expensestitle')->name('export_expenses');
                Route::post('export_expenses', 'Vendor\ExportController@exportexp')->name('export_expenses');
            });
            Route::get('permissions/{slug?}', 'RolesController@permissions')->name('permissions');

            Route::get('roles', 'RolesController@roles')->name('roles');
            Route::get('roles/create', 'RolesController@create')->name('roles.create');
            Route::get('roles/{slug}/edit', 'RolesController@edit')->name('roles.edit');
            Route::post('roles/{slug}/edit', 'RolesController@update')->name('roles.update');
            Route::post('roles/create', 'RolesController@save')->name('roles.save');
            Route::get('roles/rates', 'RolesController@ratesUpdate')->name('permissions.rates');
            Route::post('rate_update', 'RolesController@updateRates')->name('update.rates');
            Route::post('admin/rate_update', 'Admin\BusinessController@updateRatez')->name('admin.update.rates');

            Route::get('user/roles', 'RolesController@userRoles')->name('users.roles');
            Route::resource('expenses', 'Vendor\ExpensesController');
            Route::resource('income', 'Vendor\IncomeController');
            Route::resource('liabilities', 'Vendor\LiabilitiesController');
            Route::resource('shop_assets', 'Vendor\AssetsController');

            Route::get('report/expenses', 'Vendor\ReportController@expenses')->name('expense_report');
            Route::get('report/income', 'Vendor\ReportController@income')->name('income_report');
            Route::get('report/sales', 'Vendor\ReportController@sales')->name('sales_report');
            Route::get('report/daily_sales', 'Vendor\Pos\StockController@daily_sales')->name('daily_sales_report');
            Route::get('report/transfers', 'Vendor\ReportController@transfers')->name('transfers_report');
            Route::get('report/purchase', 'Vendor\ReportController@purchase')->name('purchase_report');
            Route::get('report/general', 'Vendor\ReportController@general')->name('general_report');
            Route::get('report/valuation', 'Vendor\ReportController@valuation')->name('valuation_report');
            Route::get('report/category', 'Vendor\ReportController@category')->name('category_report');

            Route::get('users', 'Vendor\UserController@index')->name('users.index');
            Route::get('role/users', 'Vendor\UserController@roleindex')->name('users.roleindex');

            Route::post('users', 'Vendor\UserController@add')->name('inv.store');

            Route::get('users/edit_role/{slug}', 'Vendor\UserController@rolesView')->name('roles.assign');
            Route::post('users/edit_role/{slug}', 'Vendor\UserController@rolesStore')->name('roles.assign.post');
            Route::get('users/{slug}', 'Vendor\UserController@view')->name('view');
            Route::post('users/{slug}', 'Vendor\UserController@update')->name('view');

            // onboarding
            Route::post('/income-onboarding', 'Vendor\IncomeController@onboarding')->name('income.onboarding');
            Route::post('/expense-onboarding', 'Vendor\ExpensesController@onboarding')->name('expenses.onboarding');
            Route::post('/purchase-onboarding', 'Vendor\POS\PurchaseController@onboarding')->name('purchase.onboarding');
            Route::post('/sale-onboarding', 'Vendor\POS\SalesController@onboarding')->name('sale.onboarding');
        });

        Route::get('users/invitation/{slug}', 'Vendor\UserController@showInv')->name('inv.show');
        Route::post('users/invitation/{slug}', 'Vendor\UserController@confirmInv')->name('invitation.confirm');
        Route::get('/notifications/show', 'NotificationController@markAsRead')->name('notification.show');
        Route::get('/notifications/mark_all', 'NotificationController@markAllAsRead')->name('notification.mark_all');
    });

    Route::get('business/activate', 'Vendor\UserController@business')->name('business.activate');
});

Route::get('email/verify', 'Auth\VerificationController@show')->name('verification.notice');
Route::get('email/verify/{id}/{hash}', 'Auth\VerificationController@verify')->name('verification.verify');
Route::post('email/resend', 'Auth\VerificationController@resend')->name('verification.resend');

// soft delete for products
Route::post('pos/products/softDelete/{product_id}', 'Vendor\POS\ProductController@softDelete')->name('products.softDelete');
Route::post('pos/softDelete/{org_id}', 'Admin\BusinessController@softDelete')->name('shops.softDelete');
Route::post('pos/softRestore/{org_id}', 'Admin\BusinessController@softRestore')->name('shops.softRestore');

Route::get('/image/{filename}', 'ImageController@renderImage')->name('image.render');
Route::get('/document/{filename}', 'DocumentController@renderDocument')->name('document.render');

Route::group(['middleware' => 'auth'], function () {
    Route::get('profile', ['as' => 'profile', 'uses' => 'Auth\ProfileController@index']);
    Route::post('profile', ['as' => 'profile', 'uses' => 'Auth\ProfileController@update']);
});
Route::get('/set_current/{slug}', function ($slug) {
    \Session::put('current_business', $slug);
    return redirect(\Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard'));
})->name('set_current');

Route::get('/language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'es', 'fr'])) {
        abort(400);
    }
    app()->setLocale($locale);
    session()->put('locale', $locale);
    return redirect()->back();
});

Route::get('', ['as' => 'home', 'uses' => 'WelcomeController@index']);

Route::controller(SearchController::class)->prefix('search')->group(function () {

    Route::get('search/product', 'products')->name('search.product');
    Route::get('search/saleproduct', 'salesProducts')->name('search.saleproduct');
    Route::get('search/customers', 'customers')->name('search.customers');
    Route::get('top/product', 'topProducts')->name('top.product');
    Route::get('search/product_q', 'productsQ')->name('search.productQ');
    Route::get('search/product_promotion', 'productsPromo')->name('search.product_promotion');
});

// API
Route::get('products/profits_month', 'TransactionController@oneMonth');
Route::get('products/profits_week', 'TransactionController@oneWeek');
Route::get('products/profits_day', 'App\Http\Controllers\TransactionController@oneDay');

// Cashier Order manipulation
Route::get('/accept_order/{id}', 'Vendor\POS\CashierController@accept_order');
Route::get('/deny_order/{id}', 'Vendor\POS\CashierController@deny_order');

// split sales
Route::controller(RolesController::class)->prefix('split_roles')->group(function () {

    Route::post('/split-sales', 'splitSales')->name('user.roles.splitSales');
});

Route::controller(AssetsController::class)->prefix('assets')->group(function () {

    Route::get('/', 'index')->name('user.assets.index');
    Route::post('/store', 'store')->name('user.assets.store');
});

Route::controller(LiabilitiesController::class)->prefix('liabilities')->group(function () {

    Route::get('/', 'index')->name('liabilities.index');
    Route::post('/store', 'store')->name('liabilities.store');
});




Route::post('/dashboard/select-day', 'Vendor\DashboardController@selectDay')->name('selectDay');
Route::post('/attendant/update_stats', 'Vendor\POS\AttendantController@toggleStats')->name('toggleStatus');

// currency
Route::patch('/business/{id}/update-currency', 'Admin\BusinessController@updateCurrency')->name('business.update-currency');
Route::get('/convert', 'ConversionController@convert');

// Errors
Route::get('/denied', 'Admin\UserController@custom403ErrorPage')->name('custom_403_error');