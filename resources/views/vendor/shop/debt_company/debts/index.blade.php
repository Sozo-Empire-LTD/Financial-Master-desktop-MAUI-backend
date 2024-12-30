@extends('layout.vendor')
@section('section')
    <x-bread stitle="Purchases" route="user.shop.purchase.index" :title="$title" />
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="filter">
                        <div class="row">
                            <div class="col-md-6 col-sm-12 mb-2">
                                <div class="d-flex">
                                    <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"
                                        title="Filter results" type="button" data-toggle="collapse"
                                        data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                        <i class="mdi mdi-filter"></i>
                                    </button>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.purchase.index', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.purchase.index', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.purchase.index', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.purchase.index', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="d-flex align-items-start justify-content-end">
                                    <small class="m-1 mt-3 align-items-center">page {{ $debts->currentPage() }} of
                                        {{ $debts->total() }} result</small>
                                    {{-- <a href="{{route('user.shop.purchase.purchaseTable')}}" class="btn btn-info waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-table mr-1"></i><span class="visible-xs-inline-block">Purchase Table</span></a> --}}
                                    {{-- <a href="{{route('user.shop.customers.create')}}" class="btn btn-danger waves-effect waves-light mb-2 mx-2" title="Add debt" ><i class="mdi mdi-basket mr-1"></i> Add</a> --}}
                                    <button type="button" onclick="print()" title="Print debts" 
                                        class="btn btn-light waves-effect mb-2 m-1">@lang('general.Print')</button>
                                </div>
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('user.shop.debts.index') }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                                <div class="row w-75">
                                    <div class="col-md-5 m-1">
                                        <select class="form-control" name="q" id="q">
                                            <option>@lang('general.Select Company')</option>
                                            @foreach (\App\Company::where('business_id', get_b())->get() as $company)
                                                <option {{ $company->id ? 'selected' : '' }} value="{{ $company->id }}">
                                                    {{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                        {{--   <input type="text" name="q" value="{{ $search['q'] }}" class="form-control" --}}
                                        {{--   placeholder="@lang("general.Type here to search")..."> --}}
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group mx-sm-3 mb-2">
                                            <div class="input-group" data-date="01/01/2014" data-date-format="mm/dd/yyyy">
                                                <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                                    class="form-control m-1" name="from">
                                                <span class="input-group-addon m-1">To</span>
                                                <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                                    class="form-control m-1" name="to">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right d-flex align-items-start justify-content-end">
                                        <button class="btn btn-danger btn-md m-1" type="submit">@lang('general.Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div id="print" class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>SN</th>
                                    <th>@lang('general.Name')</th>
                                    <th>@lang('general.Company')</th>
                                    <th>@lang('general.Paid')</th>
                                    <th>@lang('general.Total')</th>
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                @endphp

                                @foreach ($debts as $k => $debt)
                                    <tr>
                                        <td>
                                            {{ $k + 1 }}
                                        </td>
                                        <td><a href="{{ route('user.shop.customers.show', $debt->customer->id) }}"
                                                class="text-body font-weight-bold">{{ $debt->customer->name }}</a> </td>
                                        <td>
                                            @if ($debt->company)
                                                <a href="{{ route('user.shop.companies.show', $debt->company->id) }}"
                                                    class="text-body font-weight-bold">{{ $debt->company->name }}</a>
                                            @endif
                                        </td>
                                        <td>
                                            {{ format_number(App\Helpers\CurrencyConverter::convert($debt->paid ))}}
                                        </td>
                                        <td>{{format_number( App\Helpers\CurrencyConverter::convert($debt->total)) }}</td>
                                        <td>
                                            @if ($debt->status === 'PENDING')
                                                <button data-toggle="modal" data-target="#modals{{ $debt->id }}"
                                                    class="btn btn-outline-light action-icon text-success">
                                                    <span>@lang('general.Paid')</span> <i class="mdi mdi-check"></i></button>
                                                <div class="modal fade" id="modals{{ $debt->id }}" role="dialog">
                                                    <div class="modal-dialog">

                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header d-flex justify-content-between">
                                                                <h4 class="modal-title">@lang('general.Confirm action')</h4>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>@lang('general.Are you sure about this ?')</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                {!! Form::open(['method' => 'GET', 'route' => ['user.shop.debts.pay', $debt->id]]) !!}
                                                                <div class="form-group">
                                                                    {!! Form::submit('Submit', ['class' => 'button btn-primary btn-md']) !!}
                                                                </div>
                                                                {!! Form::close() !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            <a href="{{ route('user.shop.debts.show', $debt->id) }}"
                                                class="btn btn-outline-light action-icon">
                                                <span>View</span> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                {{--                        <tr> --}}
                                {{--                            <th></th> --}}
                                {{--                            <th>@lang("general.Total")</th> --}}
                                {{--                            <th></th> --}}
                                {{--                            <th></th> --}}
                                {{--                            <th></th> --}}
                                {{--                            --}}{{--                                <th>Payment Status</th> --}}
                                {{--                            <th style="width: 125px;"></th> --}}
                                {{--                        </tr> --}}
                            </tbody>
                        </table>
                    </div>
                    <div class="container">
                        {{ $debts->withPath(url()->full())->links('vendor.pagination.default') }}

                    </div>
                    
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div>
    </div><!-- end col -->
    </div>
    <!-- end row -->
@endsection

@section('extrascript')
    @if (Session::has('success'))
        sessionStorage.clear();
    @endif
@endsection

@section('script')
    <script>
        function print() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
            '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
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
