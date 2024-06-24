<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Financial Master | {{ $title }}</title>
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

<body>
    <div id="wrapper">
        <div class="navbar-custom">
            @include('layout.navbar')
        </div>

        <div id="sidebar-layout-1">
            @if (!Route::is('user.org.create'))
                <div class="left-side-menu">
                    <div class="slimscroll-menu">
                        <div id="sidebar-menu">
                            <ul class="metismenu" id="side-menu">
                                <li>
                                    <a
                                        href="{{ \Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}">
                                        <i class="fe-home"></i>
                                        <span> Dashboards </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript: void(0);">
                                        <i class="fe-airplay"></i>
                                        <span>Business</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul class="nav-second-level" aria-expanded="false">
                                        <li> <a href="{{ route('admin.business.all') }}">Business</a></li>
                                        <li> <a href="{{ route('admin.business.pending') }}">Pending Business</a></li>
                                        <li> <a href="{{ route('admin.business.deleted') }}">Deleted Business</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ route('admin.users.all') }}">
                                        <i class="fe-users"></i>
                                        <span>Users</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.account.index') }}">
                                        <i class="fe-user"></i>
                                        <span>Admin Account</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            @endif
        </div>

        @if (!Route::is('user.org.create'))
            @include('layout.sidebar')
        @endif

        <div class="content-page {{ Route::is('user.org.create') ? 'mx-5' : '' }}">
            <div class="content">
                <div class="container-fluid">
                    @yield('section')
                </div>
            </div>

            @include('layout.footer')
        </div>
    </div>

    <div class="rightbar-overlay"></div>
    <script src="{{ url('/assets') }}/js/vendor.min.js"></script>
    <script type="text/javascript" src="{{ url('/assets') }}/libs/bootstrap-datepicker/bootstrap-datepicker.min.js">
    </script>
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

        let layoutToggle = false;

        function switchDashboard() {
            layoutToggle = !layoutToggle;
            renderSidebar();
        }

        function renderSidebar() {
            const sidebar1 = document.getElementById('sidebar-layout-1');
            const sidebar2 = document.getElementById('sidebar-layout-2');

            if (layoutToggle) {
                sidebar1.style.display = 'none';
                sidebar2.style.display = 'block';
            } else {
                sidebar1.style.display = 'block';
                sidebar2.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderSidebar();
        });
    </script>
</body>

</html>
