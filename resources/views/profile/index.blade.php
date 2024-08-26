@extends('layout.vendor')

@section('section')
    <x-bread stitle="Dashboard" route="user.dashboard" :title="$title" />

    <div class="row">
        <div class="col-lg-4 col-xl-4">
            <div class="card-box text-center">
                <img src="{{ route('image.render', $user->photo) }}" class="rounded-circle avatar-lg img-thumbnail"
                    alt="profile-image">

                <h4 class="mb-0">{{ $user->first_name }} {{ $user->last_name }}</h4>
                <p class="text-muted">joined on {{ $user->created_at->diffForHumans() }}</p>

                <div class="text-left mt-3">
                    <h4 class="font-13 text-uppercase">About Me :</h4>
                    <p class="text-muted mb-2 font-13"><strong>Full Name :</strong> <span class="ml-2">Geneva
                            {{ $user->first_name }} {{ $user->last_name }}</span></p>

                    <p class="text-muted mb-2 font-13"><strong>Mobile :</strong><span
                            class="ml-2">{{ $user->phone }}</span></p>

                    <p class="text-muted mb-2 font-13"><strong>Email :</strong> <span
                            class="ml-2 ">{{ $user->email }}</span></p>

                    <p class="text-muted mb-1 font-13"><strong>Address :</strong> <span
                            class="ml-2">{{ $user->address }}</span></p>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col-->

        <div class="col-lg-8 col-xl-8">
            <div class="card-box">
                <ul class="nav nav-pills navtab-bg nav-justified">
                    <li class="nav-item ">
                        <a href="#aboutme" data-toggle="tab" aria-expanded="false" class="nav-link active">
                            About Me
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#settings" data-toggle="tab" aria-expanded="false" class="nav-link">
                            Settings
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane  active" id="aboutme">
                        <h5 class="mb-3 mt-4 text-uppercase"><i class="mdi mdi-cards-variant mr-1"></i>
                            Businesses</h5>
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Business Name</th>
                                        <th>Role</th>
                                        <th>Created Date</th>
                                        <th>@lang('general.Status')</th>
                                        <th>@lang('general.Action')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user->business as $business)
                                        <tr>
                                            <td>{{ $business->name }}</td>
                                            <td>{{ $user->bRole($business->id)->role->name }}</td>
                                            <td>{{ $business->created_at->diffForHumans() }}</td>
                                            <td><x-status :status="$business->status" /></td>
                                            <td>
                                                <a href="{{ route('set_current', $business->slug) }}" class="action-icon">
                                                    <i class="mdi mdi-square-edit-outline"></i>
                                                </a>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div> <!-- end tab-pane -->

                    <div class="tab-pane" id="settings">
                        <form method="post" action="{{ route('profile') }}" enctype="multipart/form-data">
                            @csrf
                            <h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle mr-1"></i> Personal Info</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" class="form-control"
                                            value="{{ old('first_name', $user->first_name) }}" name="first_name"
                                            placeholder="Enter first name">
                                        @error('first_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="lastname">Last Name</label>
                                        <input type="text" class="form-control"
                                            value="{{ old('last_name', $user->last_name) }}" name="last_name"
                                            placeholder="Enter last name">
                                        @error('last_name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div> <!-- end col -->
                            </div> <!-- end row -->

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="useremail">Email Address</label>
                                        <input type="email" class="form-control"
                                            value="{{ old('email', $user->email) }}" name="email"
                                            placeholder="Enter email">
                                        @error('email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input class="form-control" value="{{ old('phone', $user->phone) }}" name="phone"
                                            placeholder="Enter Phone number">
                                        @error('phone')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fab fa-address-book"></i></span>
                                            </div>
                                            <input type="text" class="form-control"
                                                value="{{ old('address', $user->address) }}" name="address"
                                                placeholder="Address">
                                            @error('address')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Profile Photo</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="mdi mdi-face-profile"></i></span>
                                            </div>
                                            <input type="file" class="form-control" name="image">
                                            @error('image')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div> <!-- end col -->
                            </div> <!-- end row -->

                            <div class="text-right">
                                <button type="submit" class="btn btn-success waves-effect waves-light mt-2"><i
                                        class="mdi mdi-content-save"></i> Save</button>
                            </div>
                        </form>
                        <div class="text-left">
                            <button data-toggle="modal" data-target="#modalReset"
                                class="btn btn-danger waves-effect waves-light mt-2"> Reset Password</button>
                        </div>

                        @if(Auth::user()->status == 'unconfirmed' && Auth::user()->id_front && Auth::user()->id_back && Auth::user()->verify_photo)

                            <br/>
                            <br/>
                            <h5>Your Verification Is Pending</h5>
                        @elseif(Auth::user()->status == 'unconfirmed')
                            <form method="post" action="{{ route('profilever') }}" enctype="multipart/form-data">
                                @csrf
                                <br/><br/>
                                <h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle mr-1"></i>Profile Verification</h5>
                            
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Front Of ID Card</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="mdi mdi-face-profile"></i></span>
                                            </div>
                                            <input type="file" class="form-control" name="id_front">
                                            @error('id_front')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div> <!-- end col -->

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Back Of ID Card</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="mdi mdi-face-profile"></i></span>
                                            </div>
                                            <input type="file" class="form-control" name="id_back">
                                            @error('id_back')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div> <!-- end col -->

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Selfie With ID Card in View</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="mdi mdi-face-profile"></i></span>
                                            </div>
                                            <input type="file" class="form-control" name="verify_photo">
                                            @error('verify_photo')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div> <!-- end col -->
                            
                                <div class="text-right">
                                    <button type="submit" class="btn btn-success waves-effect waves-light mt-2"><i class="mdi mdi-content-save"></i> Save</button>
                                </div>
                            </form>
                        @elseif(Auth::user()->status == 'active')
                            <br/>
                            <br/>
                            <div>
                                <h5 style="color: green; margin: 0;">Your Account Has Been Verified</h5>
                            </div>

                        @elseif(Auth::user()->status == 'suspended')
                            <br/>
                            <br/>
                            <h5>Your Account Has Been Suspended</h5>
                      
                        @endif

                    </div>
                    <!-- end settings content-->

                </div> <!-- end tab-content -->
            </div> <!-- end card-box-->

        </div> <!-- end col -->
    </div>
    <!-- end row-->


    <div class="modal fade" id="modalReset" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between">
                    <h4 class="modal-title">@lang('general.Reset Password')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('/reset-password') }}" method="POST">
                        @csrf
                        <label for="old_pwd">Enter old password:</label>
                        <input type="text" class="form-control mb-2" id="togglePassword"
                            value="" name="old_pwd" placeholder="Enter old password">
                        <div class="">
                            <label for="new_pwd">Enter new password:</label>
                              <div class="d-flex border p-0">
                              <input id="originalPwd" oninput="validateInput(this.value)" type="text"
                                class="form-control mb-0" style="border:0" value="" name="new_pwd"
                                placeholder="Enter new password">
                                <span onclick="togglePasswordVisibility()" class="toggle-password m-2 mb-0"><i class="fas fa-eye"></i></span>
                              </div>
                            <!-- error handling -->
                            <p class="text-danger " id="new_pwd_error">Please enter at least 8 characters</p>
                        </div>
                        <div class="">
                            <label for="pwd_repeat">Repeat password:</label>

                                <div class="d-flex  border p-0">
                                <input type="text" style="border:0" id="repeatPwd"  class="form-control" oninput="passwordMatch(this.value)"
                                placeholder="Repeat password">
                                <span onclick="togglePasswordVisibility2()" class="toggle-password2 m-2"><i class="fas fa-eye"></i></span>
                              </div>
                            <!-- error handling -->
                            <p class="text-danger " id="pwd_mismatch_error">Passwords do not match</p>
                            <p class="text-success " id="pwd_success">Passwords match</p>
                        </div>

                </div>
                <div class="modal-footer">
                    <button id="submit_btn" class="button btn-primary btn-md" type="submit">Reset Password</button>

                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Javascripts -->

    <script>
        window.onload = function() {
            submitBtn = document.getElementById("submit_btn");
            pwdError = document.getElementById("new_pwd_error");
            pwdMismatchError = document.getElementById("pwd_mismatch_error");
            pwdMatch = document.getElementById("pwd_success");
            pwdError.style.display = "none";
            pwdMismatchError.style.display = "none";
            pwdMatch.style.display = "none";
            submitBtn.style.display = "none";
        };

        function validateInput(value) {
            if (value.length < 8) {
                pwdError.style.display = "block";
                submitBtn.style.display = "none";
            } else {
                pwdError.style.display = "none";
            }
        }

        function passwordMatch(value) {
            originalPwd = document.getElementById("originalPwd").value;
            if (originalPwd == value && originalPwd.length>=8) {
                pwdMatch.style.display = "block"
                pwdMismatchError.style.display = "none";
                submitBtn.style.display = "block";
            } else {
                pwdMismatchError.style.display = "block";
                pwdMatch.style.display = "none";
                submitBtn.style.display = "none";
            }
        }

        function togglePasswordVisibility2() {
        var passwordInput = document.getElementById("repeatPwd");
        var toggleIcon = document.querySelector(".toggle-password2 i");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }

    function togglePasswordVisibility() {
        var passwordInput = document.getElementById("originalPwd");
        var toggleIcon = document.querySelector(".toggle-password i");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }
    </script>
@endsection
