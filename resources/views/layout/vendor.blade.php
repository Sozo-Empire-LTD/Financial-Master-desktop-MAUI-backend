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
    Session::put('current_business', \Auth::user()->business()->first()->slug);
    Session::put('notifications', $user->unreadNotifications);
}
?>

<body>
    <?php
    $unread = $user->unreadNotifications;
    ?>
    <div id="wrapper">
        <div class="navbar-custom">
            @include('layout.navbar')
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
        </div>
        @include('layout.footer')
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
