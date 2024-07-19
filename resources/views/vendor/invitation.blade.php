<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>{{env('APP_NAME','')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ url('/assets') }}/images/favicon.png">

    <!-- App css -->
    <link href="{{ url('/assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />

    <link href="{{ url('/assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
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
                            <a href="{{route('user.dashboard')}}">
                                <span><img src="{{ url('/assets') }}/images/logo-dark.png" alt="" height="22"></span>
                            </a>
                        </div>

                        <form class="mt-3 text-center" method="post" action="{{ route('user.invitation.confirm', $invitation->slug) }}">
                            @csrf
                            <h3>@lang("vendor/invitation.Invitation from") {{ $invitation->business->name }}</h3>
                            <p class="text-muted font-14 mt-2">{{ $invitation->sender->first_name }} @lang("vendor/invitation.Invites you to join")
                                {{ $invitation->business->name }} to {{ $invitation->message }}</p>

                            <button type="submit" name="action" value="confirm" class="btn btn-block btn-pink waves-effect waves-light mt-3">@lang("vendor/invitation.Join Organisation")</button>
                            <button type="submit" name="action" value="deny" class="btn btn-block btn-pink waves-effect waves-light mt-3">@lang("vendor/invitation.Deny Invitation")</button>
                        </form>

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
                &copy;  <script>
                    var CurrentYear = new Date().getFullYear();
                    document.write(CurrentYear)
                </script>  Sozo Empire. @lang("vendor/invitation.All Rights Reserved")
            </div>

        </div>
    </div>
</footer>

<script src="{{ url('/assets') }}/js/vendor.min.js"></script>
<script src="{{ url('/assets') }}/js/app.min.js"></script>

</body>
</html>
