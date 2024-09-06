@extends('layout.base')

@section('body')

    <body class="authentication-bg authentication-bg-pattern">

        <div class="account-pages mt-5 mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card bg-pattern">

                            <div class="card-body p-4">

                                <div class="text-center w-75 m-auto">
                                    <a href="{{ route('home') }}">
                                        <span><img src="{{ url('image/logo-clr.png') }}" alt=""
                                                height="32"></span>
                                    </a>
                                    <p class="text-muted mb-4 mt-3">Don't have an account? Create your account, it takes
                                        less than a minute</p>
                                </div>
                                <form method="post" action="{{ route('user.register.submit') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="firstname"> First Name</label>
                                        <input class="form-control" type="text" value="{{ old('first_name') }}"
                                            name="first_name" placeholder="Enter your first name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="lastname"> Last Name</label>
                                        <input class="form-control" type="text" value="{{ old('last_name') }}"
                                            name="last_name" placeholder="Enter your last name" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Phone (+23767....)</label>
                                        <input class="form-control" type="number" value="{{ old('phone') }}"
                                            name="phone" required placeholder="Enter your phone">
                                    </div>
                                    <div class="form-group">
                                        <label>Email address</label>
                                        <input class="form-control" type="email" value="{{ old('email') }}"
                                            name="email" required placeholder="Enter your email">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input class="form-control" type="password" required id="password" name="password"
                                            placeholder="Enter your password">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password Confirmation</label>
                                        <input class="form-control" type="password" required id="password_confirmation"
                                            name="password_confirmation" placeholder="Re-Enter your password">
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="checkbox-signup">
                                            <label class="custom-control-label" for="checkbox-signup">I accept the <a
                                                    href="javascript: void(0);" class="text-dark">Terms and
                                                    Conditions</a></label>
                                        </div>
                                    </div>
                                    <div class="form-group mb-0 text-center">
                                        <button class="btn btn-success btn-block" type="submit"> Sign Up </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p class="text-white-50">Already have an account? <a href="{{ route('user.login') }}"
                                        class="text-white ml-1"><b>Sign In</b></a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>

        <footer class="footer footer-alt">
            &copy;
            <script>
                var CurrentYear = new Date().getFullYear();
                document.write(CurrentYear)
            </script> Sozo Empire Ltd. All Rights Reserved.
        </footer>
        <!-- Start of HubSpot Embed Code -->
        <script type="text/javascript" id="hs-script-loader" async defer src="//js-eu1.hs-scripts.com/143874535.js"></script>
        <!-- End of HubSpot Embed Code -->
        <script src="{{ url('/assets') }}/js/vendor.min.js"></script>
        <script src="{{ url('/assets') }}/js/app.min.js"></script>
        <script src="{{ url('/assets') }}/libs/toastr/toastr.min.js"></script>
        <script>
            // $("#password").password('toggle');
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
        </script>


    </body>
@endsection
