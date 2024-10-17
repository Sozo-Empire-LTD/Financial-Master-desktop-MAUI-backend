<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Financial Master</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="shortcut icon" href="{{ url('/image/favicon.png') }}">
    <link href="{{ url('/assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ url('/assets') }}/libs/toastr/toastr.min.css">
    <link href="{{ url('/assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
    @yield('style')
</head>
<?php
if (
    get_b() == null &&
    \Auth::user()
        ->business()
        ->count() > 0
) {
    Session::put(
        'current_business',
        \Auth::user()
            ->business()
            ->first()->slug,
    );
}
?>

<body style="background-color: #303f9f;">
    <div id="wrapper">
        <div class="navbar-custom">
            <ul class="list-unstyled topnav-menu float-right mb-0">

                <li class="dropdown dropdown-toggle d-none d-lg-block">
                    <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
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
                                            @forelse(\Auth::user()->businessT(1) as $shop)
                                                <li>
                                                    <a
                                                        href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                                </li>
                                            @empty
                                                <li>
                                                    <a href="{{ route('user.org.create') }}?type=organisation">Create
                                                        Organisation</a>
                                                </li>
                                            @endforelse
                                        </ul>
                                    </div>

                                    <div class="col-md-4 mr-4 mt-3 mb-3 ml-2">
                                        <h5 class="text-dark mt-0">POS</h5>
                                        <ul class="list-unstyled megamenu-list w-50">
                                            @forelse(\Auth::user()->businessT(2) as $shop)
                                                <li>
                                                    <a
                                                        href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                                </li>
                                            @empty
                                                <li>
                                                    <a href="{{ route('user.org.create') }}?type=pos">Create POS</a>
                                                </li>
                                            @endforelse
                                        </ul>
                                    </div>

                                    <div class="col-md-4 mr-4 mt-3 mb-3 ml-2"  style="display: none;">
                                        <h5 class="text-dark mt-0">Service Business</h5>
                                        <ul class="list-unstyled megamenu-list w-50">
                                            @forelse(\Auth::user()->businessT(3) as $shop)
                                                <li>
                                                    <a
                                                        href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                                </li>
                                            @empty
                                                <li>
                                                    <a href="{{ route('user.org.create') }}?type=service">Create Service Business</a>
                                                </li>
                                            @endforelse
                                        </ul>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </li>
                @if (\Auth::user()->invitations->count() > 0)
                    <li class="dropdown notification-list">
                        <a class="nav-link dropdown-toggle  waves-effect waves-light" data-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="fe-bell noti-icon"></i>
                            <span
                                class="badge badge-danger rounded-circle noti-icon-badge">{{ \Auth::user()->invitations->count() }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-lg">
                            <div class="dropdown-item noti-title">
                                <h5 class="m-0">
                                    <span class="float-right">
                                        <a href="" class="text-dark">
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
                                            <img src="{{ url('/assets') }}/images/users/user-1.jpg"
                                                class="img-fluid rounded-circle" alt="" />
                                        </div>
                                        <p class="notify-details">{{ $inv->sender->first_name }}
                                            {{ $inv->sender->last_name }}</p>
                                        <p class="text-muted mb-0 user-msg">
                                            <small>{{ $inv->message }}</small>
                                        </p>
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
                @endif
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown"
                        href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{ route('image.render', \Auth::user()->photo) }}" alt="user-image"
                            class="rounded-circle">
                        <span class="pro-user-name ml-1">
                            {{ explode(' ', \Auth::user()->first_name)[0] }}<i class="mdi mdi-chevron-down"></i>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                        <!-- item-->
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome !</h6>
                        </div>

                        <!-- item-->
                        <a href="{{ route('profile') }}" class="dropdown-item notify-item">
                            <i class="fe-user"></i>
                            <span>My Account</span>
                        </a>

                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-settings"></i>
                            <span>Settings</span>
                        </a>

                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-lock"></i>
                            <span>Lock Screen</span>
                        </a>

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
                <a href="{{ route('user.dashboard') }}" class="logo text-center">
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
                        <button class="button-menu-mobile waves-effect waves-light">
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
                        <div class="logo-box">
                            <a href="{{ route('user.dashboard') }}" class="logo text-center">
                                <span class="logo-lg">
                                    <img src="{{ url('/') }}/image/logo-light.png" alt=""
                                        height="18">
                                    <!-- <span class="logo-lg-text-light">UBold</span> -->
                                </span>
                                <span class="logo-sm">
                                    <img src="{{ url('/') }}/image/logo-light.png" alt=""
                                        height="24">
                                </span>
                            </a>
                        </div>
                        <a href="{{ route('user.org.create') }}?type=pos" class="dropdown-item">
                            <i class="fe-briefcase mr-1"></i>
                            <span>New POS</span>
                        </a>

                        <a href="{{ route('user.org.create') }}?type=organisation" class="dropdown-item">
                            <i class="fe-user mr-1"></i>
                            <span>Organization</span>
                        </a>

                        <a href="{{ route('user.org.create') }}?type=service" class="dropdown-item">
                            <i class="fe-user mr-1"></i>
                            <span>Service Business</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="javascript:void(0);" class="dropdown-item">
                            <i class="fe-headphones mr-1"></i>
                            <span>Help & Support</span>
                        </a>
                    </div>
                </li>
            </ul>
        </div>
        @yield('body')

    </div>
    <!-- END wrapper -->

    @yield('modal')

    <div class="rightbar-overlay"></div>
    <script src="{{ url('/assets') }}/js/vendor.min.js"></script>
    @yield('script')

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
    </script>

</body>

</html>
