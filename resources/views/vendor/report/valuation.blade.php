@extends('layout.vendor')
<link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
@section('section')
    <x-bread stitle="Report" route="user.shop.categories.index" :title="$title" />
    <div class="repcontainer">

    <div class="row">
        <div class="card">
            <div class="card">
                <div class="card-body">
                         @php
                            $businessIds = request()->get('business', [get_b()]);
                            $busin = \App\Business::find(get_b());
                            $totalz = getValuationTotals($businessIds); 
                        @endphp
               
                        <div class="row d-flex">

                            <div class="col-md-6">
                                <div class="widget-rounded-circle card-box">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                                                <i class="{{\App\Helpers\CurrencyConverter::getCurrencyIcon($busin->business_currency)}} font-22 avatar-title text-success"></i>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-right">
                                                <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup">{{ round($totalz['valuation_cost'], 2) }}</span></h3>
                                                <p class="text-muted mb-1 ptext text-truncate">Total Valuation By Cost Price</p>
                                            </div>
                                        </div>
                                    </div> <!-- end row-->
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->

                            <div class="col-md-6">
                                <div class="widget-rounded-circle card-box">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                                                <i class="{{\App\Helpers\CurrencyConverter::getCurrencyIcon($busin->business_currency)}} font-22 avatar-title text-success"></i>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-right">
                                                <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup">{{ round($totalz['valuation_selling'], 2) }}</span></h3>
                                                <p class="text-muted mb-1 ptext text-truncate">Total Valuation By Selling Price</p>
                                            </div>
                                        </div>
                                    </div> <!-- end row-->
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->

                        </div> <!-- end row -->

            
                    <div class="row mb-2">
                        <div class="col-lg-6">
                            <form action="" class="dprmobile d-flex justify-content-start flex-sm-nowrap">
                                <div class="form-group mx-sm-3 mb-2">
                                    <input type="date" name="date" value="{{ $date }}" id="basic-datepicker"
                                        class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                                <div style="width: 50%;" class="input-group mx-sm-2 mb-2">
                                    <select class="selectpicker show-tick border border-4 rounded" multiple
                                        data-style="btn-white text-dark" data-live-search="true" name="business[]" id="business"
                                        class="form-control">
                                        @foreach (\Auth::user()->business()->get() as $businessOption)
                                            @if ($businessOption->business_type == 2)
                                                <option value="{{ $businessOption->id }}" {{ in_array($businessOption->id, $business) ? 'selected' : '' }}>
                                                    {{ $businessOption->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <button class="btn btn-success waves-effect align-items-center waves-light form-control"
                                    style="width: 50%;">@lang('general.Get')</button>
                            </form>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-lg-right">
                                <a href="{{ route('user.shop.export_product') }}" title="Export valuation report"
                                    class="btn btn-danger waves-effect waves-light mb-2 mr-2"><i
                                        class="mdi mdi-printer mr-1"></i> @lang('general.Export')</a>
                                <button type="button" onclick="print()" title="Print valuation report"
                                    class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
                            </div>
                        </div>
                    </div>

                    <div id="layout" class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr class="ptexthead">
                                    <th>#</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>Average Cost Price</th>
                                    <th>Average Selling Price</th>
                                    <th>@lang('general.Quantity Available')</th>
                                    <th>Quantity Sold / Transferred</th>
                                    <th>Quantity Purchased</th>
                                    <th>Quantity Defected</th>
                                    <th>Valuation by Cost Price</th>
                                    <th>Valuation by Selling Price</th>
                                </tr>
                            </thead>
                            <tbody>
                            @php
                               
                                $startingIndex = ($products->currentPage() - 1) * $products->perPage();
                            @endphp

                                @foreach ($products as $k => $product)
                                    <tr class="ptext">
                                        <td>{{ $startingIndex + $k + 1 }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ round($product->average_cp, 2) }}</td>
                                        <td>{{ round($product->average_sp, 2) }}</td>
                                        <td>{{ $product->quantity_available }}</td>
                                        <td>{{ $product->quantity_sold }}</td>
                                        <td>{{ $product->quantity_purchased }}</td>
                                        <td>{{ $product->quantity_defected }}</td>
                                        <td>{{ round($product->valuation_cost, 2) }}</td>
                                        <td>{{ round($product->valuation_selling, 2) }}</td>
                                    </tr>
                                @endforeach

                                <tr class="ptexthead">
                                    <td colspan="4"><b>@lang('general.Page Total')</b></td>
                                    <td><b>{{ $totals['quantity'] }}</b></td>
                                    <td><b>{{ $totals['sold'] }}</b></td>
                                    <td><b>{{ $totals['purchased'] }}</b></td>
                                    <td><b>{{ $totals['defected'] }}</b></td>
                                    <td><b>{{ round($totals['valuation'], 2) }}</b></td>
                                    <td><b>{{ round($totals['selling_valuation'], 2) }}</b></td>
                                </tr>
                                <tr>
                                    <td colspan="4"><b>@lang('general.Overall Total')</b></td>
                                    <td><b>{{ $overallTotals['quantity'] }}</b></td>
                                    <td><b>{{ $overallTotals['sold'] }}</b></td>
                                    <td><b>{{ $overallTotals['purchased'] }}</b></td>
                                    <td><b>{{ $overallTotals['defected'] }}</b></td>
                                    <td><b>{{ round($overallTotals['valuation'], 2) }}</b></td>
                                    <td><b>{{ round($overallTotals['selling_valuation'], 2) }}</b></td>
                                </tr>
                            </tbody>
                        </table>
                        
                    </div>
                </div>
            </div>
            {{ $products->links('vendor.pagination.default') }}

        </div>
    </div>
    </div>
@endsection

@section('script')
    <script>
        let business_ids = {!! json_encode($business) !!};
        $("#business").val(business_ids);

        function print() {
            var printContents = $('#layout').html();
            var copyrightText = '<div class="d-flex justify-content-center" style="font-size: 15px;">Printed From FinancialMaster &copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved</div>';

            var w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url("/assets/css/bootstrap.min.css") }}" />');
            w.document.write('<link rel="stylesheet" href="{{ url("/assets/css/app.min.css") }}" />');
            w.document.write('</head><body>');
            w.document.write(printContents);
            w.document.write(copyrightText);
            w.document.write('</body></html>');
            w.document.close();
            w.focus();
            w.onload = function() {
                w.print();
                w.close();
            };
        }
    </script>
@endsection
