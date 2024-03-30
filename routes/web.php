<?php

Route::prefix('admin')->name('admin.')->group(function () {

    Route::group(['middleware' => 'admin'], function () {
        Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Admin\DashboardController@index']);

        Route::get('business/pending', 'Admin\BusinessController@pending')->name('business.pending');
        Route::get('business/deleted', 'Admin\BusinessController@deleted')->name('business.deleted');
        Route::post('business/{status}', 'Admin\BusinessController@update')->name('business.status.update');
        Route::post('business/rate/{status}', 'Admin\BusinessController@updateRateChange')->name('business.rate.update');
        Route::post('business/splitsale/{status}', 'Admin\BusinessController@updateSplitSale')->name('business.splitsale.update');
        Route::post('business/stockborrow/{status}', 'Admin\BusinessController@updateStockBorrow')->name('business.stockborrow.update');
        Route::post('business/companies_debts/{status}', 'Admin\BusinessController@updateCompaniesDebtsAllow')->name('business.allowcomdebts.update');

        Route::post('business/accounting/{status}', 'Admin\BusinessController@updateAccounting')->name('business.accounting.update');

        Route::get('business/{status}', 'Admin\BusinessController@status')->name('business.status');
        Route::get('business', 'Admin\BusinessController@index')->name('business.all');
        Route::post('business/update/shop_member/', 'Admin\BusinessController@update_business_members')->name('business.update_member');

        Route::post('business/update/shop_products/', 'Admin\BusinessController@update_business_products')->name('business.update_products');
        Route::resource('account', 'Admin\AdminController');
        Route::post('users/{id}', 'Admin\UserController@update')->name('users.status.update');
        Route::get('users/{id}', 'Admin\UserController@status')->name('users.status');
        Route::get('users', 'Admin\UserController@index')->name('users.all');
    });
});

Route::name('user.')->group(function () {
    Route::post('login', 'Auth\LoginController@login')->name('login.submit');
    Route::get('login', 'Auth\LoginController@showLoginForm')->name('login');
    Route::get('select-organisation', ['middleware' => 'doNotCacheResponse', 'uses' => 'Auth\LoginController@select'])->name('select');
    Route::post('register', 'Auth\RegisterController@register')->name('register.submit');
    Route::get('register', 'Auth\RegisterController@registerForm')->name('register');
    Route::get('logout', 'Auth\LoginController@logout')->name('logout');

    Route::get('/forgot-password', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
    Route::post('/forgot-password', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.request');

    Route::post('/reset-password', 'Auth\ProfileController@resetPwd')->name('profile.password.reset');
    Route::get('/reset-password/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
    Route::post('/reset-password/{token}', 'Auth\ResetPasswordController@reset')->name('password.reset');
    Route::get('/verify-account/{token}', 'VerifyAccountController@verify')->name('verify.account');

    // restore products
    Route::post('pos/products/restore/{product_id}', 'Vendor\POS\ProductController@restore')->name('products.restore');
    Route::get('pos/products/restore', 'Vendor\POS\ProductController@restoreProduct');

    Route::group(['middleware' => ['auth:user' /**, 'verified'**/]], function () {
        Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Vendor\DashboardController@index']);

        Route::resource('org', 'Vendor\OrganisationController');
        Route::group(['middleware' => ['active_shop']], function () {
            Route::group(['as' => 'shop.', 'prefix' => 'pos'], function () {

                Route::resource('products', 'Vendor\POS\ProductController');
                Route::post('products/{slug}/addSub', 'Vendor\POS\ProductController@addSub')->name('products.addSub');
                Route::get('products/{slug}/addSub', 'Vendor\POS\ProductController@show')->name('products.addSub');
                Route::resource('categories', 'Vendor\POS\CategoriesController');
                Route::resource('sales', 'Vendor\POS\SalesController');
                Route::resource('attendant', 'Vendor\POS\AttendantController');
                Route::resource('cashier', 'Vendor\POS\CashierController');
                Route::resource('income', 'Vendor\IncomeController');
                Route::resource('expenses', 'Vendor\ExpensesController');
                Route::resource('liabilities', 'Vendor\LiabilitiesController');
                Route::resource('shop_assets', 'Vendor\AssetsController');

                Route::resource('defects', 'Vendor\POS\DefectController');
                Route::resource('purchase', 'Vendor\POS\PurchaseController');
                Route::resource('promotions', 'Vendor\POS\PromotionController');
                Route::resource('purchase_order', 'Vendor\POS\PurchaseOrderController');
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
    Session::put('current_business', $slug);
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

// API
Route::get('search/product', 'API\SearchController@products')->name('search.product');
Route::get('search/saleproduct', 'API\SearchController@salesProducts')->name('search.saleproduct');
Route::get('search/customers', 'API\SearchController@customers')->name('search.customers');
Route::get('top/product', 'API\SearchController@topProducts')->name('top.product');
Route::get('search/product_q', 'API\SearchController@productsQ')->name('search.productQ');
Route::get('search/product_promotion', 'API\SearchController@productsPromo')->name('search.product_promotion');
Route::get('products/profits_month', 'TransactionController@oneMonth');
Route::get('products/profits_week', 'TransactionController@oneWeek');
Route::get('products/profits_day', 'App\Http\Controllers\TransactionController@oneDay');
// Cashier Order manipulation
Route::get('/accept_order/{id}', 'Vendor\POS\CashierController@accept_order');
Route::get('/deny_order/{id}', 'Vendor\POS\CashierController@deny_order');

// split sales
Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
    // ... other routes ...

    Route::post('roles/split-sales', 'RolesController@splitSales')->name('roles.splitSales');
});
Route::get('shop_assets', 'Vendor\AssetsController@index')->name('user.shop_assets.index');
Route::post('shop_assets_store', 'Vendor\AssetsController@store')->name('user.shop_assetz.store');
Route::get('liabilities', 'Vendor\LiabilitiesController@index')->name('user.liabilities.index');
Route::post('shop_liabilities_store', 'Vendor\LiabilitiesController@store')->name('user.liabilitiez.store');




Route::post('/dashboard/select-day', 'Vendor\DashboardController@selectDay')->name('selectDay');
Route::post('/attendant/update_stats', 'Vendor\POS\AttendantController@toggleStats')->name('toggleStatus');

// currency
Route::patch('/business/{id}/update-currency', 'Admin\BusinessController@updateCurrency')->name('business.update-currency');
Route::get('/convert', 'ConversionController@convert');

// Errors
Route::get('/denied', 'Admin\UserController@custom403ErrorPage')->name('custom_403_error');
