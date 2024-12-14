@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="Products" route="user.shop.products.index" :title="$title"/>

    <form action="{{route('user.shop.products.store')}}" method="post"  enctype="multipart/form-data">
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
                        <label for="product-category">@lang("general.Categories") <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="category" id="product-category">
                            <option>@lang("general.Select")</option>
                            @foreach(\App\Category::where('business_id', get_b())->where('type', 'product')->where('parent', 0)->get() as $category)
                                <option value="{{$category->id}}" {{(old('category')== $category->id)?'selected':''}}>{{$category->name}} {{ $category->parent?  ' --- '. $category->parent->name: '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-price">@lang("general.Sale Price") <span class="text-danger">*</span></label>
                        <input type="text" value="{{old('price')}}" class="form-control" name="price" id="product-price" placeholder="Enter amount">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-c-price">@lang("general.Purchase Price") <span class="text-danger">*</span></label>
                        <input type="text" value="{{old('cost_price')}}" class="form-control" name="cost_price" id="product-p-price" placeholder="Enter amount">
                    </div>

                    @php
                        $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                    @endphp

                    @if($allowb && $allowb->use_product_unit === 'YES')
                    <div class="form-group mb-3">
                    <label for="base-unit">@lang("general.Base Unit") <span class="text-danger">*</span></label>
                        <select class="form-control" name="base_unit" id="base-unit">
                            <option value="">@lang("general.Select Base Unit")</option>
                            <option value="pcs">@lang("general.Pcs")</option>
                            <option value="kg">@lang("general.Kg")</option>
                            <option value="box">@lang("general.Box")</option>
                        </select>
                    </div>

                    <div class="form-group mb-3" id="other-units">
                        <label>@lang("general.Other Units")</label>
                        <div id="pcs-unit" >
                            <label for="pcs-unit-value">@lang("general.Pcs Unit")</label>
                            <input type="number" step="0.01" min="0" value="1" class="form-control" name="pcs_unit" id="pcs-unit-value">
                        </div>
                        <div id="kg-unit">
                            <label for="kg-unit-value">@lang("general.Kg Unit")</label>
                            <input type="number" step="0.01" min="0" value="1" class="form-control" name="kg_unit" id="kg-unit-value">
                        </div>
                        <div id="box-unit">
                            <label for="box-unit-value">@lang("general.Box Unit")</label>
                            <input type="number" step="0.01" min="0" value="1" class="form-control" name="box_unit" id="box-unit-value">
                        </div>
                    </div>
                    @endif
                </div> <!-- end card-box -->
            </div> <!-- end col -->

            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Extras")</h5>

                    <div class="form-group mb-3">
                        <label for="product-location">@lang("general.Location") <span class="text-danger"></span></label>
                        <select class="form-control" name="location" id="product_location">
                            <option value="">Please select a location</option>
                            @foreach($locationCategories as $category)
                                <option value="{{ $category->name }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Minimum Product")</label>
                        <input class="form-control" value="{{old('min')}}" type="number" name="min" id="min-product" placeholder="@lang("vendor/shop/purchase/index.Min Product before Notification")">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Maximum Product")</label>
                        <input class="form-control" value="{{old('max')}}" type="number" name="max" id="max-product" placeholder="@lang("vendor/shop/purchase/index.Max Product")">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.BarCode")</label>
                        <input class="form-control" value="{{old('code')}}" type="number" name="code" id="min-product" placeholder="@lang("general.BarCode")">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-category">@lang("general.Signal")</label>
                        <select {{old('signal')}} class="form-control select2" name="signal" id="product-category">
                            <option>@lang("general.Select")</option>
                            <option value="21" {{(old('signal')== "21")?'selected':''}}>21 @lang("general.Days")</option>
                            <option value="10" {{(old('signal')== "10")?'selected':''}}>10 @lang("general.Days")</option>
                            <option value="5" {{(old('signal')== "5")?'selected':''}}>5 @lang("general.Days")</option>
                            <option value="3" {{(old('signal')== "3")?'selected':''}}>3 @lang("general.Days")</option>
                            <option value="1" {{(old('signal')== "1")?'selected':''}}>1 @lang("general.Day")</option>
                        </select>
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
                    <a href="{{route('user.shop.products.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light" onclick="disableSubmitButton()">@lang("general.Save") </button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>

@endsection

@section('script')
    <script>
        function disableSubmitButton() {
            const submitButton = document.getElementById('submit');
            submitButton.disabled = true;
            submitButton.innerHTML = 'Processing...'; // Optionally change the button text to indicate processing
            submitButton.form.submit(); // Ensure the form is still submitted
        }

        function showUnitFields() {
            const baseUnit = document.getElementById('base-unit').value;
            document.getElementById('other-units').style.display = baseUnit ? 'block' : 'none';
            document.getElementById('pcs-unit').style.display = baseUnit === 'pcs' ? 'none' : 'block';
            document.getElementById('kg-unit').style.display = baseUnit === 'kg' ? 'none' : 'block';
            document.getElementById('box-unit').style.display = baseUnit === 'box' ? 'none' : 'block';
        }
    </script>
    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
@endsection
