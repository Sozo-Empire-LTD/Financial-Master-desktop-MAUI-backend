@extends('layout.vendor')

@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title" />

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
                                    <select class="form-control selectpicker show-tick border border-4 rounded" multiple data-style="btn-white text-dark" data-width="100%" name="sort" id="status-select">
                                        @foreach (['name', 'quantity', 'sold', 'purchase'] as $sortOption)
                                            <option value="{{ $sortOption }}" {{ $sort == $sortOption ? 'selected' : '' }}>
                                                @lang( ucfirst($sortOption))
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="m-1">
                                    <select name="business[]" id="business" class="form-control selectpicker show-tick border border-4 rounded" multiple data-style="btn-white text-dark" data-width="100%">
                                        @foreach (\Auth::user()->business()->where('business_type', 2)->get() as $business)
                                            <option value="{{ $business->id }}">{{ $business->name }}</option>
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
                                <tr>
                                    <th>#</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>@lang('general.Average Cost')</th>
                                    <th>@lang('general.Quantity Available')</th>
                                    <th>@lang('general.Transfer In')</th>
                                    <th>@lang('general.Sold')</th>
                                    <th>@lang('general.Purchased')</th>
                                    <th>@lang('general.Defect')</th>
                                    <th>@lang('general.Transfer Out')</th>
                                    <th>@lang('general.Profit') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                    <th>@lang('general.Loss') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totals = [
                                        'quantity' => 0,
                                        'sold' => 0,
                                        'purchased' => 0,
                                        'defected' => 0,
                                        'transferIn' => ['quantity' => 0, 'price' => 0],
                                        'transferOut' => ['quantity' => 0, 'price' => 0],
                                        'sales' => 0,
                                        'purchases' => 0,
                                        'defects' => 0,
                                        'profit' => 0,
                                        'loss' => 0,
                                    ];
                                    $i = 1;
                                @endphp

                                @foreach ($products as $product)
                                    @php
                                        $sales = (object) ['quantity' => 0, 'price' => 0];
                                        $defect = (object) ['quantity' => 0, 'price' => 0];
                                        $transfer_in = (object) ['quantity' => 0, 'price' => 0];
                                        $transfer_out = (object) ['quantity' => 0, 'price' => 0];
                                        $purchase = (object) ['quantity' => 0, 'price' => 0]; // Initialize the purchase object
                                        $totalPQuantity = 0;
                                        $profit = 0;

                                        foreach (collect(explode(',', $product->ids))->unique() as $id) {
                                            $productInstance = \App\Product::find($id);
                                            if ($productInstance) {
                                                $salesW = $productInstance->total_sales_range($start, $end);
                                                $sales->quantity += $salesW->quantity;
                                                $sales->price += $salesW->price;

                                                $defectW = $productInstance->total_defects_range($start, $end);
                                                $defect->quantity += $defectW->quantity;
                                                $defect->price += $defectW->price;

                                                $purchaseW = $productInstance->total_purchases_range($start, $end); // Ensure you have a method to get purchases
                                                $purchase->quantity += $purchaseW->quantity;
                                                $purchase->price += $purchaseW->price;

                                                $profit += getRangeProfit($start, $end, $productInstance);
                                                $totalPQuantity += $productInstance->C_quantityDatedRange($start, $end);
                                            }
                                        }

                                        $loss = max(0, -$profit);
                                        $profit = max(0, $profit);
                                        $totals['loss'] += $loss;
                                        $totals['profit'] += $profit;
                                    @endphp

                                    @if ($sales->quantity > 0)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ App\Helpers\CurrencyConverter::convert($product->price) }}</td>
                                            <td>{{ $totalPQuantity }}</td>
                                            <td><b>{{ $transfer_in->quantity }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($transfer_in->price), 2) }}</div></td>
                                            <td><b>{{ $sales->quantity }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($sales->price), 2) }}</div></td>
                                            <td><b>{{ $purchase->quantity }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($purchase->price), 2) }}</div></td>
                                            <td><b>{{ $defect->quantity }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($defect->price), 2) }}</div></td>
                                            <td><b>{{ $transfer_out->quantity }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($transfer_out->price), 2) }}</div></td>
                                            <td>{{ round(App\Helpers\CurrencyConverter::convert($profit), 2) }}</td>
                                            <td>{{ round(App\Helpers\CurrencyConverter::convert($loss), 2) }}</td>
                                        </tr>

                                        @php
                                            $totals['quantity'] += $totalPQuantity;
                                            $totals['sold'] += $sales->quantity;
                                            $totals['transferIn']['quantity'] += $transfer_in->quantity;
                                            $totals['transferIn']['price'] += $transfer_in->price;
                                            $totals['transferOut']['quantity'] += $transfer_out->quantity;
                                            $totals['transferOut']['price'] += $transfer_out->price;
                                            $totals['purchased'] += $purchase->quantity;
                                            $totals['defected'] += $defect->quantity;
                                            $totals['sales'] += $sales->price;
                                            $totals['purchases'] += $purchase->price;
                                            $totals['defects'] += $defect->price;
                                        @endphp
                                    @endif
                                @endforeach

                                <tr>
                                    <td colspan="3"><b>@lang('general.Total')</b></td>
                                    <td><b>{{ $totals['quantity'] }}</b></td>
                                    <td><b>{{ $totals['transferIn']['quantity'] }}</b><div>{{ App\Helpers\CurrencyConverter::convert(round($totals['transferIn']['price']), 2) }}</div></td>
                                    <td><b>{{ $totals['sold'] }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($totals['sales']), 2) }}</div></td>
                                    <td><b>{{ $totals['purchased'] }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($totals['purchases']), 2) }}</div></td>
                                    <td><b>{{ $totals['defected'] }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($totals['defects']), 2) }}</div></td>
                                    <td><b>{{ $totals['transferOut']['quantity'] }}</b><div>{{ round(App\Helpers\CurrencyConverter::convert($totals['transferOut']['price']), 2) }}</div></td>
                                    <td><b>{{ round(App\Helpers\CurrencyConverter::convert($totals['profit']), 2) }}</b></td>
                                    <td><b>{{ round(App\Helpers\CurrencyConverter::convert($totals['loss']), 2) }}</b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
