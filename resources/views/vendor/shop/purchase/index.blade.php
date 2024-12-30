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
                                    <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2 third"
                                        title="Filter results" type="button" data-toggle="collapse"
                                        data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <div class="dropdown forth">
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
                                <div class=" align-items-center">
                                    <small>page {{ $purchases->currentPage() }} of {{ $purchases->lastPage() }} result</small>
                                    <a href="{{ route('user.shop.purchase.purchaseTable') }}"
                                        class="btn btn-info waves-effect waves-light mb-2 mx-2 second"><i
                                            class="mdi mdi-table mr-1"></i><span class="visible-xs-inline-block">Purchase
                                            Table</span></a>
                                    <a href="{{ route('user.shop.purchase.create') }}"
                                        class="btn btn-danger waves-effect waves-light mb-2 mx-2 first"><i
                                            class="mdi mdi-basket mr-1"></i> Add</a>
                                    <button type="button" onclick="print()" title="Print purchases"
                                        class="btn btn-light waves-effect mb-2 last">@lang('general.Print')</button>
                                </div>
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] || (isset($search['agent_name']) ? 'show' : '') }}" id="collapseFilter">
                            <form action="{{ route('user.shop.purchase.index') }}">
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
                                        <div class="form-group mx-sm-3 mb-2 mt-1">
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


                                    <div class="col-md-2 text-right d-flex align-items-end mb-4 mt-md-0">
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
                                    <th>@lang('general.Supplier')</th>
                                    <th>@lang('general.Agent Name')</th>
                                    <th>@lang('general.Actual Date')</th>
                                    <th>@lang('general.Inserted Date')</th>
                                    <th>@lang('general.Total')</th>
                                    <th>@lang('general.Last Edited')</th>
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                @endphp

                                @foreach ($purchases as $k => $purchase)
                                    <tr>
                                        <td>
                                        {{ ($purchases->currentPage() - 1) * $purchases->perPage() + $loop->index + 1 }}
                                        </td>
                                        <td><a href="{{ route('user.shop.purchase.show', $purchase->slug) }}"
                                                class="text-body font-weight-bold">{{ $purchase->supplier }}</a> </td>
                                        <td>
                                            @php
                                                $agentUser = \App\User::find($purchase->seller_id);
                                            @endphp
                                            {{ ucwords($agentUser ? $agentUser->first_name : 'N/A') }}
                                            {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }}
                                        </td>
                                        <td>
                                            {{ $purchase->created_at->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            {{ $purchase->updated_at->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            @php
                                                $total += $purchase->amount;
                                            @endphp
                                            {{ format_number(App\Helpers\CurrencyConverter::convert($purchase->amount)) }}
                                        </td>
                                        <td>
                                            @if ($purchase->edited_date)
                                                <i>Edited by {{ ucwords($agentUser ? $agentUser->last_name : 'N/A') }} at
                                                    {{ \Carbon\Carbon::parse($purchase->edited_date)->format('d/m/Y H:i:s') }}</i>
                                            @endif
                                        </td>
                                        <td>
                                      
                                            @if  (\Auth::user()->hasPermissions(get_b(), 'delete_purchases' && \Auth::user()->isAdmin()))
                                                <button data-toggle="modal" data-target="#modals{{ $purchase->id }}"
                                                    class="btn btn-outline-light action-icon text-red">
                                                    <span>@lang('general.Delete')</span> <i
                                                        class="mdi mdi-trash-can"></i></button>
                                            @endif
                                            <div class="modal fade" id="modals{{ $purchase->id }}" role="dialog">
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
                                                            {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.purchase.destroy', $purchase->slug]]) !!}
                                                            <div class="form-group">
                                                                {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                            </div>
                                                            {!! Form::close() !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="{{ route('user.shop.purchase.show', $purchase->slug) }}"
                                                class="btn btn-outline-light action-icon">
                                                <span>View</span> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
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
                                    <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                        {{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</th>
                                    <th style="width: 125px;"></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="container">
                        {{ $purchases->withPath(url()->full())->links('vendor.pagination.default') }}
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->

    <div class="d-none">
        <div id="print" class="table-responsive">
            <table class="table table-centered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>SN</th>
                        <th>@lang('general.Supplier')</th>
                        <th>@lang('general.Products')</th>
                        <th>@lang('general.Actual Date')</th>
                        <th>@lang('general.Inserted Date')</th>
                        <th>@lang('general.Total')</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($purchases as $k => $purchase)
                        <tr>
                            <td>
                                {{ $k + 1 }}
                            </td>
                            <td>{{ ucwords($purchase->supplier) }}</td>

                            <td>
                                @foreach ($purchase->purchaseProduct()->paginate(5) as $product)
                                    @if ($product->product)
                                        {{ $product->product->name }}
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                {{ $purchase->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $purchase->updated_at->format('d/m/Y') }}
                            </td>
                            <td>
                                @php
                                    $total += $purchase->amount;
                                @endphp
                                {{ format_number(App\Helpers\CurrencyConverter::convert($purchase->amount)) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <th></th>
                        <th>@lang('general.Total')</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                            {{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</th>
                        <th style="width: 125px;"></th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

    @if ($onboardStatus == 0)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var intro = introJs().setOptions({
                    steps: [{
                            title: '@lang('onboarding.Welcome to the purchases page')',
                            intro: '@lang('onboarding.Follow the steps provided to know how to better handle this page')'
                        },
                        {
                            element: document.querySelector('.first'),
                            title: '@lang('onboarding.Adding new purchases')',
                            intro: '@lang('onboarding.You can create new purchases here, click the button to create a new sale')'
                        },
                        {
                            element: document.querySelector('.second'),
                            title: '@lang('onboarding.View purchases table')',
                            intro: '@lang('onboarding.You can view your purchases table here, export and print the purchases table for a particular date range')'
                        },
                        {
                            element: document.querySelector('.third'),
                            title: '@lang('onboarding.Searching purchases')',
                            intro: '@lang('onboarding.You can search purchases here by name and date range')'
                        },
                        {
                            element: document.querySelector('.forth'),
                            title: '@lang('onboarding.Filter purchases limits')',
                            intro: '@lang('onboarding.You can set a search limit and filter search')'
                        },
                        {
                            element: document.querySelector('.last'),
                            title: '@lang('onboarding.Print purchases')',
                            intro: '@lang('onboarding.You can print this purchases page by clicking on this button')'
                        },
                        {
                            intro: '<div class="custom-step"><h3>@lang('onboarding.Do not show again')</h3><p>@lang('onboarding.Would you like to skip the tour in the future?')</p><div><button class="introjs-button do-not-show">@lang('onboarding.Yes')</button><button class="introjs-button">@lang('onboarding.No')</button></div></div>',
                        }


                    ],
                    exitOnOverlayClick: false,
                    showCloseButton: false,
                    showProgress: true,
                    showSkipButton: true,
                })
                var dontShow = false

                document.addEventListener('click', function(event) {
                    if (event.target.classList.contains('do-not-show')) {
                        // perform action
                        dontShow = true;

                    }
                });
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                intro.oncomplete(function() {
                    console.log(dontShow)
                    dntShow = dontShow
                    const endOnboarding = {
                        dontShow: dntShow,
                        type: 'purchase'
                    }

                    const url = '../purchase-onboarding';
                    fetch(url, {
                        method: "POST",
                        headers: {

                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(endOnboarding),
                    });

                });
                intro.start();
            })
        </script>
    @endif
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
