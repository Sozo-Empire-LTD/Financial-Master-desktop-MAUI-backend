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
                            <i class="{{ \App\Helpers\CurrencyConverter::getCurrencyIcon($businessa->business_currency) }} font-22 avatar-title text-success"></i>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup"> {{ round($value1, 2) }}</span>
                            </h3>
                            <p class="text-muted ptexthead mb-1 text-truncate">Today's Transfers Out</p>
                            <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup"> {{ round($value4, 2) }}</span>
                            </h3>
                            <p class="text-muted ptexthead mb-1 text-truncate">Today's Transfers In</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-4">
                        <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                            <i class="{{ \App\Helpers\CurrencyConverter::getCurrencyIcon($businessa->business_currency) }} font-22 avatar-title text-success"></i>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup"> {{ round($value2, 2) }}</span>
                            </h3>
                            <p class="text-muted ptexthead mb-1 text-truncate">This Week Transfers Out</p>
                            <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup"> {{ round($value5, 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 ptexthead text-truncate">This Week Transfers In</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-4">
                        <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                            <i class="{{ \App\Helpers\CurrencyConverter::getCurrencyIcon($businessa->business_currency) }} font-22 avatar-title text-success"></i>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup"> {{ round($value3, 2) }}</span>
                            </h3>
                            <p class="text-muted ptexthead mb-1 text-truncate">This Month Transfers Out</p>
                            <h3 class="text-dark ptexthead1 mt-1">{{$currencyCode}} <span data-plugin="counterup"> {{ round($value6, 2) }}</span>
                            </h3>
                            <p class="text-muted ptexthead mb-1 text-truncate">This Month Transfers In</p>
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
                                                    href="{{ route('user.transfers_report', array_merge($search, ['limit' => $limit])) }}">
                                                    {{ $limit }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="input-group">
                                        
                                        <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                            class="form-control m-2 rounded" name="from">
                                        <span
                                            class="d-flex
                                        align-items-center
                                        justify-content-center
                                        input-group-addon  m-2 p-2 rounded h-100">To</span>
                                        <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                            class="form-control m-2 rounded" name="to">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <select class="selectpicker show-tick border border-4 mt-2 rounded" multiple
                                                    data-style="btn-white text-dark" data-live-search="true"
                                                    date-width='100px' data-live-search-placeholder="Search"
                                                    name="business[]" value="[4,1]" id="business">
                                                    @php
                                                       
                                                        $business_ids = $businessIds;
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
                                            class="btn flexmaxwidth btn-success mt-2 waves-effect h-25 waves-light">@lang('general.Apply Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-3">
                            <div class="text-lg-right">
                            <a href="{{ route('print.transfers.report', array_merge($search, ['business' => $businessIds])) }}" 
                                class="btn mt-2 btn-primary">
                                    Print Report
                                </a>

                            </div>
                        </div>
                    </div>
                    <div id="layout" class="table-responsive">
                        <table id="datatable-buttons" class="table mb-5 table-striped dt-responsive nowrap">
                            <thead>
                                <tr class="ptexthead">
                                    <th>SN</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>@lang('general.Product Price')</th>
                                    <th>@lang('general.Transfers In')</th>
                                    <th>@lang('general.TI Total')</th>
                                    <th></th>
                                    <th>@lang('general.Transfers Out')</th>
                                    <th>@lang('general.TO Total')</th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody class="ptext">
                                @php
                                    $total = 0;
                                    $i = 0; // Custom counter for continuous numbering
                                    $total_TI = 0;
                                    $total_TO = 0;
                                    $totalQ_TI = 0;
                                    $totalQ_TO = 0;
                                    $startingIndex = ($products->currentPage() - 1) * $products->perPage();
                                @endphp
                                @foreach ($products as $k => $product)
                                    @if ($product->purchase_quantity > 0 || $product->sales_quantity > 0)
                                        @php
                                            $i++; // Increment only when the row meets the condition
                                        @endphp

                                        <tr>
                                            <td>{{ $startingIndex + $i }}</td> <!-- Use $startingIndex + $i for continuous numbering -->
                                            <td>{{ $product->name }}</td>
                                            <td>{{ format_number($product->price) }}</td>
                                            <td>{{ $product->purchase_quantity }}</td>
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($product->purchase_price)) }}</td>
                                            <td></td>
                                            <td>{{ $product->sales_quantity }}</td>
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($product->sales_price)) }}</td>
                                        </tr>
                                        @php
                                            $total_TO += $product->purchase_price;
                                            $total_TI += $product->sales_price;
                                            $totalQ_TO += $product->purchase_quantity;
                                            $totalQ_TI += $product->sales_quantity;
                                        @endphp
                                    @endif
                                @endforeach

                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th>@lang('general.Page Total')</th>
                                    <th>{{ format_number($totalQ_TO, 2) }}</th>
                                    <th>{{ format_number(App\Helpers\CurrencyConverter::convert($total_TO), 2) }}</th>
                                    <th></th>
                                    <th>{{format_number($totalQ_TI, 2) }}</th>
                                    <th>{{ format_number(App\Helpers\CurrencyConverter::convert($total_TI), 2) }}</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th>@lang('general.Overall Total')</th>
                                    <th>{{ format_number($overallTotalPurchaseQuantity, 2) }}</th>
                                    <th>{{format_number(App\Helpers\CurrencyConverter::convert($overallTotalPurchasePrice), 2) }}</th>
                                    <th></th>
                                    <th>{{ format_number($overallTotalSalesQuantity, 2) }}</th>
                                    <th>{{ format_number(App\Helpers\CurrencyConverter::convert($overallTotalSalesPrice), 2) }}</th>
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
                '                        <h4 class="m-0 d-print-none">Transfers Invoice</h4>' +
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
