@extends('layout.vendor')

@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <div class="row justify-content-center">
        <div class="col-12">

            <div >
                <h2>
                    <!--<a href="index.html">
                        <img src="assets/images/logo-dark.png" alt="main-logo" height="24" />
                    </a>-->
                </h2>
                <div class="text-center">

                   @if(request('type')=="organisation")
                        <h3 class="mt-4" >Create a new Organization</h3>
                        <p class="text-muted">(Church, NGO, Groups, and more...)</p>
                    @elseif(request('type')=="service")
                        <h3 class="mt-4" >Create a new Service Business</h3>
                        <p class="text-muted">(Service, Rent, Education, and Training...)</p>
                    @else
                        <h3 class="mt-4" >Create a new POS</h3>
                        <p class="text-muted">(Shop, Bar, and more...)</p>
                    @endif
                </div>

                <form method="post" action="{{route('user.org.store')}}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="business_type" value="{{ (request('type') == 'organisation' ? '1' : (request('type') == 'service' ? '3' : '2')) }}">

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-row">
                                <div class="form-group col-md-8">
                                    <label for="name">Organization/group name*</label>
                                    <input type="text" name="name" value="{{old('name')}}" id="name" class="form-control">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="short-name">Short name</label>
                                    <input type="text" name="short_name" id="short-name" value="{{old('short-name')}}" class="form-control">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="address">Address*</label>
                                <input type="text" name="address" id="address" value="{{old('address')}}" class="form-control">
                               

                            </div>

                            <div class="form-group mb-3">
                                 <select name="business_currency" class="custom-select  color-gray" style="color: gray;">
                                    <option value="" selected disabled>Select Currency</option> <!-- Placeholder option -->
                                    <option value="XAF">XAF</option>
                                    <option value="NGN">NGN</option>
                                    <option value="USD">USD</option>
                                    <option value="EUR">EUR</option>
                                    <!-- Add more currency options as needed -->
                                </select>

                            </div>

                            <div class="form-row">
                                <!-- Phone Number 1 with Country Code -->
                                <div class="form-group col-md-6 mb-3">
                                    <label for="phone-number-1" class="col-form-label">Phone Number 1*</label>
                                    <div class="flex space-x-2" style="display: flex;">
                                        <!-- Country Code Dropdown -->
                                        <select class="form-control" style="width: 40%;" id="countryCode1" required>
                                            <option value="+237">+237</option>
                                            <option value="+234">+234</option>
                                            <option value="+1">+1</option>
                                            <option value="+44">+44</option>
                                            <option value="+91">+91</option>
                                            <!-- Add more country codes as needed -->
                                        </select>
                                        <!-- Phone Number Input -->
                                        <input 
                                            class="form-control flex-1" 
                                            type="tel" 
                                            id="phone-number-1" 
                                            placeholder="Enter your phone number">
                                    </div>
                                </div>

                                <!-- Phone Number 2 with Country Code -->
                                <div class="form-group col-md-6 mb-3">
                                    <label for="phoneNumber2" class="col-form-label">Phone Number 2</label>
                                    <div class="flex space-x-2" style="display: flex;">
                                        <!-- Country Code Dropdown -->
                                        <select class="form-control" style="width: 40%;" id="countryCode2">
                                            <option value="+237">+237</option>
                                            <option value="+234">+234</option>
                                            <option value="+1">+1</option>
                                            <option value="+44">+44</option>
                                            <option value="+91">+91</option>
                                            <!-- Add more country codes as needed -->
                                        </select>
                                        <!-- Phone Number Input -->
                                        <input 
                                            class="form-control flex-1" 
                                            type="tel" 
                                            id="phoneNumber2" 
                                            placeholder="Enter your phone number">
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden fields to store the full phone numbers with country codes -->
                            <input type="hidden" id="fullPhoneNumber1" name="phone">
                            <input type="hidden" id="fullPhoneNumber2" name="phone2">

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="email" class="col-form-label">Email</label>
                                    <input type="text" name="email" value="{{old('email')}}" class="form-control" id="email" placeholder="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="website" class="col-form-label">Website</label>
                                    <input type="text" name="website" value="{{old('website')}}" class="form-control" id="website" placeholder="">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="name">Organization registration No.</label>
                                    <input type="text" name="registration_number" value="{{old('registration_number')}}" id="name" class="form-control">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="short-name">Taxpayer's No.</label>
                                    <input type="text" name="tax_payers_no" value="{{old('tax_payers_no')}}" id="short-name" class="form-control">
                                </div>
                            </div>
                            <div class="mt-2">
                                <input type="file" name="image_logo" class=" dropify" data-max-file-size="1M" />
                                <p class="text-muted  text-center mt-2 mb-0">Upload Letter Head - 738 × 548 </p>
                            </div>
                        </div>

                        <div class="col-lg-6">

                            <div class="form-group mb-3">
                                <label for="example-textarea">About organization</label>
                                <textarea class="form-control" name="about" value="{{old('about')}}" id="example-textarea" rows="3"></textarea>
                            </div>

                            <div class="mt-2">
                                <input type="file" name="image" class="dropify" data-max-file-size="1M" />
                                <p class="text-muted text-center mt-2 mb-0">Max File size: 1M</p>
                            </div>
                           

                        </div>

                        <div class="col-lg-12 col-md-12 text-center">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">
                            {{ request('type') == "organisation" ? "Create Organization" : (request('type') == "service" ? "Create Service Business" : "Create POS") }}
                        </button>

                        </div>

                    </div> <!-- end row-->
                </form>
            </div> <!-- end /.text-center-->

        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection

@section('script')
    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>

    <script>
        // Function to update the hidden field with full phone number 1
        function updateFullPhoneNumber1() {
            const countryCode1 = document.getElementById("countryCode1").value;
            const phoneNumber1 = document.getElementById("phone-number-1").value;
            document.getElementById("fullPhoneNumber1").value = countryCode1 + phoneNumber1;
        }

        // Function to update the hidden field with full phone number 2
        function updateFullPhoneNumber2() {
            const countryCode2 = document.getElementById("countryCode2").value;
            const phoneNumber2 = document.getElementById("phoneNumber2").value;
            document.getElementById("fullPhoneNumber2").value = countryCode2 + phoneNumber2;
        }

        // Event listeners for both phone numbers
        document.getElementById("countryCode1").addEventListener("change", updateFullPhoneNumber1);
        document.getElementById("phone-number-1").addEventListener("input", updateFullPhoneNumber1);
        
        document.getElementById("countryCode2").addEventListener("change", updateFullPhoneNumber2);
        document.getElementById("phoneNumber2").addEventListener("input", updateFullPhoneNumber2);
    </script>
@endsection
