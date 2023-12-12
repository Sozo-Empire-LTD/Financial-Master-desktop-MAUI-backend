<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ env('APP_NAME', '') }}</title>
    <style>
        .footer {
            left: 0 !important;
        }
    </style>
</head>

<body class="authentication-bg authentication-bg-pattern">

    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card bg-pattern">

                        <div class="card-body p-4">

                            <div class="text-center w-75 m-auto">
                                <a href="{{ route('user.dashboard') }}">
                                    <span><img src="{{ url('/assets/images/favicon.png') }}" alt=""
                                            height="22"></span>
                                </a>
                            </div>
                            <h3>Welcome {{ $user->first_name }} {{ $user->last_name }}</h3>
                            <p class="text-muted font-14 mt-2">You are welcome to financial master, manage your
                                organisation(s) with us from today</p>


                        </div> <!-- end card-body -->
                    </div>
                    <!-- end card -->

                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    &copy;
                    <script>
                        var CurrentYear = new Date().getFullYear();
                        document.write(CurrentYear)
                    </script> Sozo Empire. All Rights Reserved
                </div>

            </div>
        </div>
    </footer>

</body>

</html>
