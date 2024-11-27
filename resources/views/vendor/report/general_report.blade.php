@extends('layout.vendor')
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title" />
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-9">
                            <form action="" class="d-flex justify-content-start flex-sm-nowrap m-2 ">
                                <div class="form-group mx-sm-4 mb-2">
                                    <select class="selectpicker show-tick border border-4 m-2 rounded" multiple
                                        data-style="btn-white text-dark" data-live-search="true" date-width='100px'
                                        data-live-search-placeholder="Search" name="business[]" value="[4,1]"
                                        id="business">
                                        @php
                                            $business_ids = $business;
                                        @endphp
                                        @if (\App\Business::find(get_b())->isServiceShop())
                                                        @foreach (\Auth::user()->business()->get() as $business)
                                                            @if ($business->business_type == 3)
                                                                <option value="{{ $business->id }}">{{ $business->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        @foreach (\Auth::user()->business()->get() as $business)
                                                            @if ($business->business_type == 2)
                                                                <option value="{{ $business->id }}">{{ $business->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                    </select>
                                </div>
                                <div id="date-period-inputs" class="form-group mx-sm-5 mb-2" style="width: 300px;" >
                                    <div class="input-group">
                                        <select class="form-control m-2" name="month">
                                            @foreach (range(1, 12) as $month)
                                                <option value="{{ $month }}" {{ $search['month'] == $month ? 'selected' : '' }}>
                                                    {{ date("F", mktime(0, 0, 0, $month, 10)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <select class="form-control m-2"  name="year">
                                            @for ($i = date('Y'); $i >= 2000; $i--)
                                                <option value="{{ $i }}" {{ $search['year'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group m-2">
                                    <button
                                        class="btn btn-success waves-effect h-75 text-nowrap waves-light btn-sm">@lang('general.Get')</button>

                                </div>
                            </form>
                        </div>
                        <div class="col-lg-3">
                            <div class="text-lg-right">
                                <button type="button" onclick="print()" title="Print general reports"
                                    class="btn m-2 btn-light waves-effect mb-2">@lang('general.Print')</button>
                            </div>
                        </div>
                    </div>
                    <div id="layout">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>@lang('general.Name')</th>
                                        <th align="right">Amount ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @php
                                        $total = 0;
                                        $totalserv = 0;
                                        $sales = 0;
                                        $purchase = 0;
                                        $income = 0;
                                        $expense = 0;
                                        $defect = 0;
                                        $transfer_in = 0;
                                        $transfer_out = 0;
                                        $service = 0;
                                        $index = 1; // Counter for SN column
                                    @endphp

                                    @foreach ($results as $k => $result)
                                        @php

                                            if ($result->id == 1) {
                                                $total += $result->amountt($business_ids, $search['month'], $search['year']);
                                                $sales += $result->amountt($business_ids, $search['month'], $search['year']);
                                            }elseif ($result->id == 8) {
                                                $totalserv += $result->amountt($business_ids, $search['month'], $search['year']);
                                                $service += $result->amountt($business_ids, $search['month'], $search['year']);
                                            }elseif ($result->id == 2) {
                                                $total -= $result->amountt($business_ids, $search['month'], $search['year']);
                                                $purchase += $result->amountt($business_ids, $search['month'], $search['year']);
                                            } elseif ($result->id === 3) {
                                                $total -= $result->amountt($business_ids, $search['month'], $search['year']);
                                                $totalserv -= $result->amountt($business_ids, $search['month'], $search['year']);
                                                $expense += $result->amountt($business_ids, $search['month'], $search['year']);
                                            } elseif ($result->id == 4) {
                                                $total += $result->amountt($business_ids, $search['month'], $search['year']);
                                                $totalserv += $result->amountt($business_ids, $search['month'], $search['year']);
                                                $income += $result->amountt($business_ids, $search['month'], $search['year']);
                                            } elseif ($result->id == 5) {
                                                $total -= $result->amountt($business_ids, $search['month'], $search['year']);
                                                $defect += $result->amountt($business_ids, $search['month'], $search['year']);
                                            } elseif ($result->id == 6) {
                                               
                                                $transfer_out += $result->amountt($business_ids, $search['month'], $search['year']);
                                            } elseif ($result->id == 7) {

                                                $transfer_in += $result->amountt($business_ids, $search['month'], $search['year']);
                                            }
                                        @endphp



                                      
                                    @endforeach

                                    @if((\App\Business::find(get_b())->isShop()))
                                       
                                       
                                        <tr>
                                            <td>1</td>
                                            <td>@lang('general.Total Income') </td>
                                            <td class="pull-right">
                                            <b>{{ App\Helpers\CurrencyConverter::convert($income + $sales) }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>@lang('general.Total Expense') </td>
                                            <td class="pull-right">
                                            <b>{{ App\Helpers\CurrencyConverter::convert($expense + $purchase) }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>@lang('general.Total Defect') </td>
                                            <td class="pull-right">
                                            <b>{{ App\Helpers\CurrencyConverter::convert($defect) }}</b>
                                            </td>
                                        </tr>
                                        <!-- <tr>
                                            <td>6</td>
                                            <td>@lang('general.Total Transfer In') </td>
                                            <td class="pull-right">
                                            <b>{{ App\Helpers\CurrencyConverter::convert($transfer_in) }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>7</td>
                                            <td>@lang('general.Total Transfer Out') </td>
                                            <td class="pull-right">
                                            <b>{{ App\Helpers\CurrencyConverter::convert($transfer_out) }}</b>
                                            </td>
                                        </tr> -->
                                    @elseif(\App\Business::find(get_b())->isServiceShop())
                                       
                                        <tr>
                                            <td>1</td>
                                            <td>@lang('general.Total Income') </td>
                                            <td class="pull-right">
                                            <b>{{ App\Helpers\CurrencyConverter::convert($income + $service) }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>@lang('general.Total Expense') </td>
                                            <td class="pull-right">
                                            <b>{{ App\Helpers\CurrencyConverter::convert($expense) }}</b>
                                            </td>
                                        </tr>

                                    @endif





                                    @if(\App\Business::find(get_b())->isServiceShop())
                                    <tr>
                                        <td colspan="2"><b>@lang('general.Net Balance')</b></td>
                                        <td class="pull-right"><b>{{ App\Helpers\CurrencyConverter::convert($totalserv) }}</b>
                                        </td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="2"><b>@lang('general.Net Balance')</b></td>
                                        <td class="pull-right"><b>{{ App\Helpers\CurrencyConverter::convert($total) }}</b>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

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
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div class="d-flex justify-content-center" style="font-size: 15px;">Printed From FinancialMaster &copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved</div>';


            var printContents = $('#layout').html();
            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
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
            w.document.write('<h2 class="mt-4">{{ $title }}</h2>');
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
