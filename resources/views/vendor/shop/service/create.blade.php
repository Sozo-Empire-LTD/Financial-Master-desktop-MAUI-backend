@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="Products" route="user.shop.products.index" :title="$title"/>

    <form action="{{route('user.shop.services.store')}}" method="post"  enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>

                    <div class="form-group mb-3">
                        <label for="product-name">@lang("general.Product Name") <span class="text-danger">*</span></label>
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
                            @foreach(\App\Category::where('business_id', get_b())->where('type', 'product')->get() as $category)
                                <option value="{{$category->id}}" {{(old('category')== $category->id)?'selected':''}}>{{$category->name}} {{ $category->parent?  ' --- '. $category->parent->name: '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Prices Input Section -->
                    <div class="form-group mb-3">
                        <label for="product-price">@lang("general.Price") <span class="text-danger">*</span></label>
                        <div id="price-fields">
                            <div class="input-group mb-2">
                                <input type="text" name="prices[]" class="form-control" placeholder="Enter a price">
                                <div class="input-group-append">
                                    <button class="btn btn-success add-price" type="button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Input -->
                    <!-- <div class="form-group mb-3">
                        <label for="product-c-price">@lang("general.Cost") <span class="text-danger">*</span></label>
                        <input type="text" value="{{old('cost_price')}}" class="form-control" name="cost_price" id="product-p-price" placeholder="Enter amount">
                    </div> -->

                    <!-- Locations Input Section -->
                    <div class="form-group mb-3">
                        <label for="locations">Locations <span class="text-danger">*</span></label>
                        <div id="location-fields">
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
                        <label for="product-description">@lang("general.BarCode")</label>
                        <input class="form-control" value="{{old('code')}}" type="number" name="code" id="min-product" placeholder="@lang("general.BarCode")">
                    </div>

                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Product Images")</h5>
                    <div class="mt-3">
                        <input type="file" name="image" class="dropify" data-max-file-size="1M" />
                        <p class="text-muted text-center mt-2 mb-0">@lang("vendor/shop/purchase/index.Max File size"): 1M</p>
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
        <!-- end row -->
    </form>

@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle adding more price fields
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

            // Handle adding more location fields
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

            // Handle adding more duration fields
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

            // Handle removing price fields
            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-price')) {
                    e.target.closest('.input-group').remove();
                }
            });

            // Handle removing location fields
            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-location')) {
                    e.target.closest('.input-group').remove();
                }
            });

            // Handle removing duration fields
            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-duration')) {
                    e.target.closest('.input-group').remove();
                }
            });
        });

        function disableSubmitButton() {
            const submitButton = document.getElementById('submit');
            submitButton.disabled = true;
            submitButton.innerHTML = 'Processing...'; // Optionally change the button text to indicate processing
            submitButton.form.submit(); // Ensure the form is still submitted
        }
    </script>
    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
@endsection
