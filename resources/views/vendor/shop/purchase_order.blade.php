@extends('layout.vendor')
@section('section')
    <x-bread stitle="Purchases" route="user.shop.purchase.index" :title="$title"/>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="filter">
                    <div class="d-flex justify-content-md-between justify-content-end mb-3">

                        <div class="d-flex align-items-right">
{{--                            <small>page {{ $purchases->currentPage() }} of {{ $purchases->lastPage() }} result</small>--}}
                            <a href="{{route('user.shop.purchase_order.edit', \Illuminate\Support\Facades\Session::get('purchase_order_id'))}}" class="btn btn-danger waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-pencil mr-1"></i> @lang("general.Edit")</a>
                            <button type="button" onclick="print()" class="btn btn-light waves-effect mb-2">@lang("general.Print")</button>
                            <a href="/pos/stock/vendor/purchase_order/purchase/{{\Illuminate\Support\Facades\Session::get('purchase_order_id')}}" class="btn btn-warning waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-basket mr-1"></i> @lang("general.Purchase")</a>
                        </div>
                    </div>

                </div>

                <div id="layout" class="table-responsive">
                    <table class="table table-centered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>SN</th>
                                <th>@lang("general.Name")</th>
                                <th>@lang("vendor/purchaseorder.Min Quantity")</th>
                                <th>@lang("general.Quantity")</th>
                                <th>@lang("general.Price")</th>
                                <th>@lang("general.Total") ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php
                            $total = 0;
                            $products = \Illuminate\Support\Facades\Session::get('purchase_order');
                            \Illuminate\Support\Facades\Log::debug($products);
                        @endphp

                            @foreach($products as $k=>$product)
                                <tr>
                                    <td>
                                        {{$k+1}}
                                    </td>
                                    <td>{{ $product->name }}</td>
{{--                                    <td>--}}
{{--                                        @if(empty($product->description))--}}
{{--                                            <img src="{{$product->image?$product->image:''}}"  onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'" alt="product-img" height="32" />--}}
{{--                                        @else--}}
{{--                                            <img src="{{route('image.render',$product->image?$product->image:'')}}"  onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'" alt="product-img" height="32" />--}}
{{--                                        @endif--}}
{{--                                    </td>--}}
                                    <td>{{ $product->min }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ App\Helpers\CurrencyConverter::convert($product->price) }}</td>
                                    <td>{{ App\Helpers\CurrencyConverter::convert($product->quantity * $product->price) }}</td>
                                    @php $total += $product->quantity * $product->price @endphp
                                </tr>
                            @endforeach
                        <tr>
                            <th></th>
                            <th>@lang("general.Total")</th>
                            <th>-</th>
                            <th>-</th>
{{--                            <th>{{ collect($products)->pluck('quantity')->sum() }}</th>--}}
{{--                            <th>{{ collect($products)->pluck('min')->sum() }}</th>--}}
                            <th>-</th>
                            {{--                                <th>Payment Status</th>--}}
                            <th>{{App\Helpers\CurrencyConverter::convert($total)}}</th>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col -->
</div>
<!-- end row -->

{{--    <div class="d-none">--}}
{{--        <div id="print" class="table-responsive">--}}
{{--            <table class="table table-centered mb-0">--}}
{{--                <thead class="thead-light">--}}
{{--                <tr>--}}
{{--                    <th>SN</th>--}}
{{--                    <th>@lang("general.Supplier")</th>--}}
{{--                    <th>@lang("general.Products")</th>--}}
{{--                    <th>@lang("general.Actual Date")</th>--}}
{{--                    <th>@lang("general.Inserted Date")</th>--}}
{{--                    <th>@lang("general.Total")</th>--}}
{{--                </tr>--}}
{{--                </thead>--}}
{{--                <tbody>--}}
{{--                @php--}}
{{--                    $total = 0;--}}
{{--                @endphp--}}
{{--                @foreach($products as $k=>$product)--}}
{{--                    <tr>--}}
{{--                        <td>--}}
{{--                            {{$k+1}}--}}
{{--                        </td>--}}
{{--                        <td>{{$product->supplier}}</td>--}}
{{--                        <td>--}}
{{--                            @foreach($product->purchaseProduct()->paginate(5) as $product)--}}
{{--                                @if($product->product)--}}
{{--                                 {{$product->product->name}}--}}
{{--                                @endif--}}
{{--                            @endforeach--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                            {{$product->created_at->format('d/m/Y')}}--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                            {{$product->updated_at->format('d/m/Y')}}--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                            @php--}}
{{--                                $total += $product->amount;--}}
{{--                            @endphp--}}
{{--                            {{App\Helpers\CurrencyConverter::convert($product->amount)}}--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                @endforeach--}}
{{--                <tr>--}}
{{--                    <th></th>--}}
{{--                    <th>@lang("general.Total")</th>--}}
{{--                    <th></th>--}}
{{--                    <th></th>--}}
{{--                    <th></th>--}}
{{--                    --}}{{--                                <th>Payment Status</th>--}}
{{--                    <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{App\Helpers\CurrencyConverter::convert($total)}}</th>--}}
{{--                    <th style="width: 125px;"></th>--}}
{{--                </tr>--}}
{{--                </tbody>--}}
{{--            </table>--}}
{{--        </div>--}}
{{--    </div>--}}
@endsection

@section('extrascript')
    @if(Session::has('success'))
        sessionStorage.clear();
    @endif
@endsection

@section('script')
    <script>
        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            w.document.write('<div class="clearfix">' +
                '                    <div class="float-left">' +
                '                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">' +
                '                    </div>' +
                '                    <div class="float-right">' +
                '                        <h4 class="m-0 d-print-none">Sales Invoice</h4>' +
                '                    </div>' +
                '                </div>' +
                '' +
                '                <div class="row">' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <p><b>Shop Name: {{\App\Business::find(get_b())->name}}</b></p>' +
                '                            <p><b>Shop Address: {{\App\Business::find(get_b())->address}}</b></p>' +
                '                            <p><b>Shop Phone: {{\App\Business::find(get_b())->phone}}</b></p>' +
                '                            <p><b>Trans Date: {{\Illuminate\Support\Carbon::now()->toDayDateTimeString()}}</b></p>' +
                '                        </div>' +
                '' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('/assets/images/avatar.png') }}\'"  height="120">' +
                '                        </div>' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                    </div><!-- end col -->' +
                '                </div>')
            w.document.write('<h2 class="mt-4">{{$title}}</h2>');
            w.document.write(printContents);
            w.document.write(copyrightText);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' + 'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }
    </script>
@endsection

