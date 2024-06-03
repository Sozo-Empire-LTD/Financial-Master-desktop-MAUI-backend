@extends('layout.vendor')
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title" />
    <div class="row">
        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-4">
                        <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                        @php
                            $businessId = get_b();
                            $business = App\Business::find(get_b());
                            $currencyCode = $business->business_currency;
                        @endphp

                        @switch($currencyCode)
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
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup"> {{ round(App\Helpers\CurrencyConverter::convert($value1), 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">Today's Transfers In</p>
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup"> {{ round(App\Helpers\CurrencyConverter::convert($value4), 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">Today's Transfers Out</p>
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
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup"> {{ round(App\Helpers\CurrencyConverter::convert($value2), 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">This Week Transfers In</p>
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup"> {{ round(App\Helpers\CurrencyConverter::convert($value5), 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">This Week Transfers Out</p>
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
                    <div class="col-8">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup"> {{ round(App\Helpers\CurrencyConverter::convert($value3), 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">This Month Transfers In</p>
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup"> {{ round(App\Helpers\CurrencyConverter::convert($value6), 2) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">This Month Transfers Out</p>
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
                                                <select class="selectpicker show-tick border border-4 m-2 rounded" multiple
                                                    data-style="btn-white text-dark" data-live-search="true"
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
                                            class="btn btn-success m-2 waves-effect h-25 waves-light">@lang('general.Apply Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-3">
                            <div class="text-lg-right">
                                <button type="button" onclick="print()"title="Print transfer reports"
                                    class="btn btn-light m-2 waves-effect">@lang('general.Print')</button>
                            </div>
                        </div>
                    </div>
                    <div id="layout" class="table-responsive">
                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                            <thead>
                                <tr>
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
                            <tbody>
                                @php
                                    $total = 0;
                                    $i = 0;
                                    $total_TI = 0;
                                    $total_TO = 0;
                                    $totalQ_TI = 0;
                                    $totalQ_TO = 0;
                                @endphp
                                @foreach ($products as $product)
                                    @if ($product->purchase_quantity > 0 || $product->sales_quantity > 0)
                                        @php
                                            $i++;
                                        @endphp

                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->price }}</td>
                                            <td>{{ $product->purchase_quantity }}</td>
                                            <td>{{ App\Helpers\CurrencyConverter::convert($product->purchase_price) }}</td>
                                            <td></td>
                                            <td>{{ $product->sales_quantity }}</td>
                                            <td>{{ App\Helpers\CurrencyConverter::convert($product->sales_price) }}</td>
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

                                    <th>@lang('general.Total')</th>
                                    <th>{{ round($totalQ_TO, 2) }}</th>
                                    <th>{{ round(App\Helpers\CurrencyConverter::convert($total_TO), 2) }}</th>
                                    <th></th>
                                    <th>{{ round($totalQ_TI, 2) }}</th>
                                    <th>{{ round(App\Helpers\CurrencyConverter::convert($total_TI), 2) }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div> <!-- end card body-->
            </div> <!-- end card -->



        </div> <!-- end col -->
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
            var copyrightText = '<div class="d-flex justify-content-center" style="font-size: 20px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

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
