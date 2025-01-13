<?php

use App\Http\Controllers\Admin\AdminController;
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
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

/*======================= ADMIN DASHBOARD AND FUNCTIONS ===================*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::group(['middleware' => 'admin'], function () {
        Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Admin\DashboardController@index']);

        Route::group(['prefix' => 'business', 'as' => 'business.'], function () {

            Route::get('/pending', [BusinessController::class, 'pending'])->name('pending');
            Route::get('/deleted', [BusinessController::class, 'deleted'])->name('deleted');
            Route::post('/{status}', [BusinessController::class, 'update'])->name('status.update');
            Route::post('rate/{status}', [BusinessController::class, 'updateRateChange'])->name('rate.update');
            Route::post('splitsale/{status}', [BusinessController::class, 'updateSplitSale'])->name('splitsale.update');
            Route::post('use_product_unit/{status}', [BusinessController::class, 'updateUseProductUnit'])->name('useprodunit.update');
            Route::post('stockborrow/{status}', [BusinessController::class, 'updateStockBorrow'])->name('stockborrow.update');
            Route::post('companies_debts/{status}', [BusinessController::class, 'updateCompaniesDebtsAllow'])->name('allowcomdebts.update');
            Route::post('accounting/{status}', [BusinessController::class, 'updateAccounting'])->name('accounting.update');
            Route::post('reporting/{status}', [BusinessController::class, 'updateReports'])->name('reports.update');
            Route::post('budgeting/{status}', [BusinessController::class, 'updateBudgeting'])->name('allowbudgeting.update');
            Route::get('{status}', [BusinessController::class, 'status'])->name('status');
            Route::get('', [BusinessController::class, 'index'])->name('all');
            Route::post('update/shop_member/', [BusinessController::class, 'update_business_members'])->name('update_member')->middleware(['middleware' => 'auth']);
            Route::post('update/shop_products/', [BusinessController::class, 'update_business_products'])->name('update_products')->middleware(['middleware' => 'auth']);
        });

        Route::resource('account', AdminController::class);

        /* ================== USER CONTROL FROM ADMIN PANEL=================== */
        Route::group(['prefix' => '/users', 'as' => 'users.'], function () {

            Route::post('/{id}', [UserController::class, 'update'])->name('status.update');
            Route::patch('/user/{id}/verify', [UserController::class, 'verifyuse'])->name('verifyuse');
            Route::patch('/user/{id}/suspend', [UserController::class, 'verifysus'])->name('verifyause');
            Route::patch('/user/{id}/restore', [UserController::class, 'verifysusa'])->name('verifyausea');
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


    Route::group(['middleware' => [
        'auth',
        /**, 'verified'**/
    ]], function () {
        
        // restore products
        Route::controller(ProductController::class)->prefix('pos/products/restore')->group(function () {
            Route::get('', 'restoreProduct');
            Route::post('/{product_id}', [ProductController::class, 'restore'])->name('products.restore');
        });

        // restore services
        Route::controller(ServiceController::class)->prefix('pos/services/restore')->group(function () {
            Route::get('', 'restoreService');
            Route::post('/{service_id}', [ServiceController::class, 'restore'])->name('services.restore');
        });
        Route::controller(ServiceController::class)->prefix('pos/services/record')->group(function () {
            Route::get('', 'recordServ');
        
        });
        Route::controller(ServiceController::class)->prefix('pos/services/service_sales')->group(function () {
            Route::get('', 'serviceSales');
        
        });
        Route::controller(ServiceController::class)->prefix('pos/services/pending_service_sales')->group(function () {
            Route::get('', 'pendingServiceSales');
        
        });
        Route::controller(ServiceController::class)->prefix('pos/services/failed_service_sales')->group(function () {
            Route::get('', 'failedServiceSales');
        
        });
   
    

   
        Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'Vendor\DashboardController@index']);

        Route::resource('org', OrganisationController::class);

        Route::group(['middleware' => ['active_shop']], function () {
            Route::group(['as' => 'shop.', 'prefix' => 'pos'], function () {

                Route::resource('products', ProductController::class);
                Route::resource('services', ServiceController::class);

                //============ GROUP SIMILAR ROUTE ENDPOINT ==========
                Route::controller(ProductController::class)->prefix('products/{slug}/addSub')->group(function () {
                    Route::post('', 'addSub')->name('products.addSub');
                    Route::get('', 'show')->name('products.addSub');
                });

                /*==================== GENERAL ROUTES ==================== */
                Route::resource('categories', CategoriesController::class);
                Route::resource('sales', SalesController::class);
                Route::resource('attendant', AttendantController::class);
                Route::resource('cashier', CashierController::class);
                Route::resource('income', IncomeController::class);
                Route::resource('expenses', ExpensesController::class);
                Route::resource('liabilities', LiabilitiesController::class);
                Route::resource('shop/assets', AssetsController::class);
                Route::resource('defects', DefectController::class);
                Route::resource('budgeting', BudgetingController::class);
                Route::resource('purchase', PurchaseController::class);
                Route::resource('promotions', PromotionController::class);
                Route::resource('purchase_order', PurchaseOrderController::class);
                Route::resource('companies', CompanyController::class);
                Route::resource('customers', CustomerController::class);
                Route::resource('debts', DebtController::class);
                Route::get('debts/pay_debt/{debt_id}', [DebtController::class, 'payDebt'])->name('debts.pay');

                /*============ Transfers Routes ============ */
                Route::controller(TransferController::class)->prefix('transfers')->group(function () {
                    Route::get('', 'index')->name('transfers.index');
                    Route::get('/create', 'create')->name('transfers.create');
                    Route::post('/store', 'store')->name('transfers.store');

                    Route::get('/{transfer_id}', 'show')->name('transfers.show');
                    Route::delete('S/{transfer_id}', 'destroyS')->name('transfers.destroyS');
                    Route::delete('P/{transfer_id}', 'destroyP')->name('transfers.destroyP');

                    Route::put('/{transfer_id}', 'update')->name('transfers.update');
                    Route::patch('/{transfer_id}', 'update')->name('transfers.update');
                    Route::delete('/{transfer_id}', 'destroy')->name('transfers.delete');
                });

                Route::controller(SalesController::class)->prefix('purchase')->group(function () {
                    Route::get('/purchase_order/table', 'topPurchase')->name('purchase.purchaseTable');
                    Route::get('/sales_order/table', 'topSales')->name('sales.purchaseTable');
                });

                //Route::get('/stocks/purchase/order', 'Vendor\POS\PurchaseController@purchaseOrder');

                /*=============== PROMOTIONS ROUTES ===============*/
                Route::controller(PromotionController::class)->prefix('stock/vendor')->group(function () {
                    Route::post('/promotion_product', 'promotionProduct')->name('purchase_order');
                    Route::delete('/promotion_product/{product_id}/{promotion_id}', 'promotionProductDelete');
                    Route::post('/promotion_update/{promotion_id}', 'promotionProductAssign');
                    Route::get('/promotion_update/{promotion_id}', 'promotionProductsShow');
                    Route::get('/promotion/{id}/assign', [PromotionController::class, 'promotionProductsShow'])->name('promotionProductsShow');
                });

                Route::get('balance_sheet', [AccountingController::class, 'balanceSheet'])->name('balance_sheet_report');
                Route::get('profit_loss', [AccountingController::class, 'PLStatement'])->name('p_l_statement');

                /*=============== STOCK ROUTES ===============*/
                Route::get('stock', [StockController::class, 'stock'])->name('stock'); 
                // pos/stock
                Route::controller(StockController::class)->prefix('stock/vendor/purchase_order')->group(function () {
                    Route::get('', 'purchaseOrder')->name('purchase_order');
                    Route::get('/create', 'createPurchaseOrder')->name('purchase_order_create');
                    Route::get('/store', 'storePurchaseOrder')->name('purchase_order_store');
                    Route::get('/view/all', 'allPurchaseOrders')->name('purchase_order.all');
                    
                });

                Route::get('stock/vendor/purchase_order/purchase/{purchase_order_id}', [PurchaseOrderController::class, 'purchaseOrderPurchase'])->name('purchase_order_purchase');

                /*==================== EXPORT ROUTES ====================*/
                Route::controller(ExportController::class)->prefix('export')->group(function () {
                    Route::get('/product', 'index')->name('export_product');
                    Route::post('/product', 'export')->name('export_product');

                    Route::get('/categories_exp', 'cat_index')->name('export_categories');
                    Route::post('/categories_exp', 'cat_export')->name('export_categories');

                    Route::get('/income', 'incometitle')->name('export_income');
                    Route::post('/income', 'exportinc')->name('export_income');
                    Route::get('export_expenses', 'expensestitle')->name('export_expenses');
                    Route::post('export_expenses', 'exportexp')->name('export_expenses');
                });

                Route::get('income', 'Vendor\IncomeController@index')->name('vendor.income.index');
                Route::get('shop_assets', 'Vendor\AssetsController@index')->name('vendor.shop_assets.index');
            });

            /*==================== ROLES ROUTES ====================*/
            Route::controller(RolesController::class)->group(function () {
                Route::group(['as' => 'roles.', 'prefix' => 'roles'], function () {
                    Route::get('', 'roles')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::get('/{slug}/edit', 'edit')->name('edit');
                    Route::post('/{slug}/edit', 'update')->name('update');
                    Route::post('/create', 'save')->name('save');
                });

                Route::post('rate_update', 'updateRates')->name('update.rates');
                Route::get('c/r/rates', 'ratesUpdate')->name('permissions.rates');
                Route::get('permissions/{slug?}', 'permissions')->name('permissions');
                Route::get('user/roles', 'userRoles')->name('users.roles');
            });

            Route::post('admin/rate_update', 'Admin\BusinessController@updateRatez')->name('admin.update.rates');
            Route::resource('expenses', ExpensesController::class);
            Route::resource('income', IncomeController::class);
            Route::resource('shop_assets', AssetsController::class);
            Route::resource('shop_liabilities', LiabilitiesController::class);

            /*==================== ENDPOINTS FOR REPORTS ROUTES ====================*/
          

            Route::get('role/users', [VendorUserController::class, 'roleindex'])->name('users.roleindex');

            //==================== GROUP USER ENDPOINT ROUTES ====================
            Route::controller(VendorUserController::class)->prefix('users')->group(function () {

                Route::get('', 'index')->name('users.index');
                Route::post('', 'add')->name('inv.store');
                Route::get('/edit_role/{slug}', 'rolesView')->name('roles.assign');
                Route::post('/edit_role/{slug}', 'rolesStore')->name('roles.assign.post');
                Route::get('/{slug}', 'view')->name('view');
                Route::post('/{slug}', 'update')->name('view');
                Route::get('/invitation/{slug}', 'showInv')->name('inv.show');
                Route::post('/invitation/{slug}', 'confirmInv')->name('invitation.confirm');

            });

            // onboarding
            Route::post('/income-onboarding', 'Vendor\IncomeController@onboarding')->name('income.onboarding');
            Route::post('/expense-onboarding', 'Vendor\ExpensesController@onboarding')->name('expenses.onboarding');
            Route::post('/purchase-onboarding', 'Vendor\POS\PurchaseController@onboarding')->name('purchase.onboarding');
            Route::post('/sale-onboarding', 'Vendor\POS\SalesController@onboarding')->name('sale.onboarding');
            Route::post('/service-onboarding', 'Vendor\POS\ServiceController@onboarding')->name('service.onboarding');
        });

        Route::get('/notifications/show', 'NotificationController@markAsRead')->name('notification.show');
        Route::get('/notifications/mark_all', 'NotificationController@markAllAsRead')->name('notification.mark_all');
    });

    Route::get('business/activate', 'Vendor\UserController@business')->name('business.activate')->middleware(['middleware' => 'auth']);
});

Route::controller(VerificationController::class)->prefix('email')->middleware(['middleware' => 'auth'])->group(function () {
    Route::get('/verify', 'show')->name('verification.notice');
    Route::get('/verify/{id}/{hash}', 'verify')->name('verification.verify');
    Route::post('/resend', 'resend')->name('verification.resend');
});

Route::group(['middleware' => [
    'auth',
    /**, 'verified'**/
]], function () {

    // soft delete for products
    Route::post('pos/products/softDelete/{product_id}', [ProductController::class, 'softDelete'])->name('products.softDelete');
    Route::post('pos/services/softDelete/{product_id}', [ServiceController::class, 'softDelete'])->name('services.softDelete');



    // Software delete of org and business
    Route::controller(BusinessController::class)->prefix('pos')->group(function () {
        Route::post('/softDelete/{org_id}', 'softDelete')->name('shops.softDelete');
        Route::post('/softRestore/{org_id}', 'softRestore')->name('shops.softRestore');
        Route::post('/unitRestore/{org_id}', 'unitRestore')->name('shops.unitRestore');
    });

    Route::get('/image/{filename}', [ImageController::class, 'renderImage'])->name('image.render');
    Route::get('/document/{filename}', [DocumentController::class, 'renderDocument'])->name('document.render');


    Route::controller(SearchController::class)->prefix('search')->group(function () {
        Route::get('search/product', 'products')->name('search.product');
        Route::get('search/saleproduct', 'salesProducts')->name('search.saleproduct');
        Route::get('search/services', 'services')->name('search.services');
        Route::get('search/servicesa', 'servicesa')->name('search.servicesa');
        Route::get('search/customers', 'customers')->name('search.customers');
        Route::get('top/product', 'topServices')->name('top.product');
        Route::get('top/services', 'topServices')->name('top.services');
        Route::get('search/product_q', 'productsQ')->name('search.productQ');
        Route::get('search/product_promotion', 'productsPromo')->name('search.product_promotion');
    });
    
    // API
    Route::controller(TransactionController::class)->prefix('products/')->group(function () {
        Route::get('profits_month', 'oneMonth');
        Route::get('profits_week', 'oneWeek');
        Route::get('profits_day', 'oneDay');
    });
    
    // Cashier Order manipulation
    Route::get('/accept_order/{id}', [CashierController::class, 'accept_order']);
    Route::get('/deny_order/{id}', [CashierController::class, 'deny_order']);
    
    // split sales
    // split sales
    Route::controller(RolesController::class)->prefix('split_roles')->group(function () {
        Route::post('/split-sales', 'splitSales')->name('user.roles.splitSales');
        Route::post('/merge-sales', 'mergeSales')->name('user.roles.mergeSales'); // new route for mergeSales
    });

    Route::controller(AssetsController::class)->prefix('assets')->group(function () {
        Route::get('/', 'index')->name('user.assets.index');
        Route::post('/store', 'store')->name('user.assets.store');
    });
    
    Route::controller(LiabilitiesController::class)->prefix('liabilities')->middleware(['middleware' => 'auth'])->group(function () {
        Route::get('/', 'index')->name('liabilities.index');
        Route::post('/store', 'store')->name('liabilities.store');
    });
    
    Route::post('/dashboard/select-day', [DashboardController::class, 'selectDay'])->name('selectDay');
    Route::post('/attendant/update_stats', [AttendantController::class, 'toggleStats'])->name('toggleStatus');
    
    // currency
    Route::patch('/business/{id}/update-currency', 'Admin\BusinessController@updateCurrency')->name('business.update-currency');
    Route::get('/convert', 'ConversionController@convert');
    
    
    // Report setting
    Route::get('/report/preferences', [ReportSettingsController::class, 'showPopupModal'])->name('report.preferences');
    Route::post('/report/preferences/save', [ReportSettingsController::class, 'savePreferences'])->name('report.preferences.save');
    
    Route::get('/generate-sales-pdf', [ReportSettingsController::class, 'salesGenerateReport'])->name('generate.sales.pdf');
    
    // strays
    Route::get('/user/roles', [UserController::class, 'roles'])->name('user.roles');
    Route::post('/toggle-status', [AttendantController::class, 'toggleStatus'])->name('toggleStatus');
    
    Route::post('/invitations/delete-all', [VendorUserController::class, 'delallInv'])->name('invitations.delete-all');
    Route::get('/getProductUnit/{id}', [ProductController::class, 'getProductUnit']);
    Route::get('product/confirmprod', [ProductController::class, 'confirmprod'])->name('product.confirmprod');
    Route::post('product/confirmprod', [ProductController::class, 'handleConfirmprod'])->name('product.handleConfirmprod');
    Route::post('sevice/recordService', [ServiceController::class, 'storerecordServ'])->name('services.recordserv');
    Route::post('/validateServiceReceipt', [ServiceController::class, 'validateServiceReceipt'])->name('validateServiceReceipt');
    Route::post('/validateServiceSale/{slug}', [ServiceController::class, 'validateService'])->name('validateService');
    Route::post('/failedServiceSale/{slug}', [ServiceController::class, 'failedService'])->name('failedService');
    Route::get('pos/sales/{slug}/editserv', [ServiceController::class, 'editserv'])->name('user.shop.sales.editserv');
    Route::get('/sales/proforma-invoice/{slug}', [ServiceController::class, 'proformaInvoice'])->name('user.shop.sales.proforma');
    Route::get('/sales/service-invoice/{slug}', [ServiceController::class, 'servInvoice'])->name('user.shop.sales.servinvoice');
    Route::post('/send-proforma-email/{slug}', [ServiceController::class, 'sendProformaEmail'])->name('send.proforma.email');
    Route::post('/send-invoice-email/{slug}', [ServiceController::class, 'sendInvoiceEmail'])->name('send.finalinv.email');
    Route::put('/serviceupdate/{slug}', [SalesController::class, 'updateserv'])->name('user.shop.sales.updateserv');
    Route::patch('/sales/{slug}/update-invoice-header', [ServiceController::class, 'updateInvoiceHeader'])->name('sales.updateInvoiceHeader');
    
    
    Route::post('categories/parent', [CategoriesController::class, 'storeParent'])->name('categories.storeparent');

    Route::controller(ReportController::class)->group(function () {

        Route::get('report/expenses', 'expenses')->name('user.expense_report');
        Route::get('report/income', 'income')->name('user.income_report');
        Route::get('report/sales', 'sales')->name('user.sales_report');
        Route::get('report/daily_sales', 'daily_sales')->name('user.daily_sales_report');
        Route::get('report/transfers', 'transfers')->name('user.transfers_report');
        Route::get('report/purchase', 'purchase')->name('user.purchase_report');
        Route::get('report/budget', 'budgeting')->name('user.budget_report');
        Route::get('report/general', 'general')->name('user.general_report');
        Route::get('report/valuation', 'valuation')->name('user.valuation_report');
        Route::get('report/category', 'category')->name('user.category_report');
    });
    
    Route::controller(StockController::class)->group(function () {
    
        Route::get('report/stock_range', 'stock_range')->name('user.shop.stock_range');
    });

    Route::post('/update-shifts', [ReportController::class, 'updateShifts'])->name('shifts.update');

    Route::group(['middleware' => 'auth'], function () {
        Route::get('profile', ['as' => 'profile', 'uses' => 'Auth\ProfileController@index']);
        Route::post('profile', ['as' => 'profile', 'uses' => 'Auth\ProfileController@update']);
        Route::post('profilever', ['as' => 'profilever', 'uses' => 'Auth\ProfileController@updatever']);
    });
    
    Route::get('/set_current/{slug}', function ($slug) {
        Log::info('Setting current business: ' . $slug);
        session()->put('current_business', $slug);
        Log::info('Current business in session: ' . session('current_business'));
        
        return redirect(Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard'));
    })->name('set_current');

    Route::post('/budget-sections', [BudgetingController::class, 'budgetSectionStore'])->name('budget-sections.store');

    Route::get('/print-sales-report', [ReportPrintController::class, 'printSalesReportPdf'])->name('print.sales.report');
    Route::get('/print-purchase-report', [ReportPrintController::class, 'printPurchaseReportPdf'])->name('print.purchase.report');
    Route::get('/print-income-report', [ReportPrintController::class, 'printIncomeReportPdf'])->name('print.income.report');
    Route::get('/print-expense-report', [ReportPrintController::class, 'printExpenseReportPdf'])->name('print.expense.report');
    Route::get('/print-transfer-report', [ReportPrintController::class, 'printTransferReportPdf'])->name('print.transfers.report');
    Route::get('/print-valuation-report', [ReportPrintController::class, 'printValuationReportPdf'])->name('print.valuation.report');
    Route::get('/print-general-report', [ReportPrintController::class, 'printGeneralReportPdf'])->name('print.general.report');
    Route::get('/print-range_stock-report', [ReportPrintController::class, 'printRangeStockReportPdf'])->name('print.range_stock.report');
    Route::get('/print-stock-report', [ReportPrintController::class, 'printStockReportPdf'])->name('print.stock.report');
    Route::get('/print-daily_sales-report', [ReportPrintController::class, 'printDailySalesReportPdf'])->name('print.daily_sales.report');
    Route::get('/print-category-report', [ReportPrintController::class, 'printCategoryReportPdf'])->name('print.category.report');
    Route::get('/print-budgeting-report', [ReportPrintController::class, 'printBudgetingReportPdf'])->name('print.budgeting.report');

    Route::get('/print-invoice', [ServiceController::class, 'printInvoiceA4'])->name('print.invoice.a4');
    Route::get('/print-proforma-invoice', [ServiceController::class, 'printProformaA4'])->name('print.proforma.a4');


    Route::get('/budget-sections', [BudgetingController::class, 'budgetSectionIndex'])->name('user.shop.budgeting.budgetsection');
    Route::put('/budget-sections/{id}', [BudgetingController::class, 'budgetSectionUpdate'])->name('budget-sections.update');
    Route::delete('/budget-sections/{id}', [BudgetingController::class, 'budgetSectionDestroy'])->name('budget-sections.destroy');
    // web.php
    Route::get('/budgeting/previous-budget', [BudgetingController::class, 'fetchPreviousBudget'])->name('budgeting.previousBudget');


    // End of Middleware

});

// Errors
Route::get('/denied', [UserController::class, 'custom403ErrorPage'])->name('custom_403_error');
    




Route::get('/language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'es', 'fr'])) {
        abort(400);
    }
    app()->setLocale($locale);
    session()->put('locale', $locale);

    return redirect()->back();
});

Route::get('', ['as' => 'home', 'uses' => 'WelcomeController@index']);







