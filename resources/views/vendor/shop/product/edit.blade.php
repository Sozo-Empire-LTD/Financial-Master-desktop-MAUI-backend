@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="Products" route="user.shop.products.index" :title="$title"/>

    <form action="{{route('user.shop.products.update', $item->slug)}}" method="post"  enctype="multipart/form-data">
        @csrf
        <input name="_method" value="put" type="hidden"/>
        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>

                    <div class="form-group mb-3">
                        <label for="product-name">@lang("general.Product Name") <span class="text-danger">*</span></label>
                        <input type="text" id="product-name" value="{{old('name')?old('name'):$item->name}}" name="name" class="form-control" placeholder="e.g : Apple iMac">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Please enter description")</label>
                        <textarea class="form-control" name="description" id="product-description" rows="5" placeholder='@lang("general.Please enter description")'>{{old('description')?old('description'):$item->description}}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-category">@lang("general.Categories") <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="category" id="product-category">
                            <option value="">@lang("general.Select")</option>
                            @foreach(\App\Business::find(get_b())->categories as $category)
                                <option value="{{$category->id}}"  {{($item->category_id== $category->id)?'selected':''}} >{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-s-price">@lang("general.Sale Price") <span class="text-danger">*</span></label>
                        <input type="text" 
                            value="{{ old('price') ? App\Helpers\CurrencyConverter::convert(old('price')) : App\Helpers\CurrencyConverter::convert($item->price) }}"
                            class="form-control" 
                            name="price" 
                            id="product-price" 
                            placeholder="Enter amount">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-p-price">@lang("general.Cost Price") <span class="text-danger">*</span></label>
                        <input type="text" 
                            value="{{ old('cost_price') ? App\Helpers\CurrencyConverter::convert(old('cost_price')) : App\Helpers\CurrencyConverter::convert($item->cost_price) }}"
                            class="form-control"
                            name="cost_price"
                            id="product-p-price"
                            placeholder="Enter amount">
                    </div>

                    @php
                        $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                    @endphp

                    @if($allowb && $allowb->use_product_unit === 'YES')

                        <div class="form-group mb-3">
                            <label for="base-unit">@lang("general.Base Unit") <span class="text-danger">*</span></label>
                            <select class="form-control select2" name="base_unit" id="base-unit">
                                <option value="pcs" {{ $item->unit && $item->unit->base_unit == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                <option value="kg" {{ $item->unit && $item->unit->base_unit == 'kg' ? 'selected' : '' }}>Kg</option>
                                <option value="box" {{ $item->unit && $item->unit->base_unit == 'box' ? 'selected' : '' }}>Box</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="kg-unit">@lang("general.Kg Unit")</label>
                            <input type="number" step="0.01" value="{{ old('kg_unit') ? old('kg_unit') : $item->unit->kg_unit }}" class="form-control" name="kg_unit" id="kg-unit" placeholder="Enter Kg unit">
                        </div>

                        <div class="form-group mb-3">
                            <label for="box-unit">@lang("general.Box Unit")</label>
                            <input type="number" step="0.01" value="{{ old('box_unit') ? old('box_unit') : $item->unit->box_unit }}" class="form-control" name="box_unit" id="box-unit" placeholder="Enter Box unit">
                        </div>

                        <div class="form-group mb-3">
                            <label for="pcs-unit">@lang("general.Pcs Unit")</label>
                            <input type="number" step="0.01" value="{{ old('pcs_unit') ? old('pcs_unit') : $item->unit->pcs_unit }}" class="form-control" name="pcs_unit" id="pcs-unit" placeholder="Enter Pcs unit">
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
                                <option value="{{ $category->name }}" {{ old('location', $item->location) == $category->name ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Minimum Product")</label>
                        <input class="form-control" value="{{old('min')?old('min'):$item->min}}" type="number" name="min" id="min-product" placeholder="@lang("vendor/shop/purchase/index.Min Product before Notification")">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Maximum Product")</label>
                        <input class="form-control" value="{{old('max')?old('max'):$item->max}}" type="number" name="max" id="max-product" placeholder="@lang("vendor/shop/purchase/index.Max Product")">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Bar Code")</label>
                        <input class="form-control" value="{{old('code')?old('code'):$item->code}}" type="text" name="code" id="code" placeholder="@lang("general.Bar Code")">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-category">Signal</label>
                        <select {{old('signal')}} class="form-control select2" name="signal" id="product-category">
                            <option>@lang("general.Select")</option>
                            <option value="21" {{ ($item->signal == 21)? 'selected': '' }}>21 @lang("general.Days")</option>
                            <option value="10" {{ ($item->signal == 10)? 'selected': '' }}>10 @lang("general.Days")</option>
                            <option value="5" {{ ($item->signal == 5)? 'selected': '' }}>5 @lang("general.Days")</option>
                            <option value="3" {{ ($item->signal == 3)? 'selected': '' }}>3 @lang("general.Days")</option>
                            <option value="1" {{ ($item->signal == 1)? 'selected': '' }}>1 @lang("general.Day")</option>
                        </select>
                    </div>





                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Product Images")</h5>
                    <div class="mt-3">
                        <input type="file" name="image" class="dropify" data-max-file-size="1M" />
                        <p class="text-muted text-center mt-2 mb-0">Max File size: 1M</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a href="{{route('user.shop.products.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>

@endsection

@section('script')
    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
@endsection
