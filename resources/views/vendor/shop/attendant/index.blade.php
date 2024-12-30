@extends('layout.vendor')

@section('section')
    <x-bread stitle="Attendant" route="user.dashboard" :title="$title" />

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="filter">
                        <div class="row">
                            <div class="col-md-6 col-sm-12 mb-1 mt-1">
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
                                                href="{{ route('user.shop.attendant.index', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.attendant.index', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.attendant.index', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.attendant.index', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 mt-1 mb-1">
                                <div class=" align-items-center">
                                    <small>@lang('general.page') {{ $sales->currentPage() }} of {{ $sales->lastPage() }}
                                        @lang('general.result')</small>
                                    <a href="{{ route('user.shop.sales.purchaseTable') }}"
                                        class="btn btn-info waves-effect waves-light mb-2 mx-1"><i
                                            class="mdi mdi-table mr-1"></i> @lang('general.Sales Table')</a>
                                    <a href="{{ route('user.shop.attendant.create') }}"
                                        class="btn btn-danger waves-effect waves-light mb-2 mx-1"><i
                                            class="mdi mdi-basket mr-1 "></i> @lang('general.Add')</a>
                                    <button type="button" onclick="print()"
                                        class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>

                                    @php
                                        $status = session('status', 'Paid'); // Retrieve the status from session or default to 'Paid'
                                    @endphp

                                    <!-- Button to toggle status -->
                                    @if ($status === 'Paid')
                                        <a href="#" id="toggleStatus" class="btn btn-md waves-effect waves-light bg-blue border-radius-fix mb-2 mx-2">
                                            @lang('general.See Denied')
                                        </a>
                                    @else
                                        <a href="#" id="toggleStatus" class="btn btn-md waves-effect waves-light bg-blue border-radius-fix mb-2 mx-2">
                                            @lang('general.See Paid')
                                        </a>
                                    @endif

                                    <!-- JavaScript to handle status toggling and page refresh -->
                                    <script>
                                        document.getElementById('toggleStatus').addEventListener('click', function(event) {
                                            event.preventDefault(); // Prevent the default behavior of the link
                                            // Send an AJAX request to toggle the status
                                            fetch('{{ route('toggleStatus') }}', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                }
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                // Refresh the page
                                                window.location.href = window.location.href;
                                            })
                                            .catch(error => console.error('Error toggling status:', error));
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                        <div class="collapse {{ $search['q'] || isset($search['agent_name']) ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('user.shop.attendant.index') }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <input type="text" name="q" value="{{ $search['q'] }}"
                                            class="form-control m-1 w-65" placeholder="@lang('general.Type here to search')...">
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group mx-sm-3 mb-2">
                                            <div class="input-group" data-date="01/01/2014" data-date-format="dd/mm/yyyy">
                                                <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                                    class="form-control m-1" name="from">
                                                <span class="input-group-addon d-flex m-1 align-items-center">To</span>
                                                <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                                    class="form-control m-1" name="to">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group mb-2 mt-1">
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

                                    <div class="col-md-2 text-right d-flex align-items-start mb-4 mt-md-0">
                                        <button class="btn btn-danger btn-md m-1" type="submit">@lang('general.Filter')</button>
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
                                    <th>@lang('general.Cashier Name')</th>
                                    <th data-toggle="tooltip" title="Total Products Quantity In Order">@lang('general.Total Items')
                                    </th>
                                    <th>@lang('general.Actual Date')</th>
                                    <th>@lang('general.Inserted Date')</th>
                                    <th>@lang('general.Total')</th>
                                    <th style="width: 125px;">@lang('general.Date')</th>
                                    <th>@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                    $grandTotal = 0;
                                    $a = 0;
                                @endphp
                                @foreach ($sales as $k => $sale)
                                    @if ($sale->status === $status)
                                        @php
                                            $a = $a + 1;
                                        @endphp
                                        <tr>
                                            <td>
                                            {{ ($sales->currentPage() - 1) * $sales->perPage() + $loop->index + 1 }}
                                            </td>
                                            <td>
                                                <a href="{{ route('user.shop.attendant.show', $sale->slug) }}"
                                                    class="text-body font-weight-bold">{{ $sale->client_name }}
                                                </a>
                                            </td>
                                            <td>
                                                @php
                                                    $agentUser = \App\User::find($sale->agent_id);
                                                @endphp
                                                {{ ucwords($agentUser ? $agentUser->first_name : 'N/A') }}
                                                {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }}
                                            </td>
                                            <td>
                                                @php
                                                    $cashierId = $sale->cashier_id;
                                                    $cashier = $cashierId ? \App\User::find($cashierId) : \App\User::find($sale->agent_id);
                                                @endphp

                                                @if ($cashier)
                                                    {{ ucwords($cashier->first_name) }} {{ ucwords($cashier->last_name) }}
                                                @else
                                                    None
                                                @endif
                                            </td>


                                            <td style="text-align:center;">
                                                @php
                                                    $totalQuantity = 0;
                                                @endphp

                                                @foreach ($sale->salesProduct as $product)
                                                    @if ($product->product)
                                                        @php
                                                            $totalQuantity += $product->quantity;
                                                        @endphp
                                                    @endif
                                                @endforeach

                                                <span>{{ $totalQuantity }}</span>
                                            </td>
                                            <td>
                                                {{ $sale->created_at->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                {{ $sale->updated_at->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                @php
                                                    $total += $sale->total();
                                                    $grandTotal += $total;
                                                @endphp
                                                {{ format_number(App\Helpers\CurrencyConverter::convert($sale->total())) }}
                                            </td>
                                            <td>
                                            @if ($sale->created_at != $sale->updated_at)

                                            <i>Edited by {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }} at
                                                {{ $sale->updated_at->format('d/m/Y H:i:s') }}</i>

                                            @endif
                                            </td>
                                            <td>
                                                @if (\Auth::user()->hasPermissions(get_b(), 'delete_sales'))
                                                <button data-toggle="modal" data-target="#modals{{ $sale->id }}"
                                                        class="btn btn-outline-light action-icon text-red">
                                                        <span>@lang('general.Delete')</span> <i class="mdi mdi-trash-can"></i>
                                                </button> 
                                                @endif

                                                {{-- <div class="modal fade" id="modals{{ $sale->id }}" role="dialog">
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
                                                                {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.attendant.show', $sale->slug]]) !!}
                                                                <div class="form-group">
                                                                    {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                                </div>
                                                                {!! Form::close() !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <a href="{{ route('user.shop.attendant.show', $sale->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span> <i
                                                        class="mdi mdi-arrow-right-bold-circle"></i></a>

                                            </td>
                                        </tr>
                                    @endif
                                    @if ($search['q'] && $sale->user && strpos(strtolower($sale->user->name), strtolower($search['q'])) !== false)
                                        @php
                                            $grandTotal;
                                        @endphp
                                    @endif
                                @endforeach
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>@lang('general.Total')</th>
                                    <th></th>
                                    <th></th>
                                   
                                    <th></th>
                                    <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                        {{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</th>
                                    <th></th>
                                    <th style="width: 125px;"></th>
                                </tr>

                                @if ($search['q'])
                                    <tr>
                                        <th></th>
                                        <th>@lang('general.Grand Total')</th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                            {{ format_number(App\Helpers\CurrencyConverter::convert($grandTotal)) }}</th>
                                        <th style="width: 125px;"></th>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="container mt-3">
                        <div class="d-flex align-items-start justify-content-center w-100 h-100">
                            {{ $sales->withPath(url()->full())->links('', ['*'], '', 10) }}
                        </div>
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>

    <div class="d-none">
        <div id="print" class="table-responsive print-content">
            <table style="font-size: 40px; font-family: monospace;" class="table table-centered mb-0">
                <thead class="thead-light">
                    <tr>
                        {{--                <th>SN</th> --}}
                        <th>@lang('general.Client Name')</th>
                        <th>@lang('general.Products')</th>
                        {{--                <th>@lang("general.Actual Date")</th> --}}
                        <th>@lang('general.Inserted Date')</th>
                        <th>@lang('general.Total')</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($sales as $k => $sale)
                        @if ($sale->status === $status)
                            <tr>

                                <td>{{ $sale->client_name }} </td>
                                <td>
                                    @foreach ($sale->salesProduct as $product)
                                        {{ $product->product->name }} ,
                                    @endforeach
                                </td>

                                <td>
                                    {{ $sale->updated_at->format('d/m/Y') }}
                                </td>
                                <td>
                                    @php
                                        $total += $sale->total();
                                    @endphp
                                    {{format_number( App\Helpers\CurrencyConverter::convert($sale->total())) }}
                                </td>
                            </tr>
                       @endif
                    @endforeach
                    <tr>

                        <th>@lang('general.Total')</th>
                        <th></th>
                        <th></th>
                        <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                            {{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</th>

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
        $(document).ready(function() {
            console.log('Script is running');
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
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
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/xeus.css" type="text/css" />');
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
            {{--            w.document.write('<h2 class="mt-4">{{$title}}</h2>'); --}}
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
