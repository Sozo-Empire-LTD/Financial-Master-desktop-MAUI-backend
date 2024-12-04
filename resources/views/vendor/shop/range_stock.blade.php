@extends('layout.vendor')

<link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title" />
    <div class="repcontainer">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('user.shop.stock_range') }}" class="form-row">
                        <div class="form-group col-lg-8">
                            <div class="input-group">
                                <input type="date" name="start" value="{{ $start }}" id="basic-datepicker" class="form-control m-1" placeholder="yyyy-mm-dd">
                                <span class="input-group-addon m-1 d-flex align-items-center justify-content-center">To</span>
                                <input type="date" name="end" value="{{ $end }}" id="basic-datepicker" class="form-control m-1" placeholder="yyyy-mm-dd">

                                <div class="m-1">
                                    <select name="business[]" id="business" class="form-control selectpicker show-tick border border-4 rounded" multiple data-style="btn-white text-dark" data-width="100%">
                                    @foreach (\Auth::user()->business()->get() as $businessOption)
                                            @if ($businessOption->business_type == 2)
                                                <option value="{{ $businessOption->id }}" {{ in_array($businessOption->id, $business) ? 'selected' : '' }}>
                                                    {{ $businessOption->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <button class="btn btn-success waves-effect waves-light m-1">@lang('general.Get')</button>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-right m-1">
                            <a href="{{ route('user.shop.export_product') }}" class="btn btn-danger waves-effect waves-light mb-2 mr-2" title="Export date range reports">
                                <i class="mdi mdi-printer mr-1"></i> @lang('general.Export')
                            </a>
                            <button type="button" onclick="print()" class="btn btn-light waves-effect mb-2" title="Print date range reports">@lang('general.Print')</button>
                        </div>
                    </form>

                    <div id="layout" class="table-responsive">
                        <table class="table table-centered mb-0">
                           
                            <thead class="thead-light">
                                <tr class="ptexthead">
                                    <th>#</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>Average Cost Price</th>
                                    <th>Average Selling Price</th>
                                    <th>@lang('general.Quantity Available')</th>
                                    <th>@lang('general.Transfer In')</th>
                                    <th>Quantity Sold</th>
                                    <th>Quantity Purchased</th>
                                    <th>Quantity Defected</th>
                                    <th>@lang('general.Transfer Out')</th>
                                    <th>@lang('general.Profit') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                    <th>@lang('general.Loss') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                </tr>
                            </thead>
                            <tbody class="ptext">
                                @php 
                                    $i = 1; 
                                    $startingIndex = ($products->currentPage() - 1) * $products->perPage();
                                @endphp
                                @foreach ($products as $k => $product)
                                    <tr>
                                        <td>{{ $startingIndex + $k + 1 }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ round($product->average_cp, 2) }}</td>
                                        <td>{{ round($product->average_sp, 2) }}</td>
                                        <td>{{ $product->quantity_available }}</td>
                                        <td>{{ $product->transferIn }}</td>
                                        <td>{{ $product->quantity_sold }}</td>
                                        <td>{{ $product->quantity_purchased }}</td>
                                        <td>{{ $product->quantity_defected }}</td>

                                        <td>{{ $product->transferOut }}</td>

                                        <td>{{ round($product->profit, 2) }}</td>
                                        <td>{{ round($product->loss, 2) }}</td>
                                        <!-- <td><b>{{  $product->quantity_sold }}</b><div>{{ $product->quantity_sold}}</div></td> -->
                                    </tr>
                                @endforeach

                                <tr>
                                    <td colspan="4"><b>@lang('general.Page Total')</b></td>
                                    <td><b>{{ $totals['quantity'] }}</b></td>
                                    <td><b>{{ $totals['transfer_in'] }}</b></td>
                                    <td><b>{{ $totals['sold'] }}</b></td>
                                    <td><b>{{ $totals['purchased'] }}</b></td>
                                    <td><b>{{ $totals['defected'] }}</b></td>
                                    <td><b>{{ $totals['transfer_out'] }}</b></td>
                                    <td><b>{{ round($totals['profit'], 2) }}</b></td>
                                    <td><b>{{ round($totals['loss'], 2) }}</b></td>
                                   
                                </tr>
                                <tr>
                                    <td colspan="4"><b>@lang('general.Overall Total')</b></td>
                                    <td><b>{{ $overallTotals['quantity'] }}</b></td>
                                    <td><b>{{ $overallTotals['transfer_in'] }}</b></td>
                                    <td><b>{{ $overallTotals['sold'] }}</b></td>
                                    <td><b>{{ $overallTotals['purchased'] }}</b></td>
                                    <td><b>{{ $overallTotals['defected'] }}</b></td>
                                    <td><b>{{ $overallTotals['transfer_out'] }}</b></td>
                                    <td><b>{{ round($overallTotals['profit'], 2) }}</b></td>
                                    <td><b>{{ round($overallTotals['loss'], 2) }}</b></td>
                                   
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
