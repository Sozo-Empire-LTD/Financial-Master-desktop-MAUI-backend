@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection
@section('section')
    <x-bread stitle="Expenses" route="user.expenses.index" :title="$title" />

    <div class="row">
        <div class="col-xl-12 order-xl-2 order-1x">
            <div class="card-box">
                <div class="d-flex align-items-center mb-2 justify-content-between">
                    <h4 class="header-title mb-3">Recent Expenses</h4>
                    <a class="btn btn-danger waves-effect waves-light" href="#custom-modal" data-animation="fadein" title="Record expenses" 
                        data-plugin="custommodal" data-overlaycolor="#38414a"><i class="mdi mdi-plus-circle mr-1"></i>
                        Record Expenses </a>
                </div>
                <div class="{{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('user.expenses.index') }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                                <div class="row mt-3">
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
                                        <button class="btn btn-danger btn-md m-1" type="submit">@lang('general.Filter')</button>

                                        <button type="button" onclick="print()"title="Print expenses" 
                                        class="btn btn-light btn-md m-1">@lang('general.Print')</button>
                                    </div>
                                </div>
                            </form>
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
                                    <td>{{ $expense->category->name }}</td>
                                    <td>{{ $expense->title }}</td>
                                    @php
                                        $total += $expense->amount;
                                    @endphp
                                    <td>{{ $expense->amount }}</td>
                                    <td>
                                        {{ $expense->created_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        {{ $expense->updated_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <button data-toggle="modal" data-target="#modals{{ $expense->id }}"
                                            class="btn btn-outline-light action-icon text-red">
                                            <span>@lang('general.Delete')</span> <i class="mdi mdi-trash-can"></i>
                                        </button>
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
                                <th>XAF {{ $total }}</th>
                                <th style="width: 125px;"></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col -->
    </div>

    <div id="custom-modal" class="modal-demo">
        <button type="button" class="close" onclick="Custombox.modal.close();">
            <span>&times;</span><span class="sr-only">@lang('general.Close')</span>
        </button>
        <div class="order-xl-1 order-2x">
            <div class="card-box mb-2">
                <form method="post" action="{{ route('user.expenses.store') }}">
                    @csrf
                    <div class="row">

                        <div class="col-lg-12">

                            <div class="form-group">
                                <label for="example-select">Expense Category</label>
                                <select class="form-control" name="expenses_category" id="example-select">
                                    <option selected disabled>--Select category--</option>
                                    @foreach (\App\Business::find(get_b())->x_categories as $expenseCat)
                                        <option value="{{ $expenseCat->id }}">{{ $expenseCat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label class="col-form-label">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="phone-number-1" class="col-form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control" id="phone-number-1"
                                        placeholder="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="phoneNumber2" class="col-form-label">@lang('general.Date')</label>
                                    <!--TODO: Set default date to today-->
                                    <input type="date" name="date" id="basic-datepicker" class="form-control"
                                        placeholder="yyyy-mm-dd">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="example-textarea">Note/Comment</label>
                                <textarea class="form-control" name="comment" id="example-textarea" rows="5"></textarea>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 text-center">
                            <button type="submit"
                                class="btn btn-primary waves-effect waves-light">@lang('general.Save')</button>
                        </div>

                    </div> <!-- end row-->
                </form>


            </div> <!-- end card-box-->


        </div>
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
                                    <td>{{ $expense->category->name }}</td>
                                    <td>{{ $expense->title }}</td>
                                    @php
                                        $total += $expense->amount;
                                    @endphp
                                    <td>{{ $expense->amount }}</td>
                                    <td>
                                        {{ $expense->created_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        {{ $expense->updated_at->format('d/m/Y') }}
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
                                <th>XAF {{ $total }}</th>
                                <th style="width: 125px;"></th>
                            </tr>
                        </tbody>
            </table>
        </div>
    </div>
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
                '                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">' +
                '                    </div>' +
                '                    <div class="float-right">' +
                '                        <h4 class="m-0 d-print-none">Expense Invoice</h4>' +
                '                    </div>' +
                '                </div>'+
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
