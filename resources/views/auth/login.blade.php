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
                                         <p class="text-muted mb-4 mt-3">Enter your email address and password to access your account.</p>
                                    @endif

                                </div>

                                <form method="post" action="{{route('user.login.submit')}}">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="emailaddress">Email address</label>
                                        <input class="form-control" value="{{old('email')}}" type="email" name="email" required placeholder="Enter your email">
                                    </div>

                                    <div class="form-group mb-3 relative">
                                        <label for="password">Password</label>
                                        <div style="display: flex; align-items: center; justify-content: center;" >
                                        <input class="form-control pr-10" type="password" id="password" name="password" required placeholder="Enter your password">
                                        <div class="form-control" style="width: 20px; display:flex; align-items: center; justify-content: center; ">
                                            <i type="button" id="togglePassword" class="fe-eye fe-solid" style=" cursor: pointer;"></i>
                                        </div>
                                    </div>

                                        
                                       
                                    </div>



                                    <div class="form-group mb-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="checkbox-signin" checked>
                                            <label class="custom-control-label" for="checkbox-signin">Remember me</label>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0 text-center">
                                        <button class="btn btn-primary btn-block" type="submit"> Log In </button>
                                    </div>

                                </form>
                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p> <a href="{{route('user.password.request')}}" class="text-white-50 ml-1">Forgot your password?</a></p>
                                <p class="text-white-50">Don't have an account? <a href="{{route('user.register')}}" class="text-white ml-1"><b>Sign Up</b></a></p>
                            </div>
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


        <!-- Start of HubSpot Embed Code -->
        <script type="text/javascript" id="hs-script-loader" async defer src="//js-eu1.hs-scripts.com/143874535.js"></script>
        <!-- End of HubSpot Embed Code -->
        <script src="{{ url('/assets') }}/js/vendor.min.js"></script>
        <script src="{{ url('/assets') }}/js/app.min.js"></script>
        <script src="{{ url('/assets') }}/libs/toastr/toastr.min.js"></script>
        <script>
            document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            // Toggle the input type
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('text-gray-500'); // Change icon color when visible
                eyeIcon.classList.add('text-blue-500');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('text-blue-500'); // Change icon color back
                eyeIcon.classList.add('text-gray-500');
            }
        });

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
