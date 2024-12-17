@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="Products" route="user.shop.products.index" :title="$title"/>

    <form action="{{route('user.shop.services.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>

                    <div class="form-group mb-3">
                        <label for="product-name">@lang("general.Service Name") <span class="text-danger">*</span></label>
                        <input type="text" id="product-name" value="{{old('name')}}" name="name" class="form-control" placeholder="e.g : Apple iMac">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Please enter description")</label>
                        <textarea class="form-control" name="description" id="product-description" rows="5" placeholder='@lang("general.Please enter description")'>{{old('description')}}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-category">@lang("general.Categories") <span class="text-danger"> *</span></label>
                        <select class="form-control select2" name="category" id="product-category">
                            <option>@lang("general.Select")</option>
                            @foreach(\App\Category::where('business_id', get_b())->where('type', 'service')->where('parent', 0)->get() as $category)
                                <option value="{{$category->id}}" {{(old('category')== $category->id)?'selected':''}}>{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Service Plans Input Section -->
                    <div class="form-group mb-3">
                        <label for="service-plans">Service Plans</label>
                        <div id="service-plans">
                            <div class="service-plan-group mb-3">
                                <div class="input-group mb-2">
                                    <input type="text" name="plan_names[]" class="form-control" placeholder="Service Plan Name">
                                </div>
                                <div class="input-group mb-2">
                                    <select name="plan_durations[]" class="form-control">
                                        <option value="">Select Duration</option>
                                        <option value="Minutely">Minutely</option>
                                        <option value="Hourly">Hourly</option>
                                        <option value="Daily">Daily</option>
                                        <option value="Monthly">Monthly</option>
                                        <option value="Yearly">Yearly</option>
                                    </select>
                                </div>

                                <!-- <div class="input-group mb-2">
                                    <input type="text" name="plan_locations[]" class="form-control" placeholder="Location">
                                </div> -->
                                <div class="input-group mb-2">
                                    <input type="text" name="plan_prices[]" class="form-control" placeholder="Price">
                                </div>
                                <button type="button" class="btn btn-danger remove-plan">Remove Plan</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success add-plan">+ Add Another Plan</button>
                    </div>
                </div> <!-- end card-box -->
            </div> <!-- end col -->

            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Extras")</h5>

                   

                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Product Images")</h5>
                    <div class="mt-3">
                        <input type="file" name="image" class="dropify" data-max-file-size="1M" />
                        <p class="text-muted text-center mt-2 mb-0">@lang("vendor/shop/purchase/index.Max File size"): 1M</p>
                    </div>
                     <!-- Locations Input Section -->
                     <div class="col-md-13 flexmaxwidth">
                     <h5 class="">@lang("general.Locations")</h5>
                            <div class="form-group ">
                                <select class="selectpicker show-tick border border-4 mt-2 rounded"
                                        multiple
                                        data-style="btn-white text-dark"
                                        data-live-search="true"
                                        name="locations[]"
                                        id="locations"
                                        data-width="73%"
                                        data-live-search-placeholder="Search Locations">

                                    @php
                                        $selected_locations = old('locations', []);
                                    @endphp

                                    @foreach(\App\Category::where('business_id', get_b())
                                            ->where('type', 'location')
                                            ->where('parent', 0)
                                            ->get() as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ in_array($category->id, $selected_locations) ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                </div>
                
            </div>
             

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a href="{{route('user.shop.services.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light" onclick="disableSubmitButton()">@lang("general.Save")</button>
                </div>
            </div> <!-- end col -->
        </div>
    </form>

@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle adding more service plan fields
            document.querySelector('.add-plan').addEventListener('click', function () {
                let servicePlans = document.getElementById('service-plans');
                let newPlanGroup = `
                    <div class="service-plan-group mb-3">
                        <div class="input-group mb-2">
                            <input type="text" name="plan_names[]" class="form-control" placeholder="Service Plan Name">
                        </div>
                        <div class="input-group mb-2">
                            <select name="plan_durations[]" class="form-control">
                                <option value="">Select Duration</option>
                                <option value="Minutely">Minutely</option>
                                <option value="Hourly">Hourly</option>
                                <option value="Daily">Daily</option>
                                <option value="Monthly">Monthly</option>
                                <option value="Yearly">Yearly</option>
                            </select>
                        </div>

                       
                        <div class="input-group mb-2">
                            <input type="text" name="plan_prices[]" class="form-control" placeholder="Price">
                        </div>
                        <button type="button" class="btn btn-danger remove-plan">Remove Plan</button>
                    </div>`;
                servicePlans.insertAdjacentHTML('beforeend', newPlanGroup);
            });

            // Handle removing service plan fields
            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-plan')) {
                    e.target.closest('.service-plan-group').remove();
                }
            });

             // Handle adding more location fields
             document.querySelector('.add-location').addEventListener('click', function () {
                let locations = document.getElementById('locations');
                let newLocationInput = `
                    <div class="location-group mb-2" style="display:flex;">
                        <input type="text" name="locations[]" class="form-control" placeholder="Location">
                        <button type="button" class="btn btn-danger remove-location">Delete</button>
                    </div>`;
                locations.insertAdjacentHTML('beforeend', newLocationInput);
            });

            // Handle removing location fields
            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-location')) {
                    e.target.closest('.location-group').remove();
                }
            });
        });

        function disableSubmitButton() {
            const submitButton = document.getElementById('submit');
            submitButton.disabled = true;
            submitButton.innerHTML = 'Processing...';
            submitButton.form.submit();
        }
    </script>
    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
@endsection
