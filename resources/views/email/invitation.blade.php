<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ env('APP_NAME', '') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ url('/assets') }}/images/favicon.png">

    <!-- App css -->
    {{-- <link href="{{ url('/assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" /> --}}
    {{-- <link href="{{ url('/assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" /> --}}
    <link href="{{ url('/assets') }}/css/email.css" rel="stylesheet" type="text/css" media="all" />
    {{-- <link href="{{ url('/assets') }}/css/app.min.css" rel="stylesheet" type="text/css" /> --}}
</head>
{{--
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
                            <h3>Invitation from {{ $invitation->business->name }}</h3>
                            <p class="text-muted font-14 mt-2">{{ $invitation->sender->first_name }} Invites you to join
                                {{ $invitation->business->name }} to {{ $invitation->message }}</p>

                            <button class="btn-primary align-items-center">
                                <a href=""
                                    class="btn btn-block btn-pink waves-effect waves-light mt-3">Login and join
                                    Organisation</a>
                            </button>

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

</body> --}}

<body>
    <span class="preheader">{{ $invitation->sender->first_name }} with {{ $invitation->business->name }} has invited you
        to join {{ $invitation->business->name }} on {{ env('APP_NAME', '') }} to collaborate with them.</span>
    <table class="email-wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table class="email-content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                        <td class="email-masthead">
                            <a href="https://financailmaster.app" class="f-fallback email-masthead_name">
                                {{ env('APP_NAME', '') }}
                            </a>
                        </td>
                    </tr>
                    <!-- Email Body -->
                    <tr>
                        <td class="email-body" width="570" cellpadding="0" cellspacing="0">
                            <table class="email-body_inner" align="center" width="570" cellpadding="0"
                                cellspacing="0" role="presentation">
                                <!-- Body content -->
                                <tr>
                                    <td class="content-cell">
                                        <div class="f-fallback">
                                            <h1>Hi, {{ $request->name }}!</h1>
                                            <p>{{ $invitation->sender->first_name }} with
                                                {{ $invitation->business->name }} has invited you to use
                                                {{ env('APP_NAME', '') }} to collaborate with them. Use the button
                                                below to set up your account and get started:</p>

                                            <h2>Message:</h2>
                                            <p>{{ $invitation->message }}</p>
                                            <!-- Action -->
                                            <table class="body-action" align="center" width="100%" cellpadding="0"
                                                cellspacing="0" role="presentation">
                                                <tr>
                                                    <td align="center">
                                                        <!-- Border based button https://litmus.com/blog/a-guide-to-bulletproof-buttons-in-email-design -->
                                                        <table width="100%" border="0" cellspacing="0"
                                                            cellpadding="0" role="presentation">
                                                            <tr>
                                                                <td align="center">
                                                                    <a href="{{ route('user.dashboard') }}"
                                                                        class="f-fallback button" target="_blank">Set up
                                                                        account</a>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                            <p>If you have any questions for {{ $invitation->sender->first_name }}, you
                                                can reply to this email and it will go right to them. Alternatively,
                                                feel free to <a
                                                    href="mailto:{{ env('MAIL_FROM_ADDRESS', '') }}">contact our
                                                    customer success team</a> anytime. (We're lightning quick at
                                                replying.)
                                            <p>Welcome aboard,
                                                <br>The {{ env('APP_NAME', '') }} team
                                            </p>
                                            {{-- <p><strong>P.S.</strong> Need help getting started? Check out our <a href="{{help_url}}">help documentation</a>.</p> --}}
                                            <!-- Sub copy -->
                                            <table class="body-sub" role="presentation">
                                                <tr>
                                                    <td>
                                                        <p class="f-fallback sub">If you’re having trouble with the
                                                            button above, copy and paste the URL below into your web
                                                            browser.</p>
                                                        <p class="f-fallback sub">{{ route('user.dashboard') }}</p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table class="email-footer" align="center" width="570" cellpadding="0" cellspacing="0"
                                role="presentation">
                                <tr>
                                    <td class="content-cell" align="center">
                                        <p class="f-fallback sub align-center">
                                            {{ env('APP_NAME', '') }}
                                            <br>Great Soppo, Buea
                                            <br>Ndive Plaza - Moki's Garage
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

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
