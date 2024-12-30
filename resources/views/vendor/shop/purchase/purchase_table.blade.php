@extends('layout.vendor')
@section('section')
    <x-bread stitle="Purchases" route="user.shop.purchase.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <form action="{{ route('user.shop.purchase.purchaseTable') }}" class="row mb-2">
                    <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                        <div class="d-flex justify-content-start align-items-center flex-sm-nowrap row">
                            <div class="form-group mx-sm-3 mb-2 col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <input type="date" name="start" value="{{ $start }}" id="basic-datepicker"
                                    class="form-control" placeholder="yyyy-mm-dd">
                            </div>
                            <span class="input-group-addon align-items-center">To</span>
                            <div class="form-group mx-sm-3 mb-2 col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <input type="date" name="end" value="{{ $end }}" id="basic-datepicker"
                                    class="form-control" placeholder="yyyy-mm-dd">
                            </div>


                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
                        <div class="text-lg-right">
                            <button
                                class="btn btn-success waves-effect text-nowrap waves-light mb-2">@lang('general.Get')</button>
                            <a href="{{ route('user.shop.export_product') }}"
                                class="btn btn-danger waves-effect waves-light mb-2 mr-2" title="Export purchases table" ><i
                                    class="mdi mdi-printer mr-1"></i> @lang('general.Export')</a>
                            <button type="button" onclick="print()" title="Print purchases table" 
                                class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
                        </div>

                    </div>

                </form>
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">@lang('general.Purchase Invoice')</h4>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table mt-4 table-centered">
                                <thead>
                                    <tr>
                                        <th style="width: 10%">#</th>
                                        <th>@lang('general.Item')</th>
                                        <th>@lang('general.Item')Times Purchased</th>
                                        <th>@lang('general.Quantity Purchased')</th>
                                        <th>@lang('general.Quantity Available')</th>
                                        <th style="width: 10%">@lang('general.Total Price')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($finalSales as $index => $sale)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if ($sale->product)
                                                    <a class="pr-2"
                                                        href="{{ route('user.shop.products.show', $sale->product->slug) }}">
                                                        <img class="rounded-circle"
                                                            src="{{ route('image.render', $sale->product->image ? $sale->product->image : '') }}"
                                                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                                                            height="32" />
                                                    </a>
                                                    <b>{{ $sale->product->name }}</b>
                                                @endif
                                            </td>
                                            <td>{{ $sale->number }}</td>
                                            <td>{{ $sale->quantity }}</td>
                                            <td>{{ $sale->left }}</td>
                                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{format_number( App\Helpers\CurrencyConverter::convert($sale->amount)) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection


@section('script')
    <script>
        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('</head><body>');
            w.document.write(printContents);
            w.document.write(copyrightText);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }
    </script>
@endsection
