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
                    <h3 class="mt-4" >Edit {{$org->type->name}}</h3>
                    <p class="text-muted">{{$org->name}}</p>
                </div>

                <form method="post" action="{{route('user.org.update',$org->slug)}}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" value="put">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-row">
                                <div class="form-group col-md-8">
                                    <label for="name">Organization/group name*</label>
                                    <input type="text" name="name" value="{{old('name', $org->name)}}" id="name" class="form-control">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="short-name">Short name</label>
                                    <input type="text" name="short_name" id="short-name" value="{{old('short-name', $org->short_name)}}" class="form-control">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="address">Address*</label>
                                <input type="text" name="address" id="address" value="{{old('address', $org->address)}}" class="form-control">
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="phone-number-1" class="col-form-label">Phone Number 1*</label>
                                    <input type="number" name="phone" value="{{old('phone', $org->phone)}}" class="form-control" id="phone-number-1" placeholder="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="phoneNumber2" class="col-form-label">Phone Number 2</label>
                                    <input type="number" name="phone2"  value="{{old('phone2', $org->phone2)}}" class="form-control" id="phoneNumber2" placeholder="">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="email" class="col-form-label">Email</label>
                                    <input type="text" name="email" value="{{old('email', $org->email)}}" class="form-control" id="email" placeholder="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="website" class="col-form-label">Website</label>
                                    <input type="text" name="website" value="{{old('website', $org->website)}}" class="form-control" id="website" placeholder="">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="name">Organization registration No.</label>
                                    <input type="text" name="registration_number" value="{{old('registration_number', $org->registration_number)}}" id="name" class="form-control">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="short-name">Taxpayer's No.</label>
                                    <input type="text" name="tax_payers_no" value="{{old('tax_payers_no', $org->tax_payers_no)}}" id="short-name" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">

                            <div class="form-group mb-3">
                                <label for="example-textarea">About organization</label>
                                <textarea class="form-control" name="about" id="example-textarea" rows="7">{{old('about', $org->about)}}</textarea>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-4 text-center">
                                    <div class="mt-3">
                                        <img class="d-flex align-self-center mr-1 rounded-circle" src="{{route('image.render',$org->logo)}}" onerror="this.onerror=null; this.src='{{ url('/assets') }}/images/avatar.png'"  height="150">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                <input type="file" name="image" class="dropify" data-max-file-size="1M" />
                                <p class="text-muted text-center mt-2 mb-0">LOGO Max File size: 1M</p>
                                </div>
                              

                                <br/>
                                
                            </div>
                            

                        </div>
                        <div class="col-md-6">
                                    

                                    <input type="file" name="image_logo" class="dropify" data-max-file-size="1M" />
                                    <p class="text-muted text-center mt-2 mb-0">Upload Invoice Logo - 738 × 548 </p>
                                </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save Organization</button>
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
@endsection
