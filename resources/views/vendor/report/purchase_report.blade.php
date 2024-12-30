@extends('layout.vendor')
<link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title" />
    <div class="repcontainer">
    <div class="row">
        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-4">
                        <div class="avatar-lg rounded-circle bg-soft-success border-success border">


                            @switch(App\Helpers\CurrencyConverter::getCurrencyCode())
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-success"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-success"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-success"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-success"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-success"></i>
                            @endswitch
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark ptexthead1 mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup">
                                    {{ round(App\Helpers\CurrencyConverter::convert($value1), 2) }}</span></h3>
                            <p class="text-muted mb-1 ptexthead text-truncate">Today's Purchase</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->
        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-4">
                        <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                            @switch(App\Helpers\CurrencyConverter::getCurrencyCode())
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-primary"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-primary"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-primary"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                            @endswitch
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark ptexthead1 mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup">{{ round(App\Helpers\CurrencyConverter::convert($value2), 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 ptexthead text-truncate">This Week Purchase</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->
        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-4">
                        <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                            @switch(App\Helpers\CurrencyConverter::getCurrencyCode())
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-warning"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-warning"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-warning"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-warning"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-warning"></i>
                            @endswitch
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark ptexthead1 mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup"> {{ App\Helpers\CurrencyConverter::convert($value3) }}</span>
                            </h3>
                            <p class="text-muted mb-1 ptexthead text-truncate">This Month Purchase</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-9">
                            <form class="form-row">
                                <div class="form-group col-md-12">
                                <div class="dropdown col-lg-3">
                                    <button class="btn btn-outline-danger" id="resultCount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $search['limit'] ?: 20 }} <i class="ml-2 fa fa-angle-down"></i>
                                    </button>
                                    <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                        @foreach ([10, 20, 50, 100] as $limit)
                                            <a class="dropdown-item"
                                                href="{{ route('user.purchase_report', array_merge($search, ['limit' => $limit])) }}">
                                                {{ $limit }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>

                                    <div class="input-group">
                                        
                                        <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                            class="form-control m-2 rounded" data-date-format="dd/mm/yyyy" name="from">
                                        <span
                                            class="d-flex align-items-center justify-content-center input-group-addon m-2 p-2 rounded h-100 ">To</span>
                                        <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                            class="form-control m-2 rounded" data-date-format="dd/mm/yyyy" name="to">

                                        <div class="col-md-3">
                                            <div class="flexmaxwidth form-group">
                                                <select class="selectpicker show-tick border border-4 mt-2 rounded"
                                                    data-style="btn-white text-dark" data-live-search="true" multiple
                                                    date-width='100px' data-live-search-placeholder="Search"
                                                    name="business[]" value="[4,1]" id="business">
                                                    @php
                                                        $business_ids = $business;
                                                    @endphp
                                                    @foreach (\Auth::user()->business()->get() as $business)
                                                        @if ($business->business_type == 2)
                                                            <option value="{{ $business->id }}">{{ $business->name }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <button type="submit"
                                            class="btn btn-success flexmaxwidth waves-effect mt-2 waves-light rounded h-100">@lang('general.Apply Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-3">
                            <div class="text-lg-right">
                                <a href="{{ route('print.purchase.report', [
                                    'from' => $search['from'], 
                                    'to' => $search['to'], 
                                    'business' => $business_ids
                                ]) }}" 
                                class="btn mt-2 btn-primary">
                                    Print Report
                                </a>
                            </div>
                        </div>
                    </div>
                    <div id="layout" class="table-responsive">
                        <table id="datatable-buttons" class="table md-5 table-striped dt-responsive nowrap">
                            <thead>
                                <tr class="ptexthead">
                                   
                                    <th>@lang('general.SN')</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>@lang('general.Quantity Purchased')</th>
                                    <th>@lang('general.Average Purchase Price')</th>
                                    <th class="text-right">@lang('general.Total')</th>
                                </tr>
                              
                            </thead>
                            <tbody class="ptext">
                                @php
                                    $total = 0;
                                    $overalltotal = 0;
                                    $i = 0;
                                @endphp
                                
                                @foreach ($unpaginatedproducts ?? '' as $k => $product)
                                    @php
                                        $product_ids = explode(',', $product->ids);
                                        $purchase = (object) ['quantity' => 0, 'total' => 0];

                                        logger($products);

                                        foreach ($product_ids as $id) {
                                            $purchases = purchase($id, $search['from'], $search['to'], $business_ids);
                                            $purchase->quantity += $purchases->quantity;
                                            $purchase->total += $purchases->total;
                                        }

                                        $overalltotal += $purchase->total;
                                    @endphp
                                @endforeach

                                @foreach ($products ?? '' as $k => $product)
                                    @php
                                        $product_ids = explode(',', $product->ids);
                                        $purchase = (object) ['quantity' => 0, 'total' => 0];

                                        logger($products);

                                        foreach ($product_ids as $id) {
                                            $purchases = purchase($id, $search['from'], $search['to'], $business_ids);
                                            $purchase->quantity += $purchases->quantity;
                                            $purchase->total += $purchases->total;
                                        }

                                        $total += $purchase->total;
                                    @endphp
                                    @if ($purchase->quantity > 0)
                                        @php
                                            $i++;
                                            $averagePrice = $purchase->quantity > 0 ? $purchase->total / $purchase->quantity : 0;
                                        @endphp
                                        <tr>
                                            {{ logger($products ?? '') }}
                                            <td>{{ $k + 1 }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $purchase->quantity }}</td>
                                            <td>{{ format_number( App\Helpers\CurrencyConverter::convert($averagePrice, 2, '.', ''), 2) }}
                                            </td>
                                            <td class="text-right">
                                                {{ format_number(App\Helpers\CurrencyConverter::convert($purchase->total), 2) }}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach


                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>@lang('general.Page Total')</th>
                                    <th class="text-right">{{ format_number(App\Helpers\CurrencyConverter::convert($total), 2) }}
                                    </th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>@lang('general.Overall Total')</th>
                                    <th class="text-right">{{ format_number(App\Helpers\CurrencyConverter::convert($overalltotal), 2) }}
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> <!-- end card body-->
                {{ $products->links('vendor.pagination.default') }}
            </div> <!-- end card -->
            
        </div> <!-- end col -->
    </div>
    </div>
@endsection

@section('script')
    <script>
        let business_ids = {!! json_encode($business_ids) !!};
        console.log(business_ids);
        $("#business").val(business_ids);

        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div class="d-flex justify-content-center" style="font-size: 15px;">Printed From FinancialMaster &copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved</div>';


            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('<div><img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35"></div>')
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
                '                            <p><b>Shop Name: {{ \App\Business::find(get_b())->name }}</b></p>' +
                '                            <p><b>Shop Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                '                            <p><b>Shop Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                '                            <p><b>Printed Date: {{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p>' +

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
            w.document.write('<h2 class="mt-4 mb-4 d-flex justify-content-center">{{ $title }}</h2>');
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
