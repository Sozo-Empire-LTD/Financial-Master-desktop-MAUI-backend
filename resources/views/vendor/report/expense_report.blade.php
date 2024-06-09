@extends('layout.vendor')
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title ?? ''" />

    <div class="row">

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded-circle bg-soft-danger border-danger border">
                            @php
                                $businessId = get_b();
                                $business = App\Business::find(get_b());
                                $currencyCode = $business->business_currency;
                            @endphp

                            @switch($currencyCode)
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-danger"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-danger"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-danger"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-danger"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-danger"></i>
                            @endswitch
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup">
                                    {{ App\Helpers\CurrencyConverter::convert(net_purchases(get_b())) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Purchases')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                            @php
                                $businessId = get_b();
                                $business = App\Business::find(get_b());
                                $currencyCode = $business->business_currency;
                            @endphp

                            @switch($currencyCode)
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
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup">
                                    {{ App\Helpers\CurrencyConverter::convert(net_expense(get_b())) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">Other Expenses</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded-circle bg-soft-primary border-primary border">
                            @php
                                $businessId = get_b();
                                $business = App\Business::find(get_b());
                                $currencyCode = $business->business_currency;
                            @endphp

                            @switch($currencyCode)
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
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup">
                                    {{ App\Helpers\CurrencyConverter::convert(net_purchases(get_b()) + net_expense(get_b())) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">Total Expenses</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

    </div>

    <div class="row">
        <div class="col-xl-8 order-xl-1 order-2">

            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-12">
                            <div class="text-lg-right">
                                <button type="button" onclick="print()"title="Print expense reports"
                                    class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
                            </div>
                        </div>
                    </div>
                    <div id="layout" class="table-responsive">
                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>@lang('general.Category')</th>
                                    <th>Title</th>
                                    <th>@lang('general.Actual Date')</th>
                                    <th>Registered Date</th>
                                    <th class="text-right">@lang('general.Total')</th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                @endphp

                                @foreach ($expenses as $k => $expense)
                                    @php
                                        $total += $expense->amount;
                                    @endphp
                                    <tr>
                                        <td>{{ $k + 1 }}</td>
                                        <td>{{ $expense->category->name }}</td>
                                        <td>{{ $expense->title }}</td>
                                        <td>{{ $expense->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $expense->updated_at->format('d/m/Y') }}</td>
                                        <td class="text-right">
                                            {{ App\Helpers\CurrencyConverter::convert($expense->amount) }}
                                            {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>@lang('general.Total')</th>
                                    <th class="text-right">{{ App\Helpers\CurrencyConverter::convert($total) }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div> <!-- end card body-->
                {{ $expenses->links('vendor.pagination.default') }}
            </div> <!-- end card -->



        </div> <!-- end col -->

        <div class="col-xl-4 order-xl-2 order-1">
                <div class="card-box">
                    <h4 class="header-title mb-3">@lang('general.Filters')</h4>

                    <form method="GET">
                        <div class="row">
                            <div class="col-lg-12">

                                <!-- New Select Option for Range and Period -->
                                <div class="col-lg-12">
                                        
                                        <div class="form-group m-2">
                                        <label for="example-select">Search Name</label>
                                            <div class="form-group">
                                                <input type="text" placeholder="Search by name" value="{{ $search['q'] }}"
                                                    class="form-control" name="q">
                                            </div>
                                        </div>

                                       

                                        <div class="form-group m-2">
                                            <label for="example-select">Select Category</label>
                                            <select class="selectpicker form-control show-tick border border-4 rounded"
                                                data-style="btn-white text-dark" data-live-search="true"
                                                data-live-search-placeholder="Search" name="category" id="example-select">
                                                <option selected>All Categories</option>
                                                @foreach (\App\Business::find(get_b())->x_categories as $expenseCat)
                                                    <option {{ $search['category'] == $expenseCat->id ? 'selected' : '' }}
                                                        value="{{ $expenseCat->id }}">{{ $expenseCat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- New Select Option for Range and Period -->
                                <div class="form-group m-2">
                                    <label for="date-filter-type">Date Filter Type</label>
                                    <select class="form-control" id="date-filter-type" name="date_filter_type" onchange="toggleDateFilter()">
                                        <option value="range" {{ $search['date_filter_type'] == 'range' ? 'selected' : '' }}>Range</option>
                                        <option value="period" {{ $search['date_filter_type'] == 'period' ? 'selected' : '' }}>Period</option>
                                    </select>
                                </div>

                                <!-- Range Inputs -->
                                <div id="date-range-inputs" class="form-group m-2" style="{{ $search['date_filter_type'] == 'range' ? 'display: block;' : 'display: none;' }}">
                                    <div class="input-group">
                                        <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                            class="form-control m-2" data-date-format="dd/mm/yyyy" name="from">
                                        <span class="input-group-addon d-flex align-items-center justify-content-center m-2">To</span>
                                        <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                            class="form-control m-2" data-date-format="dd/mm/yyyy" name="to">
                                    </div>
                                </div>


                                <!-- Period Inputs -->
                                <div id="date-period-inputs" class="form-group m-2" style="{{ $search['date_filter_type'] == 'period' ? 'display: block;' : 'display: none;' }}">
                                    <div class="input-group">
                                        <select class="form-control m-2" name="month">
                                            @foreach (range(1, 12) as $month)
                                                <option value="{{ $month }}" {{ $search['month'] == $month ? 'selected' : '' }}>
                                                    {{ date("F", mktime(0, 0, 0, $month, 10)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <select class="form-control m-2" name="year">
                                            @for ($i = date('Y'); $i >= 2000; $i--)
                                                <option value="{{ $i }}" {{ $search['year'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                                
                            </div>

                            <div class="col-lg-12 col-md-12 m-2">
                                <button type="submit" class="btn btn-success waves-effect waves-light">@lang('general.Apply Filter')</button>
                            </div>
                        </div> <!-- end row-->
                    </form>
                </div> <!-- end card-box-->
            </div> <!-- end col -->

            <script>
            function toggleDateFilter() {
                var filterType = document.getElementById('date-filter-type').value;
                var rangeInputs = document.getElementById('date-range-inputs');
                var periodInputs = document.getElementById('date-period-inputs');

                if (filterType === 'range') {
                    rangeInputs.style.display = 'block';
                    periodInputs.style.display = 'none';
                } else {
                    rangeInputs.style.display = 'none';
                    periodInputs.style.display = 'block';
                }
            }
            </script>

    </div>
@endsection

@section('script')
    <script>
        let business_ids = {!! json_encode(get_b()) !!};
        console.log(business_ids);
        $("#business").val(business_ids);

        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div class="d-flex justify-content-center" style="font-size: 20px;">&copy; ' + thisYear +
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
            w.document.write('<h2 class="mt-4">{{ $title ?? '' }}</h2>');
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
