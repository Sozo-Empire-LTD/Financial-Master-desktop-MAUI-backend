@extends('layout.vendor')

@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('section')
    <x-bread stitle="Services" route="user.shop.services.index" :title="$title"/>

    <form action="{{ route('user.shop.services.update', $service->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Include this to use the PUT method for the update -->
        
        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>

                    <div class="form-group mb-3">
                        <label for="service-name">@lang("general.Service Name") <span class="text-danger">*</span></label>
                        <input type="text" id="service-name" value="{{ old('name', $service->name) }}" name="name" class="form-control" placeholder="e.g : Web Development">
                    </div>

                    <div class="form-group mb-3">
                        <label for="service-description">@lang("general.Please enter description")</label>
                        <textarea class="form-control" name="description" id="service-description" rows="5" placeholder='@lang("general.Please enter description")'>{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="service-category">@lang("general.Categories") <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="category" id="service-category">
                            <option>@lang("general.Select")</option>
                            @foreach(\App\Category::where('business_id', get_b())->where('type', 'service')->get() as $category)
                                <option value="{{ $category->id }}" {{ (old('category', $service->category_id) == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }} {{ $category->parent ? ' --- '. $category->parent->name : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                   <!-- Prices Input Section -->
                    <div class="form-group mb-3">
                        <label for="service-price">@lang("general.Price") <span class="text-danger">*</span></label>
                        <div id="price-fields">
                            @foreach(old('prices', $service->prices) as $price)
                                <div class="input-group mb-2">
                                    <input type="text" name="prices[]" class="form-control" value="{{ $price }}" placeholder="Enter a price">
                                    <div class="input-group-append">
                                        <button class="btn btn-danger remove-price" type="button">-</button>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Add button for more prices -->
                            <div class="input-group mb-2">
                                <input type="text" name="prices[]" class="form-control" placeholder="Enter a price">
                                <div class="input-group-append">
                                    <button class="btn btn-success add-price" type="button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- Locations Input Section -->
                    <div class="form-group mb-3">
                        <label for="locations">Locations <span class="text-danger">*</span></label>
                        <div id="location-fields">
                            @foreach(old('locations', $service->locations) as $location)
                                <div class="input-group mb-2">
                                    <input type="text" name="locations[]" class="form-control" value="{{ $location }}" placeholder="Enter a location">
                                    <div class="input-group-append">
                                        <button class="btn btn-danger remove-location" type="button">-</button>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Add button for more locations -->
                            <div class="input-group mb-2">
                                <input type="text" name="locations[]" class="form-control" placeholder="Enter a location">
                                <div class="input-group-append">
                                    <button class="btn btn-success add-location" type="button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- Durations Input Section -->
                    <div class="form-group mb-3">
                        <label for="durations">Durations <span class="text-danger">*</span></label>
                        <div id="duration-fields">
                            @foreach(old('durations', $service->durations) as $duration)
                                <div class="input-group mb-2">
                                    <input type="text" name="durations[]" class="form-control" value="{{ $duration }}" placeholder="Enter a duration">
                                    <div class="input-group-append">
                                        <button class="btn btn-danger remove-duration" type="button">-</button>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Add button for more durations -->
                            <div class="input-group mb-2">
                                <input type="text" name="durations[]" class="form-control" placeholder="Enter a duration">
                                <div class="input-group-append">
                                    <button class="btn btn-success add-duration" type="button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>


                  
                </div> <!-- end card-box -->
            </div> <!-- end col -->

            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Extras")</h5>

                    <div class="form-group mb-3">
                        <label for="service-code">@lang("general.BarCode")</label>
                        <input class="form-control" value="{{ old('code', $service->code) }}" type="number" name="code" id="service-code" placeholder="@lang('general.BarCode')">
                    </div>

                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Service Images")</h5>
                    <div class="mt-3">
                        
                        <p class="text-muted text-center mt-2 mb-0">@lang("vendor/shop/purchase/index.Max File size"): 1M</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a href="{{ route('user.shop.services.index') }}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save Changes")</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>

@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle dynamic fields for price, location, and duration similar to create view

            document.querySelector('.add-price').addEventListener('click', function () {
                let priceFields = document.getElementById('price-fields');
                let newPriceInput = `
                    <div class="input-group mb-2">
                        <input type="text" name="prices[]" class="form-control" placeholder="Enter a price">
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-price" type="button">-</button>
                        </div>
                    </div>`;
                priceFields.insertAdjacentHTML('beforeend', newPriceInput);
            });

            document.querySelector('.add-location').addEventListener('click', function () {
                let locationFields = document.getElementById('location-fields');
                let newLocationInput = `
                    <div class="input-group mb-2">
                        <input type="text" name="locations[]" class="form-control" placeholder="Enter a location">
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-location" type="button">-</button>
                        </div>
                    </div>`;
                locationFields.insertAdjacentHTML('beforeend', newLocationInput);
            });

            document.querySelector('.add-duration').addEventListener('click', function () {
                let durationFields = document.getElementById('duration-fields');
                let newDurationInput = `
                    <div class="input-group mb-2">
                        <input type="text" name="durations[]" class="form-control" placeholder="Enter a duration">
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-duration" type="button">-</button>
                        </div>
                    </div>`;
                durationFields.insertAdjacentHTML('beforeend', newDurationInput);
            });

            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-price')) {
                    e.target.closest('.input-group').remove();
                }
                if (e.target && e.target.classList.contains('remove-location')) {
                    e.target.closest('.input-group').remove();
                }
                if (e.target && e.target.classList.contains('remove-duration')) {
                    e.target.closest('.input-group').remove();
                }
            });
        });
    </script>
    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
@endsection
