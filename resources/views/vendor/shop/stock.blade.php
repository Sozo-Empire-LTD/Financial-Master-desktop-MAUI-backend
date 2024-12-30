@extends('layout.vendor')
<link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title" />
    <div class="repcontainer">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-9">
                            <form action="{{ route('user.shop.stock') }}" class="dprmobile d-flex justify-content-start flex-sm-nowrap">
                                    <div class="dropdown forth form-group m-2 ">
                                        <button class="btn btn-outline-danger  " id="resultCount"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu w-25 " aria-labelledby="resultCount">
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.stock', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.stock', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.stock', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.stock', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                        </div>
                                    </div>
                                <div class="form-group m-2">
                                    <input type="date" name="date" value="{{ $date }}" id="basic-datepicker"
                                        class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                                <div class="form-group m-2">
                                    <select name="business[]" value="[4,1]" id="business"
                                        class="form-control  selectpicker show-tick border border-4 rounded" multiple
                                        data-style="btn-white text-dark" data-width="100%" class="mr-0 ml-5">
                                        @php
                                            $business_ids = $business;
                                        @endphp
                                        @foreach (\Auth::user()->business()->get() as $business)
                                            @if ($business->business_type == 2)
                                                <option value="{{ $business->id }}">{{ $business->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group m-2">
                                    <select class="form-control selectpicker show-tick border border-4 rounded" multiple
                                        data-style="btn-white text-dark" data-width="100%" class="mr-0 ml-5" name="sort"
                                        id="status-select">
                                        <option {{ $sort == 'name' ? 'selected' : '' }} value="name">@lang('general.Name')
                                        </option>
                                        <option {{ $sort == 'quantity' ? 'selected' : '' }} value="quantity">
                                            @lang('vendor/range_stock.Quantity Available')
                                        </option>
                                        <option {{ $sort == 'sold' ? 'selected' : '' }} value="sold">@lang('vendor/range_stock.Quantity Sold/ T.Out')
                                        </option>
                                        <option {{ $sort == 'purchase' ? 'selected' : '' }} value="purchase">
                                            @lang('vendor/range_stock.Quantity Purchased/T.In')
                                        </option>
                                    </select>
                                </div>

                                <button
                                    class="btn btn-success waves-effect m-2 text-nowrap waves-light">@lang('general.Get')</button>

                            </form>
                        </div>
                        <div class="col-lg-3">
                            <div class="text-lg-right m-2">
                                <a href="{{ route('user.shop.export_product') }}" title="Export Daily profit reports"
                                    class="btn btn-danger waves-effect waves-light mb-2 mr-2"><i
                                        class="mdi mdi-printer mr-1"></i> @lang('general.Export')</a>
                                        <a href="{{ route('print.stock.report', [
                                                    'date' => $date,
                                                    'business' => $business_ids,
                                                    'sort' => $sort,          
                                                    'q' => $search['q']       
                                                ]) }}" 
                                                class="btn mb-2 btn-primary">
                                                    Print Report
                                                </a>





                            </div>
                        </div>
                    </div>

                    <div id="layout" class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr class="ptexthead">
                                    <th>#</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>@lang('general.Average Cost')</th>
                                    <th>@lang('general.Quantity Available')</th>

                                    <th>@lang('general.Sold')</th>
                                    <!-- <th>@lang('general.Transfer In')</th> -->
                                    <th>@lang('general.Purchased')</th>
                                    <!-- <th>@lang('general.Transfer Out')</th> -->
                                    <th>@lang('general.Defect')</th>

                                    <th>@lang('general.Profit') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                    <th>@lang('general.Loss') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                </tr>
                            </thead>
                            <tbody class="ptext">
                                <?php $totalQuantity = 0;
                                $totalQuantitySoled = 0;
                                $totalQuantityPurchased = 0;
                                $totalQuantityDefected = 0;

                                $totalTransferInQ = 0;
                                $totalTransferInP = 0;
                                $totalTransferOutQ = 0;
                                $totalTransferOutP = 0;

                                $totalSales = 0;
                                $totalPurchases = 0;
                                $totalDefects = 0;
                                $totalProfit = 0;
                                $totalLoss = 0;
                                $i = 0;
                                ?>

                                @foreach ($products as $k => $product)
                                    <?php
                                    $sales = ['quantity' => 0, 'price' => 0];
                                    $purchase = ['quantity' => 0, 'price' => 0];
                                    $defect = ['quantity' => 0, 'price' => 0];
                                    $totalPQuantity = 0;
                                    $loss = 0;
                                    $profit = 0;
                                    $sales = (object) $sales;
                                    $purchase = (object) $purchase;
                                    $defect = (object) $defect;
                                    $transfer_in = (object) ['quantity' => 0, 'price' => 0];
                                    $transfer_out = (object) ['quantity' => 0, 'price' => 0];

                                    $ids = collect(explode(',', $product->ids));
                                    $ids = $ids->unique()->all();

                                    foreach ($ids as $id) {
                                        $productForLoop = \App\Product::find($id);
                                        $salesW = $productForLoop->t_sales($date);
                                        $sales->quantity += $salesW->quantity;
                                        $sales->price += $salesW->price;

                                        $defectW = $productForLoop->t_defect($date);
                                        $defect->quantity += $defectW->quantity;
                                        $defect->price += $defectW->price;

                                        // $profit += getProfit2($date, $productForLoop);
                                        $profit += $sales->price - ($purchase->price + $defect->price) ;
                                        $totalPQuantity += $productForLoop->C_quantityDated($date);
                                    }

                                    if ($profit < 0) {
                                        $loss = -$profit;
                                        $totalLoss += -$profit;
                                        $profit = 0;
                                    } else {
                                        $totalProfit += $profit;
                                    }
                                    ?>

                                    @if ($sales->quantity > 0)
                                        <tr>
                                            <td>{{ $k + 1 }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($product->price))}}</td>
                                            <td>{{ $totalPQuantity }}</td>
                                            <td><b>{{ $sales->quantity }}</b>
                                                <div>{{ format_number(App\Helpers\CurrencyConverter::convert($sales->price), 2) }}
                                                </div>
                                            </td>
                                            <!-- <td><b>{{ $transfer_in->quantity }}</b> <div>{{ round($transfer_in->price, 2) }}</div></td> -->
                                            <td><b>{{ $purchase->quantity }}</b>
                                                <div>
                                                    {{ format_number(App\Helpers\CurrencyConverter::convert($purchase->price), 2) }}
                                                </div>
                                            </td>
                                            <!-- <td><b>{{ $transfer_out->quantity }}</b> <div>{{ round($transfer_out->price, 2) }}</div></td> -->
                                            <td><b>{{ $defect->quantity }}</b>
                                                <div>{{ format_number(App\Helpers\CurrencyConverter::convert($defect->price), 2) }}
                                                </div>
                                            </td>
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($profit), 2) }}</td>
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($loss), 2) }}</td>
                                        </tr>
                                  
                                        <?php
                                        $totalQuantity += $totalPQuantity;
                                        $totalQuantitySoled += $sales->quantity;
                                        // $totalTransferInQ += $transfer_in->quantity;
                                        // $totalTransferInP += $transfer_in->price;
                                        // $totalTransferOutQ += $transfer_out->quantity;
                                        // $totalTransferOutP += $transfer_out->price;

                                        $totalQuantityPurchased += $purchase->quantity;
                                        $totalQuantityDefected += $defect->quantity;
                                        $totalSales += $sales->price;
                                        $totalPurchases += $purchase->price;
                                        $totalDefects += $defect->price;
                                        ?>
                                    @endif
                                @endforeach


                                <tr>
                                    <td colspan="3"><b>@lang('general.Total')</b></td>
                                    <td><b>{{ $totalQuantity }}</b></td>
                                    <td><b>{{ $totalQuantitySoled }}</b>
                                        <div> {{ format_number(App\Helpers\CurrencyConverter::convert($totalSales), 2) }}</div>
                                    </td>

                                    <!-- <td><b>{{ $totalTransferInQ }}</b> <div> {{ round($totalTransferInP, 2) }}</div></td> -->
                                    <td><b>{{ $totalQuantityPurchased }}</b>
                                        <div> {{ format_number(App\Helpers\CurrencyConverter::convert($totalPurchases), 2) }}</div>
                                    </td>

                                    <!-- <td><b>{{ $totalTransferOutQ }}</b> <div> {{ round($totalTransferOutP, 2) }}</div></td> -->
                                    <td><b>{{ $totalQuantityDefected }}</b>
                                        <div> {{ format_number(App\Helpers\CurrencyConverter::convert($totalDefects), 2) }}</div>
                                    </td>
                                    <td><b>{{ format_number(App\Helpers\CurrencyConverter::convert($totalProfit), 2) }}</b></td>
                                    <td> <b>{{format_number(App\Helpers\CurrencyConverter::convert($totalLoss), 2) }}</b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    </div>
    <!-- end row -->
@endsection


@section('script')
    <script>
        let business_ids = {!! json_encode($business_ids) !!};
        console.log(business_ids);
        $("#business").val(business_ids);

        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            w.document.write('<div><img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35"></div>')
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
                '                            <p><b>Shop Name: {{ \App\Business::find(get_b())->name }}</b></p>' +
                '                            <p><b>Shop Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                '                            <p><b>Shop Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                '                            <p><b>Trans Date: {{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p>' +

                '                        </div>' +
                '' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{ route('image.render', \App\Business::find(get_b())->logo) }}" onerror="this.onerror=null; this.src=\'{{ url('/assets/images/avatar.png') }}\'"  height="120">' +
                '                        </div>' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                    </div><!-- end col -->' +
                '                </div>')
            w.document.write('<h2 class="mt-4">Product Report</h2>');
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
