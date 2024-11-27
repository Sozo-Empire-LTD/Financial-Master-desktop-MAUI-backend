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

    <h1>SHOP REPORTS</h1>
    <p>Dear Business Owner,</p>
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
                            <p>Please find attached to this email the different reports you selected to recieve for your business.</p>

                            <p>Thank you.</p>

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
    <div class="mt-4 mb-4 d-flex justify-content-center" style="font-size: 5px;">
        @include('layout.reportfooter')
    </div>
</body>

</html>
