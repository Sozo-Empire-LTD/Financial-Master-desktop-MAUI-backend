@extends('layout.vendor')
@section('section')
    <x-bread stitle="Report" route="user.shop.categories.index" :title="$title" />

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-6">
                            <form action="" class="d-flex justify-content-start flex-sm-nowrap">
                                <div class="form-group mx-sm-3 mb-2">
                                    <input type="date" name="date" value="{{ $date }}" id="basic-datepicker"
                                        class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                                <div class="input-group mx-sm-2 mb-2">
                                    <select class="selectpicker show-tick border border-4 rounded" multiple
                                        data-style="btn-white text-dark" data-live-search="true" data-witdth="50px"
                                        data-live-search-placeholder="Search" name="business[]" value="[4,1]"
                                        id="business" class="form-control">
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
                                <button class="btn btn-success waves-effect align-items-center waves-light form-control"
                                    style="width: 10%;">@lang('general.Get')</button>
                            </form>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-lg-right">
                                <a href="{{ route('user.shop.export_product') }}" title="Export valuation report"
                                    class="btn btn-danger waves-effect waves-light mb-2 mr-2"><i
                                        class="mdi mdi-printer mr-1"></i> @lang('general.Export')</a>
                                <button type="button" onclick="print()"title="Print valuation report"
                                    class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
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
                                <?php $totalQuantity = 0;
                                $totalQuantitySoled = 0;
                                $totalQuantityPurchased = 0;
                                $totalQuantityDefected = 0;
                                $totalvaluation = 0;
                                $totalSellingvaluation = 0;
                                $totalSales = 0;
                                $totalPurchases = 0;
                                $totalDefects = 0;
                                $i = 1;
                                ?>

                                @foreach ($products as $k => $product)
                                    <?php
                                    $sales = ['quantity' => 0, 'price' => 0];
                                    $purchase = ['quantity' => 0, 'price' => 0];
                                    $defect = ['quantity' => 0, 'price' => 0];
                                    $cp = 0;
                                    $sp = 0;
                                    $quantity = 0;
                                    $totalPQuantity = 0;
                                    $loss = 0;
                                    $profit = 0;
                                    $sales = (object) $sales;
                                    $purchase = (object) $purchase;
                                    $defect = (object) $defect;
                                    $ids = collect(explode(',', $product->ids));
                                    $ids = $ids->unique()->all();
                                    foreach ($ids as $id) {
                                        $product = \App\Product::find($id);
                                    
                                        $cpP = $product->cp();
                                        $spP = $product->sp();
                                        $quantityP = $product->C_quantity();
                                        $cp += $cpP;
                                        $sp += $spP;
                                        $quantity += $quantityP;
                                    
                                        $salesW = $product->total_sales_valuation($date);
                                        $sales->quantity += $salesW->quantity;
                                        $sales->price += $salesW->price;
                                    
                                        $purchaseW = $product->total_purchases_valuation($date);
                                        $purchase->quantity += $purchaseW->quantity;
                                        $purchase->price += $purchaseW->price;
                                    
                                        $defectW = $product->total_defects($date);
                                        $defect->quantity += $defectW->quantity;
                                        $defect->price += $defectW->price;
                                    }
                                    $totalSales = 0;
                                    $totalPurchases = 0;
                                    $totalDefects = 0;
                                    
                                    \Illuminate\Support\Facades\Log::debug('$quantity');
                                    \Illuminate\Support\Facades\Log::debug($quantity);
                                    ?>

                                    @if (($sales->quantity > 0 || $purchase->quantity > 0 || $defect->quantity > 0) && $quantity > 0)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ App\Helpers\CurrencyConverter::convert($cp) }}</td>
                                            <td>{{ App\Helpers\CurrencyConverter::convert($sp) }}</td>
                                            <td>{{ $quantity }}</td>
                                            <td><b>{{ $sales->quantity }}</td>
                                            <td><b>{{ $purchase->quantity }}</td>
                                            <td><b>{{ $defect->quantity }}</td>
                                            <td><b>{{ App\Helpers\CurrencyConverter::convert($cp * $quantity) }}</td>
                                            <td><b>{{ App\Helpers\CurrencyConverter::convert($sp * $quantity) }}</td>
                                        </tr>

                                        <?php
                                        $totalQuantity += $quantity;
                                        $totalQuantitySoled += $sales->quantity;
                                        $totalQuantityPurchased += $purchase->quantity;
                                        $totalQuantityDefected += $defect->quantity;
                                        $totalvaluation += $cp * $quantity;
                                        $totalSellingvaluation += $sp * $quantity;
                                        ?>
                                    @endif
                                @endforeach

                                <tr>
                                    <td colspan="4"><b>@lang('general.Total')</b></td>
                                    <td><b>{{ $totalQuantity }}</b></td>
                                    <td><b>{{ $totalQuantitySoled }}</td>
                                    <td><b>{{ $totalQuantityPurchased }}</td>
                                    <td><b>{{ $totalQuantityDefected }}</td>
                                    <td><b>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                            {{ App\Helpers\CurrencyConverter::convert($totalvaluation) }}</td>
                                    <td><b>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                            {{ App\Helpers\CurrencyConverter::convert($totalSellingvaluation) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection

@section('style')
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
                '                            <p><b>Printed Date: {{ \Carbon\Carbon::now()->format('d M Y') }}</b></p>' +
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
            w.document.write('<h2 class="mt-4">Valuation Report</h2>');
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
