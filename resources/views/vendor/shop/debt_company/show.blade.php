@extends('layout.vendor')
@section('section')
    <x-bread stitle="Companies" route="user.shop.companies.index" :title="$title"/>

    <!-- end row -->

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="d-inline-flex align-items-center flex-nowrap mb-3">
                            <h4 class="">@lang("general.Company Details")</h4>
                            <a href="{{route('user.shop.companies.edit', $company->id)}}" class="btn btn-md btn-success border-radius-fix mx-2"><span><i class="fa fa-edit"></i></span>@lang("general.Edit")</a>
                        </div>

                        <div class="pl-xl-3 mt-3 mt-xl-0">
                            <h4 class="mb-2">{{$company->name}}</h4>
                            <p class="text-muted mb-4">
                                {{$company->description}}
                            </p>
                            <h4 class="mb-2">@lang("general.# Of Members") : <span class="text-muted mr-2"></span> <b>{{count($company->members)}}</b></h4>

                        </div>
                    </div> <!-- end col -->
                    <div class="col-xl-8">
                            <div class="d-flex align-items-center justify-content-between flex-nowrap">
                                <h4 class="">@lang("general.Company Members")</h4>
                                <button type="button" class="btn btn-md btn-success border-radius-fix mx-2" data-toggle="modal" data-target="#con-close-modal"><span><i class="fa fa-plus"></i></span>Add</button>
                             </div>
                            <div class="table-responsive mt-4">
                                <table class="table table-bordered table-centered mb-0">
                                    <thead class="thead-light">
                                    <tr>
                                        <th>SN</th>
                                        <th>@lang("general.Name")</th>
                                        <th>@lang("general.Percentage")</th>
{{--                                        <th>@lang("general.Quantity")</th>--}}
{{--                                        <th>@lang("general.Price")</th>--}}
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($customers as $k=>$customer)
                                        <tr>
                                            <td>{{$k+1}} </td>
                                            <td>{{$customer->name}} </td>
                                            <td>{{$customer->percentage}}</td>
{{--                                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{$type->item->C_quantity()}}</td>--}}
{{--                                            <td>--}}
{{--                                                <div class="progress-w-percent mb-0">--}}
{{--                                                    <span class="progress-value">{{$type->price}}</span>--}}
{{--                                                </div>--}}
{{--                                            </td>--}}
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                    </div> <!-- end col -->
                </div>
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>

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
                                        <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                            <a class="dropdown-item" href="{{ route('user.shop.companies.show', [$company->id, 'q'=>$search['q'], 'limit' => 10]) }}">10</a>
                                            <a class="dropdown-item" href="{{ route('user.shop.companies.show', [$company->id, 'q'=>$search['q'], 'limit' => 20]) }}">20</a>
                                            <a class="dropdown-item" href="{{ route('user.shop.companies.show', [$company->id, 'q'=>$search['q'], 'limit' => 50]) }}">50</a>
                                            <a class="dropdown-item" href="{{ route('user.shop.companies.show', [$company->id, 'q'=>$search['q'], 'limit' => 100]) }}">100</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class=" align-items-center">
                                    <small>page {{ $debts->currentPage() }} of {{ $debts->lastPage() }} result</small>
                                    {{--                                <a href="{{route('user.shop.purchase.purchaseTable')}}" class="btn btn-info waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-table mr-1"></i><span class="visible-xs-inline-block">Purchase Table</span></a>--}}
{{--                                    <a href="{{route('user.shop.customers.create')}}" class="btn btn-danger waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-basket mr-1"></i> Add</a>--}}
                                    <button type="button" onclick="print()" class="btn btn-light waves-effect mb-2">@lang("general.Print")</button>
                                </div>
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] ? 'show' : ''}}" id="collapseFilter">
                            <form action="{{ route('user.shop.companies.show', [$company->id, 'q'=>$search['q'], 'limit' => $search['limit']]) }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="form-group mx-sm-3 mb-2">
                                            <div class="input-group" data-date="01/01/2014" data-date-format="mm/dd/yyyy">
                                                <input type="date" placeholder="From..." value="{{ $search['from'] }}" class="form-control" name="from">
                                                <span class="input-group-addon">To</span>
                                                <input type="date" placeholder="To..." value="{{ $search['to'] }}"  class="form-control" name="to">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-right d-flex align-items-start justify-content-end">
                                        <button class="btn btn-danger btn-md" type="submit">@lang("general.Filter")</button>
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
                                <th>@lang("general.Name")</th>
                                <th>@lang("general.Company")</th>
                                <th>@lang("general.Paid")</th>
                                <th>@lang("general.Total")</th>
                                <th style="width: 125px;">@lang("general.Action")</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $total = 0;
                            @endphp

                            @foreach($debts as $k=>$debt)
                                <tr>
                                    <td>
                                        {{$k+1}}
                                    </td>
                                    <td><a href="{{route('user.shop.customers.show',$debt->customer->id)}}" class="text-body font-weight-bold">{{$debt->customer->name}}</a> </td>
                                    <td>
                                        @if($debt->company)<a href="{{route('user.shop.companies.show',$debt->company->id)}}" class="text-body font-weight-bold">{{ $debt->company->name }}</a> @endif
                                    </td>
                                    <td>
                                        {{ $debt->paid }}
                                    </td>
                                    <td>{{ $debt->total }}</td>
                                    <td>
                                        @if($debt->status === 'PENDING')
                                            <button  data-toggle="modal" data-target="#modals{{ $debt->id }}"  class="btn btn-outline-light action-icon text-success">
                                                <span>@lang("general.Paid")</span>    <i  class="mdi mdi-check"></i></button>
                                            <div class="modal fade" id="modals{{ $debt->id }}" role="dialog">
                                                <div class="modal-dialog">

                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header d-flex justify-content-between">
                                                            <h4 class="modal-title">@lang("general.Confirm action")</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>@lang("general.Are you sure about this ?")</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            {!! Form::open(['method'=>'GET', 'route' => ['user.shop.debts.pay', $debt->id] ]) !!}
                                                            <div class="form-group">
                                                                {!! Form::submit('Submit', ['class' => 'button btn-primary btn-md']) !!}
                                                            </div>
                                                            {!! Form::close() !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif
                                        <a href="{{route('user.shop.debts.show',$debt->id)}}" class="btn btn-outline-light action-icon">
                                            <span>View</span>    <i  class="mdi mdi-arrow-right-bold-circle"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            {{--                        <tr>--}}
                            {{--                            <th></th>--}}
                            {{--                            <th>@lang("general.Total")</th>--}}
                            {{--                            <th></th>--}}
                            {{--                            <th></th>--}}
                            {{--                            <th></th>--}}
                            {{--                            --}}{{--                                <th>Payment Status</th>--}}
                            {{--                            <th style="width: 125px;"></th>--}}
                            {{--                        </tr>--}}
                            </tbody>
                        </table>
                    </div>
                    <div class="container">
                        {{$debts->withPath(url()->full())->links('vendor.pagination.default')}}
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div>
    </div><!-- end col -->


@endsection

@section('script')
    <script>
        @if(count($errors) > 0)
        $('#con-close-modal').modal('show');
        @endif

        function print() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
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
                '                            <p><b>Shop Name: {{\App\Business::find(get_b())->name}}</b></p>' +
                '                            <p><b>Shop Address: {{\App\Business::find(get_b())->address}}</b></p>' +
                '                            <p><b>Shop Phone: {{\App\Business::find(get_b())->phone}}</b></p>' +
                '                        </div>' +
                '' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('/assets/images/avatar.png') }}\'"  height="120">' +
                '                        </div>' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                    </div><!-- end col -->' +
                '                </div>')
            w.document.write('<h2 class="mt-4">{{$title}}</h2>');
            w.document.write(printContents);
            w.document.write(copyrightText);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' + 'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }
    </script>
@endsection
