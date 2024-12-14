@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection
@section('section')
    <x-bread stitle="Expenses" route="user.expenses.index" :title="$title" />

    <div class="row">
        <div class="col-xl-12 order-xl-2 order-1x">
            <div class="card-box">
                <h4 class="header-title mb-0">Recent Expenditures</h4>


                <div class="filter">
                    <div class="row">
                        <div class="col-md-3 col-sm-12 mb-1 mt-1">
                            <div class="d-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2 third"
                                    title="Filter results" type="button" data-toggle="collapse"
                                    data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="mdi mdi-filter"></i>
                                </button>
                                <div class="dropdown second">
                                    <button class="btn btn-outline-danger px-2 btn-sm second" id="resultCount"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                    <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                        <a class="dropdown-item"
                                            href="{{ route('user.expenses.index', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.expenses.index', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.expenses.index', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.expenses.index', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 col-sm-12  mb-1">
                            <div class=" align-items-center">
                                <small>@lang('general.page') {{ $expenses->currentPage() }} of {{ $expenses->lastPage() }}
                                    @lang('general.result')</small>

                                <a type="button" href="{{ route('user.expenses.create') }}"
                                    class="btn btn-danger waves-effect waves-light m-1 first"><i
                                        class="mdi mdi-plus-circle mr-1"></i>
                                    Record Expense</a>
                                <a href="#import" data-animation="fadein" data-plugin="custommodal"
                                    data-overlaycolor="#38414a" class="btn btn-success waves-effect m-1 waves-light forth"
                                    title="Import products">
                                    <i class="mdi mdi-import mr-1"></i> @lang('general.Import')
                                </a>

                                <a href="{{ route('user.shop.export_expenses') }}"
                                    class="btn btn-primary waves-effect m-1 waves-light firth" title="Export Expenses">
                                    <i class="mdi mdi-export mr-1"></i> @lang('general.Export')
                                </a>

                                <button type="button" onclick="print()"title="Print expenses"
                                    class="btn btn-light btn-md m-1 last">@lang('general.Print')</button>

                            </div>
                        </div>
                    </div>
                    <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                        <form action="{{ route('user.expenses.index') }}">
                            <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                            <div class="row mt-3">


                                <div class="form-group m-1 ">

                                <select class="selectpicker form-control show-tick border border-4 rounded"
                                        data-style="btn-white text-dark" 
                                        data-live-search="true"
                                        data-live-search-placeholder="Search" 
                                        name="category" 
                                        id="example-select">
                                    <option value="0" {{ $search['category'] == 0 ? 'selected' : '' }}>All Categories</option>
                                    @foreach (\App\Business::find(get_b())->x_categories as $expenseCat)
                                        <option value="{{ $expenseCat->id }}" {{ $search['category'] == $expenseCat->id ? 'selected' : '' }}>
                                            {{ $expenseCat->name }}
                                        </option>
                                    @endforeach
                                </select>

                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="q" value="{{ $search['q'] }}"
                                        class="form-control m-1 w-100" placeholder="@lang('general.Type here to search')...">
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group mx-sm-3 mb-2">
                                        <div class="input-group" data-date="01/01/2014" data-date-format="dd/mm/yyyy">
                                            <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                                class="form-control m-1" name="from">
                                            <span class="input-group-addon m-1 d-flex align-items-center">To</span>
                                            <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                                class="form-control m-1" name="to">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-right d-flex align-items-start mb-4 mt-md-0">
                                    <button class="btn btn-danger btn-md m-1 third"
                                        type="submit">@lang('general.Filter')</button>
                                </div>

                                <div class=" align-items-center mb-2 ">

                                </div>
                            </div>
                        </form>
                    </div>

                </div>
                <div id="layout" class="table-responsive">
                    <table class="table table-centered mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>SN</th>
                                <th>@lang('general.Category')</th>
                                <th>Title</th>
                                <th>Amount</th>
                                <th>@lang('general.Actual Date')</th>
                                <th>@lang('general.Inserted Date')</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                            @endphp

                            @foreach ($expenses as $k => $expense)
                                <tr>
                                    <td>
                                        {{ $k + 1 }}
                                    </td>
                                    <td>{{ $expense->category ? $expense->category->name : "None" }}</td>
                                    <td>{{ $expense->title }}</td>
                                    @php
                                        $total += $expense->amount;
                                    @endphp
                                    <td>{{ App\Helpers\CurrencyConverter::convert($expense->amount) }}</td>
                                    <td>
                                        {{ $expense->created_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        {{ $expense->updated_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        @if (\Auth::user()->hasPermissions(get_b(), 'delete_expenses'))
                                            <button data-toggle="modal" data-target="#modals{{ $expense->id }}"
                                                class="btn btn-outline-light action-icon text-red">
                                                <span>@lang('general.Delete')</span> <i class="mdi mdi-trash-can"></i>
                                            </button>
                                        @endif
                                        <div class="modal fade" id="modals{{ $expense->id }}" role="dialog">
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
                                                        {!! Form::open(['method' => 'DELETE', 'route' => ['user.expenses.show', $expense->slug]]) !!}
                                                        <div class="form-group">
                                                            {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                        </div>
                                                        {!! Form::close() !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('user.expenses.show', $expense->slug) }}"
                                            class="btn btn-outline-light action-icon">
                                            <span>@lang('general.View')</span> <i
                                                class="mdi mdi-arrow-right-bold-circle"></i></a>
                                    </td>
                                    {{-- <td>
                                        <a href="{{ route('user.expenses.show', $expense->slug) }}" class="action-icon">
                                            <span>View</span><i class="mdi mdi-arrow-right-bold-circle"></i></a>
                                    </td> --}}
                                </tr>
                            @endforeach

                            <tr>
                                <th></th>
                                <th>@lang('general.Total')</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                {{--                                <th>Payment Status</th> --}}
                                <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                    {{ App\Helpers\CurrencyConverter::convert($total) }}</th>
                                <th style="width: 125px;"></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col -->
    </div>

    <div class="d-none">
        <div id="print" class="table-responsive print-content">
            <table style="font-size: 35px; font-family: monospace;" class="table table-centered mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>SN</th>
                        <th>@lang('general.Category')</th>
                        <th>Title</th>
                        <th>Amount</th>
                        <th>@lang('general.Actual Date')</th>
                        <th>@lang('general.Inserted Date')</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                    @endphp

                    @foreach ($expenses as $k => $expense)
                        <tr>
                            <td>
                                {{ $k + 1 }}
                            </td>
                            <td>{{ $expense->category ? $expense->category->name : "None" }}</td>
                            <td>{{ $expense->title }}</td>
                            @php
                                $total += $expense->amount;
                            @endphp

                            <td>
                                {{ $expense->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $expense->updated_at->format('d/m/Y') }}
                            </td>
                            <td>{{ App\Helpers\CurrencyConverter::convert($expense->amount) }}</td>

                        </tr>
                    @endforeach

                    <tr>
                        <th></th>
                        <th>@lang('general.Total')</th>
                        <th></th>
                        <th></th>
                        <th style="float: right;">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} </th>
                        <th>{{ App\Helpers\CurrencyConverter::convert($total) }}</th>
                        <th style="width: 125px;"></th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @if (\Auth::user()->hasPermissionTo(get_b(), 'create_products'))
        <div id="import" class="modal-demo">
            <button type="button" class="close" onclick="Custombox.modal.close();">
                <span>&times;</span><span class="sr-only">@lang('general.Close')</span>
            </button>
            <h4 class="custom-modal-title">@lang('vendor/shop/purchase/index.Import Expense')</h4>
            <div class="custom-modal-text text-left">
                <form method="post" action="" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="form-control" value="1" required name="action" id="action">
                    <div class="form-group">
                        <p>
                            <strong class="text-danger">@lang('general.NOTE') :</strong>
                            @lang('vendor/shop/purchase/index.File must be downloaded from another shop.')
                        </p>
                    </div>

                    <div class="form-group">
                        <label for="file">@lang('general.Select file')</label>
                        <input type="file" class="form-control" required name="file" id="file">
                    </div>

                    <div class="text-right">
                        <button type="button" class="btn btn-danger waves-effect waves-light m-l-10"
                            onclick="Custombox.modal.close();">@lang('general.Cancel')</button>
                        <button type="submit"
                            class="btn btn-success waves-effect waves-light">@lang('general.Import')</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
    <div class="row">
        <div class="col-12">
            {{ $expenses->withPath(url()->full())->links('vendor.pagination.default') }}
        </div> <!-- end col-->
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

    @if ($onboardStatus == 0)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var intro = introJs().setOptions({
                    steps: [{
                            title: '@lang('onboarding.Welcome to the expenses page')',
                            intro: '@lang('onboarding.Follow the steps provided to know how to better handle this page')'
                        },
                        {
                            element: document.querySelector('.first'),
                            title: '@lang('onboarding.Record new expense')',
                            intro: '@lang('onboarding.You can create new expense here, click the button to create a new expense')'
                        },
                        {
                            element: document.querySelector('.second'),
                            title: '@lang('onboarding.Select expense range')',
                            intro: '@lang('onboarding.Set expense range for filtering')'
                        },
                        {
                            element: document.querySelector('.third'),
                            title: '@lang('onboarding.Filter expense')',
                            intro: '@lang('onboarding.You can view your expense for a choosen date range')'
                        },

                        {
                            element: document.querySelector('.last'),
                            title: '@lang('onboarding.Print expense')',
                            intro: '@lang('onboarding.You can print this expense page by clicking on this button')'
                        },
                        {
                            element: document.querySelector('.forth'),
                            title: '@lang('onboarding.Import new epense')',
                            intro: '@lang('onboarding.You can import new expense here')'
                        },
                        {
                            element: document.querySelector('.firth'),
                            title: '@lang('onboarding.Export Expense')',
                            intro: '@lang('onboarding.You can export expense records here')'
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
                        type: 'expense'
                    }
                    const url = './expense-onboarding';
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

@section('script')
    <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
    <script>
        @if (count($errors) > 0)
            $('#custom-modal').modal('show');
        @endif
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

                '                    </div>' +
                '                    <div class="float-right">' +
                '                        <h4 class="m-0 d-print-none">Expense Invoice</h4>' +
                '                    </div>' +
                '                </div>' +
                '               <div class="row">' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <p><b>Shop Name: {{ \App\Business::find(get_b())->name }}</b></p>' +
                '                            <p><b>Shop Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                '                            <p><b>Shop Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                '                            <p><b>Printed Date: {{ \Carbon\Carbon::now()->format('d M Y') }}</b></p>' +
                '                        </div>' +
                '' +
                '                    </div><!-- end col -->')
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
