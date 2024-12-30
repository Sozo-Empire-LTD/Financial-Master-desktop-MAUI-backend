@extends('layout.vendor')
@section('section')
    <x-bread stitle="home" route="user.dashboard" :title="$title" />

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
                                                href="{{ route('user.shop.transfers.index', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.transfers.index', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.transfers.index', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.transfers.index', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class=" align-items-center">
                                <small>@lang('general.page') {{ $sales->currentPage() }} of {{ $sales->lastPage() }} @lang('general.result')</small>
                                    {{--<a href="{{route('user.shop.sales.purchaseTable')}}" class="btn btn-info waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-table mr-1"></i> Sales Table</a> --}}
                                    <a href="{{ route('user.shop.transfers.create') }}"
                                        class="btn btn-danger waves-effect waves-light mb-2 mx-2"><i
                                            class="mdi mdi-basket mr-1"></i> Add</a>
                                    <button type="button" onclick="print()" title="Print transfers"
                                        class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
                                </div>
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('user.shop.transfers.index') }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                                <div class="row">
                                    <div class="col-md-3">
                                        <input type="text" name="q" value="{{ $search['q'] }}"
                                            class="form-control m-2 w-65" placeholder="@lang('general.Type here to search')...">
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group mx-sm-3 mt-1">
                                            <div class="input-group" data-date="01/01/2014" data-date-format="dd/mm/yyyy">
                                                <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                                    class="form-control m-1" name="from">
                                                <span
                                                    class="input-group-addon d-flex align-items-center justify-content-center m-2">To</span>
                                                <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                                    class="form-control m-1" name="to">
                                            </div>
                                        </div>
                                    </div>
                                  

                                    <div class="col-md-3">
                                        <div class="form-group mt-2">
                                            <select name="agent_name" class="selectpicker border rounded show-tick"
                                                data-live-search="true" data-width="fit" data-style="btn-white">
                                                <option {{ !isset($search['agent_name']) ? 'selected' : '' }} value="">
                                                    @lang('general.Select Agent')</option>
                                                @foreach ($agents as $agent)
                                                    <option
                                                        {{ isset($search['agent_name']) && $agent->id == $search['agent_name'] ? 'selected' : '' }}
                                                        value="{{ $agent->id }}">{{ $agent->first_name }} {{ $agent->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="text-right d-flex align-items-start justify-content-end">
                                        <button class="btn btn-danger btn-md m-2" type="submit">@lang('general.Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div id="layout" class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>SN</th>
                                    <th>@lang('general.Client Name')</th>
                                    <th>@lang('general.Agent Name')</th>
                                    <th>@lang('general.Actual Date')</th>
                                    <th>@lang('general.Inserted Date')</th>
                                    <th>@lang('general.Type')</th>
                                    <th>@lang('general.Total')</th>
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                    $sn = ($sales->currentPage() - 1) * $sales->perPage();
                                @endphp
                                @foreach ($sales as $salee)
                                    @if (array_key_exists('seller_id', $salee))
                                        @php
                                            $sale = \App\Purchase::findOrFail($salee['id']);
                                        @endphp
                                    @else
                                        @php
                                            $sale = \App\Sales::findOrFail($salee['id']);
                                        @endphp
                                    @endif
                                    <tr>
                                        <td>
                                            {{ ++$sn }}
                                        </td>
                                        @if (array_key_exists('seller_id', $salee))
                                            <td><a href="{{ route('user.shop.purchase.show', $sale->slug) }}"
                                                    class="text-body font-weight-bold">{{ $sale->supplier }}</a> </td>
                                            <td>
                                                @php
                                                    $agentUser = \App\User::find($salee['seller_id']);
                                                @endphp
                                                {{ ucwords($agentUser ? $agentUser->first_name : 'N/A') }}
                                                {{-- {{ $salee['id'] }} --}}
                                                {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }}
                                            </td>
                                        @else
                                            <td><a href="{{ route('user.shop.sales.show', $sale->slug) }}"
                                                    class="text-body font-weight-bold">{{ $sale->client_name }}</a> </td>
                                            <td>
                                                @php
                                                    $agentUser = \App\User::find($salee['agent_id']);
                                                @endphp
                                                {{ ucwords($agentUser ? $agentUser->first_name : 'N/A') }}
                                                {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }}
                                            </td>
                                        @endif
                                        <td>
                                            {{ $sale->created_at->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            {{ $sale->updated_at->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            @if (array_key_exists('seller_id', $salee))
                                                <x-status status="in" />
                                            @else
                                                <x-status status="out" />
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $total += $sale->total();
                                            @endphp
                                            {{ format_number(App\Helpers\CurrencyConverter::convert($sale->total())) }}
                                        </td>
                                        <td>
                                            @if (Auth::user()->hasPermissions(get_b(), 'delete_transactions'&& \Auth::user()->isAdmin()))
                                                <button data-toggle="modal" data-target="#modals{{ $sale->id }}"
                                                    class="btn btn-outline-light action-icon text-red">
                                                    <span>@lang('general.Delete')</span> <i class="mdi mdi-trash-can"></i>
                                                </button>
                                            @endif
                                            <div class="modal fade" id="modals{{ $sale->id }}" role="dialog">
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
                                                            @if (array_key_exists('seller_id', $salee))
                                                                {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.transfers.destroyP', $sale->slug]]) !!}
                                                            @else
                                                                {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.transfers.destroyS', $sale->slug]]) !!}
                                                            @endif
                                                                <div class="form-group">
                                                                    {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                                </div>
                                                            {!! Form::close() !!}
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            @if (array_key_exists('seller_id', $salee))
                                                <a href="{{ route('user.shop.purchase.show', $sale->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span> <i
                                                        class="mdi mdi-arrow-right-bold-circle"></i></a>
                                            @else
                                                <a href="{{ route('user.shop.sales.show', $sale->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span> <i
                                                        class="mdi mdi-arrow-right-bold-circle"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th></th>
                                    <th>@lang('general.Total')</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</th>
                                    <th style="width: 125px;"></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    {{ $sales->links('vendor.pagination.default') }}
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>

    <div class="d-none">
        <div id="print" class="table-responsive">
            <table class="table table-centered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>SN</th>
                        <th>@lang('general.Client Name')</th>
                        <th>@lang('general.Products')</th>
                        <th>@lang('general.Actual Date')</th>
                        <th>@lang('general.Inserted Date')</th>
                        <th>@lang('general.Total')</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                        $sn = ($sales->currentPage() - 1) * $sales->perPage();
                    @endphp
                    @foreach ($sales as $salee)
                        @if (array_key_exists('seller_id', $salee))
                            @php
                                $sale = \App\Purchase::findOrFail($salee['id']);
                            @endphp
                        @else
                            @php
                                $sale = \App\Sales::findOrFail($salee['id']);
                            @endphp
                        @endif
                        <tr>
                            <td>
                                {{ ++$sn }}
                            </td>

                            @if (array_key_exists('seller_id', $salee))
                                            <td><a href="{{ route('user.shop.purchase.show', $sale->slug) }}"
                                                    class="text-body font-weight-bold">{{ $sale->supplier }}</a> </td>
                                            <td>
                                                @php
                                                    $agentUser = \App\User::find($salee['seller_id']);
                                                @endphp
                                                {{ ucwords($agentUser ? $agentUser->first_name : 'N/A') }}
                                                {{-- {{ $salee['id'] }} --}}
                                                {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }}
                                            </td>
                                        @else
                                            <td><a href="{{ route('user.shop.sales.show', $sale->slug) }}"
                                                    class="text-body font-weight-bold">{{ $sale->client_name }}</a> </td>
                                            <td>
                                                @php
                                                    $agentUser = \App\User::find($salee['agent_id']);
                                                @endphp
                                                {{ ucwords($agentUser ? $agentUser->first_name : 'N/A') }}
                                                {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }}
                                            </td>
                                        @endif
                           
                            <td>
                                {{ $sale->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $sale->updated_at->format('d/m/Y') }}
                            </td>
                            <td>
                                @php
                                    $total += $sale->total();
                                @endphp
                                {{ format_number(App\Helpers\CurrencyConverter::convert($sale->total())) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <th></th>
                        <th>@lang('general.Total')</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        {{--                                <th>Payment Status</th> --}}
                        <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</th>
                        <th style="width: 125px;"></th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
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
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';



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
