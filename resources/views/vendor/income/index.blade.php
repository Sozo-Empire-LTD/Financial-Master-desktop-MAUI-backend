@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection
@section('section')
    <x-bread stitle="Income" route="user.income.index" :title="$title" />

    <div class="row">

        <div class="col-xl-12 order-xl-2 order-1x">
            <div class="card-box">
                <h4 class="header-title mb-3">Recent Income</h4>
                <div class="filter">
                    <div class="row">
                        <div class="col-md-3 col-sm-12 mb-1 mt-1">
                            <div class="d-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2 forth"
                                    title="Filter results" type="button" data-toggle="collapse"
                                    data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="mdi mdi-filter"></i>
                                </button>
                                <div class="dropdown firth">
                                    <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                    <div class="dropdown-menu w-25 forth" aria-labelledby="resultCount">
                                        <a class="dropdown-item"
                                            href="{{ route('user.income.index', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.income.index', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.income.index', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.income.index', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 col-sm-12 mb-1">
                            <div class=" align-items-center">
                                <small>@lang('general.page') {{ $incomes->currentPage() }} of {{ $incomes->lastPage() }}
                                    @lang('general.result')</small>



                                <a type="button" href="{{ route('user.income.create') }}"
                                    class="btn btn-danger waves-effect waves-light ml-2 first"><i
                                        class="mdi mdi-plus-circle mr-1"></i>
                                    Record Income </a>
                                <a href="#import" data-animation="fadein" data-plugin="custommodal"
                                    data-overlaycolor="#38414a" class="btn btn-success waves-effect m-1 waves-light second"
                                    title="Import products">
                                    <i class="mdi mdi-import mr-1"></i> @lang('general.Import')</a>
                                <a href="{{ route('user.shop.export_income') }}"
                                    class="btn btn-primary waves-effect m-1 waves-light third" title="Export Income">
                                    <i class="mdi mdi-export mr-1"></i> @lang('general.Export')</a>

                                <button type="button" onclick="print()" title="Print income"
                                    class="btn btn-light btn-md m-1 last">@lang('general.Print')</button>


                            </div>
                        </div>
                    </div>
                    <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                        <form action="{{ route('user.income.index') }}">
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
                                @foreach (\App\Business::find(get_b())->i_categories as $expenseCat)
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
                                    <div class="form-group mx-sm-1 mb-2">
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
                        </form>

                    </div>

                </div>



                <div id="layout" class="table-responsive">
                    <table class="table table-centered mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>SN</th>
                                <th>@lang('general.Category')</th>
                                <th>@lang('general.Title')</th>
                                <th>@lang('general.Amount')</th>
                                <th>@lang('general.Actual Date')</th>
                                <th>@lang('general.Inserted Date')</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                            @endphp
                            @foreach ($incomes as $k => $income)
                                <tr>
                                    <td>
                                        {{ $k + 1 }}
                                    </td>
                                  
                                    <td>{{ $income->category ? $income->category->name : "None" }}</td>

                      
                                    <td>{{ $income->title }}</td>
                                    @php
                                        $total += $income->amount;
                                    @endphp
                                    <td>{{ format_number(App\Helpers\CurrencyConverter::convert($income->amount)) }}</td>
                                    <td>
                                        {{ $income->created_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        {{ $income->updated_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        @if (\Auth::user()->hasPermissions(get_b(), 'delete_income'))
                                            <button data-toggle="modal" data-target="#modals{{ $income->id }}"
                                                class="btn btn-outline-light action-icon text-red">
                                                <span>@lang('general.Delete')</span> <i class="mdi mdi-trash-can"></i>
                                            </button>
                                        @endif
                                        <div class="modal fade" id="modals{{ $income->id }}" role="dialog">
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
                                                        {!! Form::open(['method' => 'DELETE', 'route' => ['user.income.show', $income->slug]]) !!}
                                                        <div class="form-group">
                                                            {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                        </div>
                                                        {!! Form::close() !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('user.income.show', $income->slug) }}"
                                            class="btn btn-outline-light action-icon">
                                            <span>@lang('general.View')</span> <i
                                                class="mdi mdi-arrow-right-bold-circle"></i></a>

                                    </td>

                                </tr>
                            @endforeach
                            <tr>
                                <th></th>
                                <th>@lang('general.Total')</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                {{-- <th>Payment Status</th> --}}
                                <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ format_number($total) }}</th>
                                <th style="width: 125px;"></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div> <!-- end card-box-->
    </div> <!-- end col -->


    <div class="d-none">
        <div id="print" class="table-responsive print-content">
            <table style="font-size: 35px; font-family: monospace;" class="table table-centered mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>SN</th>
                        <th>@lang('general.Category')</th>
                        <th>@lang('general.Title')</th>
                        <th>@lang('general.Amount')</th>
                        <th>@lang('general.Actual Date')</th>
                        <th>@lang('general.Inserted Date')</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($incomes as $k => $income)
                        <tr>
                            <td>
                                {{ $k + 1 }}
                            </td>
                            <td>{{ $income->category ? $income->category->name : "None" }}</td>

                            <td>{{ $income->title }}</td>
                            @php
                                $total += $income->amount;
                            @endphp

                            <td>
                                {{ $income->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $income->updated_at->format('d/m/Y') }}
                            </td>
                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($income->amount)) }}</td>

                        </tr>
                    @endforeach
                    <tr>
                        <th></th>
                        <th>@lang('general.Total')</th>
                        <th></th>
                        <th></th>
                        <th style="float: right;">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}</th>

                        <th> {{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</th>

                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @if (\Auth::user()->hasPermissionTo(get_b(), 'create_income'))
        <div id="import" class="modal-demo">
            <button type="button" class="close" onclick="Custombox.modal.close();">
                <span>&times;</span><span class="sr-only">@lang('general.Close')</span>
            </button>
            <h4 class="custom-modal-title">@lang('vendor/shop/purchase/index.Import Income')</h4>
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
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            {{ $incomes->withPath(url()->full())->links('vendor.pagination.default') }}
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

    @if ($onboardStatus == 0)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var intro = introJs().setOptions({
                    steps: [{
                            title: '@lang('onboarding.Welcome to the income page')',
                            intro: '@lang('onboarding.Follow the steps provided to know how to better handle this page')'
                        },
                        {
                            element: document.querySelector('.first'),
                            title: '@lang('onboarding.Record new income')',
                            intro: '@lang('onboarding.You can create new income here, click the button to create a new income')'
                        },
                        {
                            element: document.querySelector('.second'),
                            title: '@lang('onboarding.Import new income')',
                            intro: '@lang('onboarding.You can import new income here')'
                        },
                        {
                            element: document.querySelector('.third'),
                            title: '@lang('onboarding.Export new income')',
                            intro: '@lang('onboarding.You can export income records here')'
                        },
                        {
                            element: document.querySelector('.firth'),
                            title: '@lang('onboarding.Select income range')',
                            intro: '@lang('Set income range for filtering')'
                        },
                        {
                            element: document.querySelector('.forth'),
                            title: '@lang('onboarding.Filter income')',
                            intro: '@lang('onboarding.You can view your income for a choosen date range')'
                        },
                        {
                            element: document.querySelector('.last'),
                            title: '@lang('onboarding.Print income')',
                            intro: '@lang('onboarding.You can print this income page by clicking on this button')'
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
                        type: 'income'
                    }
                    const url = './income-onboarding';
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
                '                        <h4 class="m-0 d-print-none">Income Invoice</h4>' +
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
