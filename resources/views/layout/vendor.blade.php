<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Financial Master | {{ $title ?? '' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="shortcut icon" href="{{ url('/image/favicon.png') }}">
    <link href="{{ url('/assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ url('/assets') }}/libs/toastr/toastr.min.css">
    <link href="{{ url('/assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css"
        href="{{ url('/assets') }}/libs/bootstrap-datepicker/bootstrap-datepicker.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ url('/assets') }}/libs/bootstrap-daterangepicker/daterangepicker.css" />
    <link href="{{ url('/assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/css/xeus.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ url('/css') }}/h-style.css" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" />
    <link href="../../introjs.css" rel="stylesheet">
    <link href="../../themes/introjs-nazanin.css" rel="stylesheet">
    @yield('style')

</head>
<?php
$user = \Auth::user();
if (get_b() == null && $user->business()->count() > 0) {
    Session::put(
        'current_business',
        \Auth::user()
            ->business()
            ->first()->slug,
    );
    Session::put('notifications', $user->unreadNotifications);
}
?>

<body>
    <?php
    $unread = $user->unreadNotifications;
    ?>
    <div id="wrapper">
        <div class="navbar-custom">
            <ul class="list-unstyled topnav-menu float-right mb-3">

                <li class="dropdown dropdown-toggle d-lg-block">
                    <a class="nav-link dropdown-toggle waves-light" data-toggle="dropdown" href="#" role="button"
                        aria-haspopup="false" aria-expanded="false">
                        {{ \App\Business::find(get_b()) == null ? 'Create Organisation' : \App\Business::find(get_b())->name }}
                        <i class="mdi mdi-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-mega bg-light">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row justify-content-between">
                                    <div class="col-md-4 mr-3 mt-3 mb-3 ml-2">
                                        <h5 class="text-dark mt-0">Organisation</h5>
                                        <ul class="list-unstyled megamenu-list">
                                            @foreach (\Auth::user()->businessT(1) as $shop)
                                                <li>
                                                    <a
                                                        href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                                </li>
                                            @endforeach
                                            <li>
                                                <a class="text-primary"
                                                    href="{{ route('user.org.create') }}?type=organisation">Create
                                                    Organisation</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="col-md-4 mr-4 mt-3 mb-3 ml-2">
                                        <h5 class="text-dark mt-0">POS</h5>
                                        <ul class="list-unstyled megamenu-list w-50">
                                            @foreach (\Auth::user()->businessT(2) as $shop)
                                                <li>
                                                    <a
                                                        href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                                </li>
                                            @endforeach
                                            <li class="text-primary">
                                                <a class="text-primary"
                                                    href="{{ route('user.org.create') }}?type=pos">Create POS</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </li>
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle  waves-effect waves-light" data-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="fe-bell noti-icon"></i>
                        <span
                            class="badge badge-danger rounded-circle noti-icon-badge">{{ \Auth::user()->invitations->count() + count($unread) }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-lg">
                        <div class="dropdown-item noti-title">
                            <h5 class="m-0">
                                <span class="float-right">
                                    <a href="/notifications/mark_all" class="text-dark">
                                        <small>Clear All</small>
                                    </a>
                                </span>

                                Notification
                            </h5>
                        </div>

                        <div class="slimscroll noti-scroll">
                            @foreach (\Auth::user()->invitations()->orderBy('created_at', 'DESC')->paginate(6) as $inv)
                                <a href="{{ route('user.inv.show', $inv->slug) }}"
                                    class="dropdown-item notify-item active">
                                    <div class="notify-icon">
                                        <img src="{{ route('image.render', $inv->sender->photo) }}"
                                            class="img-fluid rounded-circle" alt="" />
                                    </div>
                                    <p class="notify-details">{{ ucwords($inv->sender->first_name) }}
                                        {{ ucwords($inv->sender->last_name) }}</p>
                                    <p class="text-muted mb-0 user-msg">
                                        <small>{{ $inv->message }}</small>
                                    </p>
                                </a>
                            @endforeach
                            @foreach ($unread as $new_notification)
                                <?php
                                $notification = (object) $new_notification->data;
                                ?>
                                <a data-toggle="tooltip" data-placement="left"
                                    title="{{ $notification->message_content }}"
                                    onclick="markAsRead('{{ $new_notification->id }}')"
                                    href="{{ $notification->link }}" class="dropdown-item notify-item active">
                                    @if ($notification->notification_type == 'expired')
                                        <div class="notify-icon">
                                            <i class="fe-clock text-red"></i>
                                        </div>
                                    @else
                                        <div class="notify-icon">
                                            <i class="mdi mdi-cart-outline text-red"></i>
                                        </div>
                                    @endif

                                    <p class="notify-details">{{ $notification->message_content }}</p>
                                </a>
                            @endforeach

                        </div>

                        <!-- All-->
                        <a href="javascript:void(0);"
                            class="dropdown-item text-center text-primary notify-item notify-all">
                            View all
                            <i class="fi-arrow-right"></i>
                        </a>

                    </div>
                </li>

                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown"
                        href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{ route('image.render', $user->photo) }}" alt="" class="rounded-circle">
                        <span class="pro-user-name ml-1">
                            {{ ucwords(explode(' ', \Auth::user()->first_name)[0]) }}<i
                                class="mdi mdi-chevron-down"></i>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right ">
                        <!-- item-->
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome !</h6>
                        </div>

                        <!-- item-->
                        <a href="{{ route('profile') }}" class="dropdown-item notify-item">
                            <i class="fe-user"></i>
                            <span>My Account</span>
                        </a>
                        @if (\App\Business::find(get_b()) != null)
                            <a href="{{ route('user.org.show', \App\Business::find(get_b())->slug) }}"
                                class="dropdown-item notify-item">
                                <i class="fe-settings"></i>
                                <span>
                                    {{ \App\Business::find(get_b()) == null ? '' : \App\Business::find(get_b())->name }}
                                    Profile</span>
                            </a>
                        @endif
                        @if (
                            \App\Business::find(get_b()) &&
                                \App\Business::find(get_b())->isShop() &&
                                \Auth::user()->hasPermissions(get_b(), 'see_purchaseorder'))
                            <form action="{{ route('user.shop.purchase_order.store') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <button type="submit" class="dropdown-item notify-item">
                                    <i class="mdi mdi-format-list-bulleted"></i>
                                    <span>Generate Purchase Order</span>
                                </button>
                            </form>
                        @endif
                        <div class="dropdown-divider"></div>

                        <!-- item-->
                        <a href="{{ route('user.logout') }}" class="dropdown-item notify-item">
                            <i class="fe-log-out"></i>
                            <span>Logout</span>
                        </a>

                    </div>
                </li>

            </ul>
            <div class="logo-box">
                <a href="{{ \Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                    class="logo text-center">
                    <span class="logo-lg">
                        <img src="{{ url('/') }}/image/logo-light.png" alt="" height="18">
                        <!-- <span class="logo-lg-text-light">UBold</span> -->
                    </span>
                    <span class="logo-sm">
                        <img src="{{ url('/') }}/image/logo-light.png" alt="" height="24">
                    </span>
                </a>
            </div>
            <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
                @if (!Route::is('user.org.create'))
                    <li>
                        <button class="button-menu-mobile waves-light">
                            <i class="fe-menu"></i>
                        </button>
                    </li>
                @endif
                <li class="dropdown d-none d-lg-block">
                    <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown"
                        href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        Create New
                        <i class="mdi mdi-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('user.org.create') }}?type=pos" class="dropdown-item">
                            <i class="fe-briefcase mr-1"></i>
                            <span>New POS</span>
                        </a>

                        <a href="{{ route('user.org.create') }}?type=organisation" class="dropdown-item">
                            <i class="fe-user mr-1"></i>
                            <span>Organization</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="javascript:void(0);" class="dropdown-item">
                            <i class="fe-headphones mr-1"></i>
                            <span>Help & Support</span>
                        </a>

                    </div>
                </li>
                <li class="dropdown  float-left notification-list">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown"
                        href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="mdi mdi-translate"></i>
                    </a>
                    <div class="dropdown-menu">
                        <!-- item-->
                        @php
                            $locale = \Illuminate\Support\Facades\App::getLocale();
                        @endphp
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Select Your Language</h6>
                        </div>
                        <a href="/language/en" class="dropdown-item notify-item">
                            @if ($locale == 'en')
                                <h5>EN</h5>
                            @else
                                <span>EN</span>
                            @endif
                        </a>
                        <a href="/language/fr" class="dropdown-item notify-item">
                            @if ($locale == 'fr')
                                <h5>FR</h5>
                            @else
                                <span>FR</span>
                            @endif
                        </a>
                    </div>
                </li>
                <li class="dropdown float-left notification-list">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" role="button"
                        data-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
                        <i class="mdi mdi-currency-chf"></i>
                    </a>
                    <div class="dropdown-menu m-2">
                    @if(get_b())
                        @php
                            $business = \App\Business::find(get_b());
                        @endphp
                        <form id="updateCurrencyForm" action="{{ route('business.update-currency', $business->id) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <select name="business_currency" class="custom-select bg-dark color-gray" style="color: gray;" onchange="updateCurrency()">
                                <option value="XAF" {{ $business->business_currency === 'XAF' ? 'selected' : '' }}>XAF</option>
                                <option value="NGN" {{ $business->business_currency === 'NGN' ? 'selected' : '' }}>NGN</option>
                                <option value="USD" {{ $business->business_currency === 'USD' ? 'selected' : '' }}>USD</option>
                                <option value="EUR" {{ $business->business_currency === 'EUR' ? 'selected' : '' }}>EUR</option>
                                <!-- Add more currency options as needed -->
                            </select>
                        </form>
                    @endif

                    </div>
                </li>
            </ul>
        </div>
        @if (!Route::is('user.org.create'))
            <div class="left-side-menu justify-content-center">
                <div class="slimscroll-menu">
                    <div id="sidebar-menu">
                        <ul class="metismenu mt-3" id="side-menu">
                            <li class="mm-active" id="sidebar-menu">
                                <a href="#" aria-expanded="true">
                                    <i class="fa fa-home"></i>
                                    <span>@lang('general.Main')</span>
                                </a>
                                <ul>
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
                                            @if (Auth::user()->hasPermissions(get_b(), 'see_split'))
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
                                            @else
                                                <li>
                                                    <a href="{{ route('user.shop.sales.index') }}">
                                                        <i class="fas fa-cart-plus"></i>
                                                        <span>@lang('general.Sales')</span>
                                                    </a>
                                                </li>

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
                                        <a href="#" aria-expanded="false">
                                            <i class="fas fa-money-bill"></i>
                                            <span>@lang('general.Income & Expenses')</span>
                                        </a>
                                        <ul>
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
                            <li class="mm-active" id="sidebar-menu">
                                @if (get_b() != null && \Auth::user()->hasPermissions(get_b(), 'see_categories') && \App\Business::find(get_b()) != null)
                                    <a href="#" aria-expanded="false">
                                        <i class="fas fa-shapes"></i>
                                        <span>@lang('general.Categories')</span>
                                    </a>
                                    <ul>
                                        @if (\App\Business::find(get_b())->isShop())
                                            <li>
                                                <a href="{{ route('user.shop.categories.index') }}">
                                                    <i class="fas fa-shopping-cart "></i>
                                                    <span>@lang('general.Product Categories')</span>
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
                                    </ul>
                                @endif

                            </li>
                            <li class="mm-active" id="sidebar-menu">
                                @if (get_b() != null && \Auth::user()->hasPermissions(get_b(), 'see_reports') && \App\Business::find(get_b()) != null)
                                    <a href="#" aria-expanded="false">
                                        <i class="fas fa-book"></i>
                                        <span>@lang('general.Reports')</span>
                                    </a>
                                    <ul>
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

                            </li>

                            <li class="mm-active" id="sidebar-menu">
                                @php
                                    $allowb = \App\BusinessAllow::where('business_id', $business->id)->first();
                                @endphp

                                @if (get_b() != null && \App\Business::find(get_b()) != null)
                                    @if (\App\Business::find(get_b())->isShop() && $allowb && $allowb->accounting === 'YES')

                                    <a href="#" aria-expanded="false">
                                        <i class="fe-briefcase"></i>
                                        <span>@lang('general.Inventory')</span>
                                    </a>
                                    <ul>
                                        @if (\App\Business::find(get_b())->isShop())
                                            <li>
                                                <a href="{{ route('user.shop.inventory.assets.index') }}">
                                                    <i class="fas fa-receipt "></i>
                                                    <span>@lang('general.Assets')</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.shop.inventory.liabilities.index') }}">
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
                                    $allowb = \App\BusinessAllow::where('business_id', $business->id)->first();
                                @endphp

                                @if (get_b() != null && \App\Business::find(get_b()) != null)
                                    @if (\App\Business::find(get_b())->isShop() && $allowb && $allowb->accounting === 'YES')
                                    <a href="#" aria-expanded="false">
                                        <i class="fe-briefcase"></i>
                                        <span>@lang('general.Accounting')</span>
                                    </a>
                                    <ul>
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
                                    $allowb = \App\BusinessAllow::where('business_id', $business->id)->first();
                                @endphp

                                @if (get_b() != null && \App\Business::find(get_b()) != null)
                                    @if (\App\Business::find(get_b())->isShop() && $allowb && $allowb->allow_companies_debts === 'YES')
                                        <a href="#" aria-expanded="true">
                                            <i class="fas fa-store"></i>
                                            <span>@lang('general.Debts & Companies')</span>
                                        </a>
                                        <ul>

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
                                        <a href="#" aria-expanded="false" aria>
                                            <i class="fas fa-lock"></i>
                                            <span>@lang('general.Users, Roles & Permission')</span>
                                        </a>
                                        <ul>
                                            <li>
                                                <a href="{{ route('user.users.index') }}">
                                                    <i class="fe-users"></i>
                                                    <span>@lang('general.Users')</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.roles') }}">
                                                    <i class="fe-airplay"></i>
                                                    <span>@lang('general.Roles')</span>
                                                </a>
                                            </li>
                                            @php
                                                $allowb = \App\BusinessAllow::where('business_id', $business->id)->first();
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
        @endif
        <div class="content-page {{ Route::is('user.org.create') ? 'mx-5' : '' }}">
            <div class="content">
                <div class="container-fluid">
                    @yield('section')
                </div>
            </div>
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            &copy;
                            <script>
                                var CurrentYear = new Date().getFullYear();
                                document.write(CurrentYear)
                            </script> Sozo Empire Ltd. All Rights Reserved.
                        </div>

                    </div>
                </div>
            </footer>
        </div>
    </div>

    @yield('modal')
    <!-- END wrapper -->

    <div class="rightbar-overlay"></div>
    <script src="{{ url('/assets') }}/js/vendor.min.js"></script>
    @yield('script')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            var dateInputs = document.querySelectorAll('input[type="date"]');

            for (var i = 0; i < dateInputs.length; i++) {
                var input = dateInputs[i];
                var currentDate = new Date().toISOString().split('T')[0];
                input.max = currentDate;
            }
        });
    </script>
    <script type="text/javascript" src="{{ url('/assets') }}/libs/bootstrap-datepicker/bootstrap-datepicker.min.js">
    </script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script type="text/javascript" src="{{ url('/assets') }}/libs/bootstrap-daterangepicker/date.js"></script>
    <script type="text/javascript" src="{{ url('/assets') }}/libs/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    <script src="{{ url('/assets') }}/js/app.min.js"></script>
    <script src="{{ url('/assets') }}/libs/toastr/toastr.min.js"></script>
    <script>
        @if (Session::has('success'))
            toastr.success('{{ Session::get('success') }}');
        @endif
        @if (Session::has('error'))
            toastr.error('{{ Session::get('error') }}');
        @endif

        @if (count($errors) > 0)
            @foreach ($errors->all() as $e)
                toastr.error('{{ $e }}');
            @endforeach
        @endif
        @yield('extrascript')


        function markAsRead(id) {
            $.ajax({
                type: "GET",
                url: "/notifications/show",
                dataType: 'JSON',
                data: {
                    'id': id
                },
                success: function(response) {

                },
                error: function(e) {
                    console.log(e);
                }
            });
        }

        function changeLang(id) {
            $.ajax({
                type: "GET",
                url: "/translation/" + id,
                success: function(response) {
                    location.reload()
                },
                error: function(e) {
                    console.log(e);
                }
            });
        }

        function markAll() {
            $.ajax({
                type: "GET",
                url: "/notifications/mark_all",
                dataType: 'JSON',
                success: function(response) {
                    location.reload(true)
                },
                error: function(e) {
                    console.log(e);
                }
            });
        }

        function updateCurrency() {
            // Use JavaScript to submit the form when the dropdown changes
            document.getElementById('updateCurrencyForm').submit();
        }

        document.addEventListener('DOMContentLoaded', function() {
            var button = document.querySelector('.button-menu-mobile');
            var menuItems = document.querySelectorAll('#side-bar-menu li');

            button.addEventListener('click', function() {
                for (var i = 0; i < menuItems.length; i++) {
                    var spanElement = menuItems[i].querySelector('span');
                    var iconElement = menuItems[i].querySelector('i');

                    if (spanElement.style.display === 'none') {
                        spanElement.style.display = '';
                        iconElement.style.display = '';
                    } else {
                        spanElement.style.display = 'none';
                        iconElement.style.display = 'inline';
                    }
                }
            });
        });
    </script>
    <!-- Start of HubSpot Embed Code -->
    <script type="text/javascript" id="hs-script-loader" async defer src="//js-eu1.hs-scripts.com/143874535.js"></script>
    <!-- End of HubSpot Embed Code -->

    {{-- <script src="{{ asset('/sw.js') }}"></script>
    <script>
        if (!navigator.serviceWorker.controller) {
            navigator.serviceWorker.register("/sw.js").then(function(reg) {
                console.log("Service worker has been registered for scope:" + reg.scope);
            });
        }
    </script> --}}

</body>

</html>
