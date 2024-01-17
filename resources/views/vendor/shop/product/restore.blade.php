@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="Restore Product" route="user.shop.products.index" :title="$title" />
    <div class="row">

        @foreach ($products as $product)
            @if (\Auth::user()->hasPermissionTo(get_b(), 'update_products'))
                <div class="modal fade" id="modalsRestore{{ $product->id }}" role="dialog">
                    <div class="modal-dialog">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between">
                                <h4 class="modal-title">@lang('general.Confirm action')</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p>@lang('general.Are you sure about this ?')</p>
                            </div>
                            <div class="modal-footer">

                                <form action="{{ url('pos/products/restore/' . $product->id) }}" method="POST">
                                    @csrf
                                    <button class="button btn-primary btn-md" type="submit">@lang('general.Restore')</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-6 col-xl-3 mt-5">
                <div class="card-box product-box">
                    @if (\Auth::user()->hasPermissionTo(get_b(), 'update_products'))
                        <div class="product-action">

                            @if (\Auth::user()->hasPermissions(get_b(), 'delete_products'))
                                <button data-toggle="modal" data-target="#modalsRestore{{ $product->id }}"
                                    class="btn btn-success btn-xs waves-effect waves-light"> <i class="mdi "></i>
                                    @lang('general.Restore')</button>
                            @endif
                        </div>
                    @endif
                    <div>
                        <img src="{{ route('image.render', $product->image ? $product->image : '') }}"
                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'" alt="product-pic"
                            class="img-fluid " />
                    </div>
                    <div class="product-info">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h5 class=" m-0">{{ $product->name }}</h5>
                            </div>
                            <div class="col-6">
                                <h5 class="m-0"> <span class="text-muted">{{ $product->C_quantity() }}pcs</span></h5>
                            </div>
                            <div class="col-6">
                            {{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ App\Helpers\CurrencyConverter::convert($product->price) }}
                            </div>
                        </div> <!-- end row -->
                    </div> <!-- end product info-->
                </div> <!-- end card-box-->
            </div> <!-- end col-->
        @endforeach
    </div>
@endsection
