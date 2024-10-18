<div class="left-side-menu justify-content-center" id="sidebar-layout-2" style="position: fixed; height: 100vh; overflow: hidden;">
    <div class="slimScrollDiv-menu" style="height: 100%; overflow: auto; overflow-y:auto">
        <div id="sidebar-menu">
            <ul class="metismenu mt-3" id="side-menu">
                <li class="mm-active" id="sidebar-menu">
                    <a href="javascript: void(0);" class="buttz-menu-mobile">
                        <i class="fa fa-home"></i>
                        <span>@lang('general.Main')</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="nav-second-level" aria-expanded="true">
                        <li>
                            <a
                                href="{{ \Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}">
                                <i class="fe-airplay"></i>
                                <span> Dashboards </span>
                            </a>
                        </li>
                        @if (get_b() != null && \App\Business::find(get_b()) != null)
                            @if (\App\Business::find(get_b())->isShop())

                                <li>
                                    <a href="{{ route('user.shop.products.index') }}">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span>@lang('general.Products')</span>
                                    </a>
                                </li>

                              
                                
                                @if (Auth::user()->hasPermissions(get_b(), 'see_sales'))
                                   <li>
                                        <a href="{{ route('user.shop.sales.index') }}">
                                            <i class="fas fa-cart-plus"></i>
                                            <span>@lang('general.Sales')</span>
                                        </a>
                                    </li>
                                @else
                                        @if (Auth::user()->hasPermissions(get_b(), 'see_cashier'))
                                            <li>
                                                <a href="{{ route('user.shop.cashier.index') }}">
                                                    <i class="fas fa-money-bill"></i>
                                                    <span>@lang('general.Cashier')</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if (Auth::user()->hasPermissions(get_b(), 'see_attendant'))
                                            <li>
                                                <a href="{{ route('user.shop.attendant.index') }}">
                                                    <i class="fas fa-bell"></i>
                                                    <span>@lang('general.Attendant')</span>
                                                </a>
                                            </li>
                                        @endif
                                @endif
                                <li>
                                    <a href="{{ route('user.shop.purchase.index') }}">
                                        <i class="far fa-credit-card "></i>
                                        <span>@lang('general.Purchases')</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('user.shop.transfers.index') }}">
                                        <i class=" mdi mdi-share "></i>
                                        <span>@lang('general.Transfers')</span>
                                    </a>
                                </li>
                                @if (Auth::user()->hasPermissions(get_b(), 'see_purchaseorder'))
                                    <li>
                                        <a href="{{ route('user.shop.purchase_order.index') }}">
                                            <i class=" fa fa-list "></i>
                                            <span>@lang('general.Purchase Order')</span>
                                        </a>
                                    </li>
                                @endif

                                <li>
                                    <a href="{{ route('user.shop.promotions.index') }}">
                                        <i class=" fa fa-gift "></i>
                                        <span>@lang('general.Promotions')</span>
                                    </a>
                                </li>
                                @if (\Auth::user()->hasPermissions(get_b(), 'see_defects'))
                                    <li>
                                        <a href="{{ route('user.shop.defects.index') }}">
                                            <i class=" fa fa-trash "></i>
                                            <span>@lang('general.Defects')</span>
                                        </a>
                                    </li>
                                @endif
                            @endif
                      
                            @if (\App\Business::find(get_b())->isServiceShop())


                                <li>
                                    <a href="{{ route('user.shop.services.index') }}">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span>@lang('general.Services')</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ url('pos/services/service_sales') }}">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span>@lang('general.Service Orders')</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ url('pos/services/service_sales') }}">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span>@lang('general.Pending Orders')</span>
                                    </a>
                                </li>
                                
                                @if (Auth::user()->hasPermissions(get_b(), 'see_sales'))
                                   <li>
                                        <a href="{{ route('user.shop.sales.index') }}">
                                            <i class="fas fa-cart-plus"></i>
                                            <span>@lang('general.Sales')</span>
                                        </a>
                                    </li>
                                @else
                                        @if (Auth::user()->hasPermissions(get_b(), 'see_cashier'))
                                            <li>
                                                <a href="{{ route('user.shop.cashier.index') }}">
                                                    <i class="fas fa-money-bill"></i>
                                                    <span>@lang('general.Cashier')</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if (Auth::user()->hasPermissions(get_b(), 'see_attendant'))
                                            <li>
                                                <a href="{{ route('user.shop.attendant.index') }}">
                                                    <i class="fas fa-bell"></i>
                                                    <span>@lang('general.Attendant')</span>
                                                </a>
                                            </li>
                                        @endif
                                @endif
                                <li>
                                    <a href="{{ route('user.shop.purchase.index') }}">
                                        <i class="far fa-credit-card "></i>
                                        <span>@lang('general.Purchases')</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('user.shop.transfers.index') }}">
                                        <i class=" mdi mdi-share "></i>
                                        <span>@lang('general.Transfers')</span>
                                    </a>
                                </li>
                                @if (Auth::user()->hasPermissions(get_b(), 'see_purchaseorder'))
                                    <li>
                                        <a href="{{ route('user.shop.purchase_order.index') }}">
                                            <i class=" fa fa-list "></i>
                                            <span>@lang('general.Purchase Order')</span>
                                        </a>
                                    </li>
                                @endif

                                <li>
                                    <a href="{{ route('user.shop.promotions.index') }}">
                                        <i class=" fa fa-gift "></i>
                                        <span>@lang('general.Promotions')</span>
                                    </a>
                                </li>
                                @if (\Auth::user()->hasPermissions(get_b(), 'see_defects'))
                                    <li>
                                        <a href="{{ route('user.shop.defects.index') }}">
                                            <i class=" fa fa-trash "></i>
                                            <span>@lang('general.Defects')</span>
                                        </a>
                                    </li>
                                @endif
                            @endif
                        @endif

                    </ul>
                </li>

                <li class="mm-active" id="sidebar-menu">
                    @if (get_b() != null && \App\Business::find(get_b()) != null)

                        @if (\Auth::user()->hasPermissions(get_b(), 'see_expenses', 'see_income'))
                            <a href="javascript: void(0);" class="buttz-menu-mobile">
                                <i class="fas fa-money-bill"></i>
                                <span>@lang('general.Income & Expenses')</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul class="nav-second-level" aria-expanded="false">
                                @if (\Auth::user()->hasPermissions(get_b(), 'see_income'))
                                    <li>
                                        <a href="{{ route('user.income.index') }}">
                                            <i class="fe-briefcase"></i>
                                            <span>@lang('general.Income')</span>
                                        </a>
                                    </li>
                                @endif

                                @if (\Auth::user()->hasPermissions(get_b(), 'see_expenses'))
                                    <li>
                                        <a href="{{ route('user.expenses.index') }}">
                                            <i class="fe-corner-up-right"></i>
                                            <span>@lang('general.Expenses')</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>

                        @endif
                    @endif

                </li>

                <li class="mm-active" id="sidebar-menu" >
               
                    @if (get_b() != null && \Auth::user()->hasPermissions(get_b(), 'see_categories') && \App\Business::find(get_b()) != null)
                        <a href="javascript: void(0);" class="buttz-menu-mobile">
                            <i class="fas fa-shapes"></i>
                            <span>@lang('general.Categories')</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="nav-second-level" aria-expanded="false" >
                            @if (\App\Business::find(get_b())->isShop())
                                <li>
                                    <a href="{{ route('user.shop.categories.index') }}">
                                        <i class="fas fa-shopping-cart "></i>
                                        <span>@lang('general.Product Categories')</span>
                                    </a>
                            @endif

                            @if (\App\Business::find(get_b())->isServiceShop())
                                <li>
                                    <a href="{{ route('user.shop.categories.index') }}?type=service">
                                        <i class="fas fa-shopping-cart "></i>
                                        <span>@lang('general.Service Categories')</span>
                                    </a>
                            @endif

                            <li>
                                <a href="{{ route('user.shop.categories.index') }}?type=income">
                                    <i class="fe-airplay"></i>
                                    <span> @lang('general.Income Categories')</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.shop.categories.index') }}?type=expense">
                                    <i class="fe-airplay"></i>
                                    <span> @lang('general.Expense Categories') </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.shop.categories.index') }}?type=location">
                                    <i class="fe-airplay"></i>
                                    <span> @lang('general.Location Categories') </span>
                                </a>
                            </li>
                        </ul>
                    @endif
                    
                </li>

                <li class="mm-active" id="sidebar-menu">
                    @php
                        $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                    @endphp
                    @if (get_b() != null && \Auth::user()->hasPermissions(get_b(), 'see_reports') && \App\Business::find(get_b()) != null)
                        @if ($allowb && $allowb->see_reports=== 'YES')
                        <a href="javascript: void(0);" class="buttz-menu-mobile">
                            <i class="fas fa-book"></i>
                            <span>@lang('general.Reports')</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="nav-second-level" aria-expanded="false">
                            @if (\App\Business::find(get_b())->isShop())
                                <li>
                                    <a href="{{ route('user.shop.stock') }}">
                                        <i class="fas fa-receipt "></i>
                                        <span>@lang('general.Daily Profit Report')</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('user.shop.stock_range') }}">
                                        <i class="fas fa-receipt "></i>
                                        <span>@lang('general.Date Range Report')</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('user.valuation_report') }}">
                                        <i class="fas fa-receipt "></i>
                                        <span>@lang('general.Valuation Report')</span>
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('user.income_report') }}">
                                    <i class="fe-briefcase"></i>
                                    <span> @lang('general.Income Report')</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.expense_report') }}">
                                    <i class="fe-corner-up-right"></i>
                                    <span> @lang('general.Expense Report') </span>
                                </a>
                            </li>
                            @if (\App\Business::find(get_b())->isShop())
                                <li>
                                    <a href="{{ route('user.sales_report') }}">
                                        <i class="fe-shopping-cart"></i>
                                        <span> @lang('general.Sales Report')</span>
                                    </a>
                                </li>
                            @endif
                            @if (\App\Business::find(get_b())->isShop())
                                <li>
                                    <a href="{{ route('user.daily_sales_report') }}">
                                        <i class="fe-shopping-cart"></i>
                                        <span> @lang('general.Daily Sales Report')</span>
                                    </a>
                                </li>
                            @endif
                            @if (\App\Business::find(get_b())->isShop())
                                <li>
                                    <a href="{{ route('user.transfers_report') }}">
                                        <i class=" mdi mdi-share "></i>
                                        <span> @lang('general.Transfers Report')</span>
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('user.category_report') }}">
                                    <i class="fe-shopping-cart"></i>
                                    <span> @lang('general.Category Report')</span>
                                </a>
                            </li>
                            @if (\App\Business::find(get_b())->isShop())
                                <li>
                                    <a href="{{ route('user.purchase_report') }}">
                                        <i class="fe-shopping-bag"></i>
                                        <span> @lang('general.Purchase Report')</span>
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('user.general_report') }}">
                                    <i class="mdi mdi-monitor-dashboard"></i>
                                    <span> @lang('general.General Report') </span>
                                </a>
                            </li>
                        </ul>
                    @endif
                    @endif

                </li>

                <li class="mm-active" id="sidebar-menu">
                    @php
                        $business = \App\Business::find(get_b());
                        $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                    @endphp

                    @if (get_b() != null && \App\Business::find(get_b()) != null)
                        @if (\App\Business::find(get_b())->isShop() && $allowb && $allowb->accounting === 'YES')

                            <a href="javascript: void(0);" class="buttz-menu-mobile">
                                <i class="fe-briefcase"></i>
                                <span>@lang('general.Inventory')</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul class="nav-second-level" aria-expanded="false">
                                @if (\App\Business::find(get_b())->isShop())
                                    <li>
                                        <a href="{{ route('user.shop_assets.index') }}">
                                            <i class="fas fa-receipt "></i>
                                            <span>@lang('general.Assets')</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('liabilities.index') }}">
                                            <i class="fas fa-receipt "></i>
                                            <span>@lang('general.Liabilities')</span>
                                        </a>
                                    </li>
                                @endif


                            </ul>
                        @endif
                    @endif

                </li>


                <li class="mm-active" id="sidebar-menu">
                    @php
                        $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                    @endphp

                    @if (get_b() != null && \App\Business::find(get_b()) != null)
                        @if (\App\Business::find(get_b())->isShop() && $allowb && $allowb->accounting === 'YES')
                            <a href="javascript: void(0);" class="buttz-menu-mobile">
                                <i class="fe-briefcase"></i>
                                <span>@lang('general.Accounting')</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul class="nav-second-level" aria-expanded="false">
                                @if (\App\Business::find(get_b())->isShop())
                                    <li>
                                        <a href="{{ route('user.shop.balance_sheet_report') }}">
                                            <i class="fas fa-receipt "></i>
                                            <span>@lang('general.Balance Sheet Report')</span>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('user.shop.p_l_statement') }}">
                                            <i class="fas fa-receipt "></i>
                                            <span>@lang('general.Profit|Loss Statement')</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>

                        @endif
                    @endif

                </li>

                <li class="mm-active" id="sidebar-menu">
                    @php
                        $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                    @endphp

                    @if (get_b() != null && \App\Business::find(get_b()) != null)
                        @if ($allowb && $allowb->allow_companies_debts === 'YES')
                            <a  href="javascript: void(0);" class="buttz-menu-mobile">
                                <i class="fas fa-store"></i>
                                <span>@lang('general.Debts & Companies')</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul class="nav-second-level" aria-expanded="false">

                                <li>
                                    <a href="{{ route('user.shop.debts.index') }}">
                                        <i class="fe-airplay"></i>
                                        <span> @lang('general.Debts') </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.shop.companies.index') }}">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span> @lang('general.Companies') </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.shop.customers.index') }}">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span> @lang('general.Customers') </span>
                                    </a>
                                </li>
                            </ul>
                        @endif
                    @endif
                </li>

                <li class="mm-active" id="sidebar-menu">
                    @if (\Auth::user()->hasRole(get_b(), 'admin'))
                        @if (get_b() != null && \App\Business::find(get_b()) != null)
                            <a href="javascript: void(0);" class="buttz-menu-mobile">
                                <i class="fas fa-lock"></i>
                                <span>@lang('general.Users, Roles & Permission')</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="{{ route('user.users.index') }}">
                                        <i class="fe-users"></i>
                                        <span>@lang('general.Users')</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.roles.index') }}">
                                        <i class="fe-airplay"></i>
                                        <span>@lang('general.Roles')</span>
                                    </a>
                                </li>
                                @php
                                    $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                                @endphp

                                @if ($allowb && $allowb->rate_change === 'YES')
                                    <li>
                                        <a href="{{ route('user.permissions.rates') }}">
                                            <i class="fe-airplay"></i>
                                            <span>@lang('general.Rates')</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        @endif
                    @endif
                </li>
            </ul>
        </div>
        <div class="clearfix"></div>
    </div>


</div>

<style>
    .left-side-menu {
        width: 250px;
        /* Adjust this to your sidebar width */
    }

    .slimScrollDiv-menu {
        height: 100%;
        /* Ensures the sidebar takes the full height of the viewport */
        overflow: auto;
        /* Enables scrolling */
    }

    #sidebar-menu {
        padding-bottom: 5px;
        /* Optional: To provide some padding at the bottom */
    }

    #items {
        scroll-padding: 5px;
    }

</style>
