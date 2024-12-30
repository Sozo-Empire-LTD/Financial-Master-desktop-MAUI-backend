@extends('layout.vendor')
<link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
@section('section')
    <x-bread stitle="Report" route="user.shop.categories.index" :title="$title" />
    <div class="repcontainer hidden-scrollbar">

    <div class="row">
        <div class="col-12">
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
                                                <p class="text-muted ptexthead mb-1 ">Total Valuation By Cost Price</p>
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
                                                <p class="text-muted mb-1 ptexthead ">Total Valuation By Selling Price</p>
                                            </div>
                                        </div>
                                    </div> <!-- end row-->
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->

                            </div> <!-- end row -->

            
                    <div class="row mb-2">
                        <div class="col-lg-6">
                            
                            <form action="" class="dprmobile d-flex justify-content-start flex-sm-nowrap">
                            <div class="dropdown  col-lg-3">
                                        <button class="btn btn-outline-danger  " id="resultCount"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu w-25 " aria-labelledby="resultCount">
                                            <a class="dropdown-item"
                                                href="{{ route('user.valuation_report', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.valuation_report', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.valuation_report', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.valuation_report', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                        </div>
                                    </div>
                                    
                                <div class="form-group mx-sm-3 mb-2">
                                    <input type="date" name="date" value="{{ $date }}" id="basic-datepicker"
                                        class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                                <div style="width: 100%;" class="input-group mx-sm-2 mb-2">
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
                                        <a href="{{ route('print.valuation.report', array_merge(['business' => $businessIds, 'date' => $date])) }}" 
                                            class="btn mb-2 btn-primary">
                                                Print Report
                                            </a>


                            </div>
                        </div>
                    </div>

                    <div id="layout" class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr>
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
                                $i = ($products->currentPage() - 1) * $products->perPage() + 1;
                            @endphp

                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ format_number($product->average_cp, 2) }}</td>
                                        <td>{{ format_number($product->average_sp, 2) }}</td>
                                        <td>{{ $product->quantity_available }}</td>
                                        <td>{{ $product->quantity_sold }}</td>
                                        <td>{{ $product->quantity_purchased }}</td>
                                        <td>{{ $product->quantity_defected }}</td>
                                        <td>{{ format_number($product->valuation_cost, 2) }}</td>
                                        <td>{{ format_number($product->valuation_selling, 2) }}</td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td colspan="4"><b>@lang('general.Total')</b></td>
                                    <td><b>{{ $totals['quantity'] }}</b></td>
                                    <td><b>{{ $totals['sold'] }}</b></td>
                                    <td><b>{{ $totals['purchased'] }}</b></td>
                                    <td><b>{{ $totals['defected'] }}</b></td>
                                    <td><b>{{ format_number($totals['valuation'], 2) }}</b></td>
                                    <td><b>{{ format_number($totals['selling_valuation'], 2) }}</b></td>
                                </tr>
                            </tbody>
                        </table>
                        
                    </div>
                </div>
                {{ $products->links('vendor.pagination.default') }}
            </div>
            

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
            var w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url("/assets/css/bootstrap.min.css") }}" />');
            w.document.write('<link rel="stylesheet" href="{{ url("/assets/css/app.min.css") }}" />');
            w.document.write('</head><body>');
            w.document.write(printContents);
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