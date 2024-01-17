@extends('layout.vendor')
@section('section')
    <x-bread stitle="Purchases" route="user.shop.purchase.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <form action="{{ route('user.shop.sales.purchaseTable') }}" class="row mb-2">
                    <div class="col-lg-8">
                        <div class="d-flex justify-content-start align-items-center flex-sm-nowrap">
                            <div class="form-group mx-sm-3 mb-2">
                                <input type="date" name="start" value="{{ $start }}" 
                                    id="basic-datepicker"
                                    class="form-control" placeholder="yyyy-mm-dd">
                            </div>
                            <div>To</div>
                            <div class="form-group mx-sm-3 mb-2">
                                <input type="date" name="end" value="{{ $end }}" 
                                id="basic-datepicker"
                                    class="form-control" placeholder="yyyy-mm-dd">
                            </div>

                            <button
                                class="btn btn-success waves-effect text-nowrap waves-light mb-2">@lang('general.Get')</button>

                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-lg-right">
                            <a href="{{ route('user.shop.export_product') }}"
                                class="btn btn-danger waves-effect waves-light mb-2 mr-2" title="Export sales table" ><i
                                    class="mdi mdi-printer mr-1"></i> @lang('general.Export')</a>
                            <button type="button" onclick="print()"title="Print sales table" 
                                class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
                        </div>
                    </div>

                </form>

                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">@lang('general.Sales Invoice')</h4>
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
                                        <th>@lang('general.Times Sold')</th>
                                        <th>@lang('general.Quantity Sold')</th>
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
                                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ App\Helpers\CurrencyConverter::convert($sale->amount )}}</td>                       </tr>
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
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            var printContents = $('#layout').html();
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
