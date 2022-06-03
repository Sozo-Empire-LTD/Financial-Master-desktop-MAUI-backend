@extends('layout.vendor')
@section('section')
    <x-bread stitle="home" route="user.dashboard" :title="$title"/>

    <form method="post" action="">
        @csrf
       <div class="d-flex justify-content-between">
           <h4 class="header-title mb-3">@lang("vendor/shop/purchase/index.Select product to export")</h4>
           <button type="submit" class="btn btn-success waves-effect mb-2"><i class="mdi mdi-download"></i> @lang("general.Export")</button>
       </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th scope="col">@lang("general.Select Product")</th>
                    <th scope="col">@lang("general.Image")</th>
                    <th scope="col">@lang("general.Price")</th>
                    <th scope="col">@lang("general.Quantity")</th>
                </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox"  class="custom-control-input toggle" id="select-all"  checked>
                                <label class="custom-control-label font-weight-bold" for="select-all">@lang("general.Select All")</label>
                            </div>
                        </td>

                        <td colspan="3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="quantity" value="true" class="custom-control-input" id="quantity"  checked>
                                <label class="custom-control-label font-weight-bold" for="quantity">@lang("general.Export with quantity")</label>
                            </div>
                        </td>
                    </tr>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="{{$product->id}}" class="custom-control-input toggle " id="{{$product->slug}}" name="product[]"  checked>
                                    <label class="custom-control-label" for="{{$product->slug}}">{{$product->name}}</label>
                                </div>
                            </td>
                            <td><img src="{{route('image.render',$product->image?$product->image:'')}}"  onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'" alt="product-img" height="32" />
                            </td>
                            <td>XAF {{$product->price}}</td>
                            <td>{{$product->C_quantity()}}pcs</td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
    </form>
@endsection

@section('extrascript')
    $('#select-all').click(function(event) {
    var $that = $(this);
    $('.toggle').each(function() {
    this.checked = $that.is(':checked');
    });
    });
@endsection
