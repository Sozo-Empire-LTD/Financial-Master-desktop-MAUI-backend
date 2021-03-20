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
                                    <a href="{{route('home')}}">
                                        <span><img src="{{url('image/logo-clr.png')}}" alt="" height="32"></span>
                                    </a>
                                    @if(Session::has('error'))
                                        <p class="text-muted text-red mb-4 mt-3">{{Session::get('error')}}</p>
                                    @else
                                         <p class="text-muted mb-4 mt-3">Enter your email address and your new password</p>
                                    @endif

                                </div>

                                <form method="post" action="{{route('user.password.reset', $token)}}">
                                    @csrf
                                    <input name="token" value="{{$token}}" type="hidden">
                                    <div class="form-group mb-3">
                                        <label for="emailaddress">Email address</label>
                                        <input class="form-control" type="email" value="{{old('email')}}" name="email" required placeholder="Enter your email">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="password">Password</label>
                                        <input class="form-control" type="password" value="{{old('password')}}" id="password" name="password" required data-toggle="password"  placeholder="Enter your new password">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="password">Password Confirmation</label>
                                        <input class="form-control" type="password" name="password_confirmation" required data-toggle="password"  placeholder="Confirm Your Password">
                                    </div>


                                    <div class="form-group mb-0 text-center">
                                        <button class="btn btn-danger btn-block" type="submit"> Reset Password </button>
                                    </div>

                                </form>
                            </div> <!-- end card-body -->
                        </div>

                </div>
            </div>
        </div>
            <footer class="footer footer-alt">
                <script>
                    var CurrentYear = new Date().getFullYear();
                    document.write(CurrentYear)
                </script> &copy; Sozo Empire. All Rights Reserved
            </footer>

        <script src="{{ url('public/assets') }}/js/vendor.min.js"></script>
        <script src="{{ url('public/assets') }}/js/app.min.js"></script>
        <script src="{{ url('public/assets') }}/libs/toastr/toastr.min.js"></script>
        <script>
               // $("#password").password('toggle');
                @if(Session::has('success'))
                                       toastr.success('{{Session::get('success')}}');
                                   @endif

                @if(Session::has('error'))
                    toastr.error('{{Session::get('error')}}');
                @endif

                 @if(count($errors)>0)
                    @foreach ($errors->all() as $e)
                        toastr.error('{{$e}}');
                    @endforeach
                @endif
            </script>

    </body>
@endsection
