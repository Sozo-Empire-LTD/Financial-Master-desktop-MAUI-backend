@extends('layout.vendor')
@section('section')
    <x-bread stitle="Customers" route="user.shop.customers.index" :title="$title"/>

    <!-- end row -->

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="d-inline-flex align-items-center flex-nowrap mb-3">
                            <h4 class="">@lang("general.Customer Details")</h4>
                            <a href="{{route('user.shop.customers.edit', $customer->id)}}" class="btn btn-md btn-success border-radius-fix mx-2"><span><i class="fa fa-edit"></i></span>@lang("general.Edit")</a>
                        </div>

                        <div class="pl-xl-3 mt-3 mt-xl-0">
                            <h4 class="mb-2">{{$customer->name}}</h4>
                            <p class="text-muted mb-4">
                                {{$customer->description}}
                            </p>
                            @if($customer->company)
                                <h4 class="mb-2">@lang("general.Company Name") : <span class="text-muted mr-2"></span> <b>{{$customer->company->name}}</b></h4>
                            @else @endif

                        </div>
                    </div> <!-- end col -->
{{--                    <div class="col-xl-8">--}}
{{--                            <div class="d-flex align-items-center justify-content-between flex-nowrap">--}}
{{--                                <h4 class="">@lang("general.Company Members")</h4>--}}
{{--                                <button type="button" class="btn btn-md btn-success border-radius-fix mx-2" data-toggle="modal" data-target="#con-close-modal"><span><i class="fa fa-plus"></i></span>Add</button>--}}
{{--                             </div>--}}
{{--                            <div class="table-responsive mt-4">--}}
{{--                                <table class="table table-bordered table-centered mb-0">--}}
{{--                                    <thead class="thead-light">--}}
{{--                                    <tr>--}}
{{--                                        <th>SN</th>--}}
{{--                                        <th>@lang("general.Name")</th>--}}
{{--                                        <th>@lang("general.Percentage")</th>--}}
{{--                                        <th>@lang("general.Quantity")</th>--}}
{{--                                        <th>@lang("general.Price")</th>--}}
{{--                                    </tr>--}}
{{--                                    </thead>--}}
{{--                                    <tbody>--}}
{{--                                    @foreach($customers as $k=>$customer)--}}
{{--                                        <tr>--}}
{{--                                            <td>{{$k+1}} </td>--}}
{{--                                            <td>{{$customer->name}} </td>--}}
{{--                                            <td>{{$customer->percentage}}</td>--}}
{{--                                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{$type->item->C_quantity()}}</td>--}}
{{--                                            <td>--}}
{{--                                                <div class="progress-w-percent mb-0">--}}
{{--                                                    <span class="progress-value">{{$type->price}}</span>--}}
{{--                                                </div>--}}
{{--                                            </td>--}}
{{--                                        </tr>--}}
{{--                                    @endforeach--}}
{{--                                    </tbody>--}}
{{--                                </table>--}}
{{--                            </div>--}}

{{--                    </div> <!-- end col -->--}}
                </div>
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="header-title mb-3 text-capitalize">{{$sub_title}}</h4>

                <div class="filter">
                    <div class="row">
                        <div class="col-md-9 col-sm-12 mb-2">
                            <div class="d-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"
                                        title="Filter results" type="button" data-toggle="collapse"
                                        data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="mdi mdi-filter"></i>
                                </button>
                                <div class="dropdown">
                                    <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                    <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                        <a class="dropdown-item" href="{{ route('user.shop.customers.show', ['customer' => $customer->id,'limit' => 10,'type' => $search['type'], 'from'=>$search['from'], 'to'=>$search['to']]) }}">10</a>
                                        <a class="dropdown-item" href="{{ route('user.shop.customers.show', ['customer' => $customer->id,'limit' => 20,'type' => $search['type'], 'from'=>$search['from'], 'to'=>$search['to']]) }}">20</a>
                                        <a class="dropdown-item" href="{{ route('user.shop.customers.show', ['customer' => $customer->id,'limit' => 50,'type' => $search['type'], 'from'=>$search['from'], 'to'=>$search['to']]) }}">50</a>
                                        <a class="dropdown-item" href="{{ route('user.shop.customers.show', ['customer' => $customer->id,'limit' => 100,'type' => $search['type'], 'from'=>$search['from'], 'to'=>$search['to']]) }}">100</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <small>page 1 of 20 result</small>
                            <button type="button" onclick="print()" class="btn btn-light waves-effect ml-3">@lang("general.Print")</button>
                        </div>
                    </div>


                    <div class="collapse" id="collapseFilter">
                        <form action="{{ route('user.shop.customers.show', $customer->id) }}">
                            <div class="row">
{{--                                <div class="col-md-3">--}}
{{--                                    <div class="dropdown">--}}
{{--                                        <button class="btn w-100 btn-outline-primary flex-grow-1 px-2 btn-sm" id="resultCount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> {{ $search['type'] }} <i class=" ml-2 fa fa-angle-down"></i></button>--}}
{{--                                        <div class="dropdown-menu w-25" aria-labelledby="resultCount">--}}
{{--                                            <a class="dropdown-item" href="{{ route('user.shop.customers.show', ['customer' => $customer->id,'type' => 'sales','limit' => $search['limit'], 'from'=>$search['from'], 'to'=>$search['to']]) }}">@lang("general.Sales")</a>--}}
{{--                                            <a class="dropdown-item" href="{{ route('user.shop.customers.show', ['customer' => $customer->id,'type' => 'purchases','limit' => $search['limit'], 'from'=>$search['from'], 'to'=>$search['to']]) }}">@lang("general.Purchases")</a>--}}
{{--                                            <a class="dropdown-item" href="{{ route('user.shop.customers.show', ['customer' => $customer->id,'type' => 'defects','limit' => $search['limit'], 'from'=>$search['from'], 'to'=>$search['to']]) }}">@lang("general.Defects")</a>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

                                <div class="col-md-10">
                                    <div class="form-group mb-2">
                                        <div class="input-group">
                                            <input type="date" placeholder="From..." value="{{ $search['from'] }}" class="form-control " name="from">
                                            <span class="input-group-addon">To</span>
                                            <input type="date" placeholder="To..." value="{{ $search['to'] }}"  class="form-control " name="to">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1 text-right d-flex align-items-start justify-content-end">
                                    <button class="btn btn-danger btn-md" type="submit">@lang("general.Filter")</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="layout" class="table-responsive mt-4">
                    <table class="table table-bordered table-centered mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th>SN</th>
                            <th>@lang("general.Date")</th>
                            <th>@lang("general.Price")</th>
                            <th>@lang("general.Paid")</th>
                            <th>@lang("general.Status")</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($debts as $k=>$transaction)
                            <tr>
                                <td>{{$k+1}}</td>
                                <td>{{$transaction->updated_at->format('d/m/Y')}}<br/><b>{{$transaction->updated_at->format('H:i')}}</b> </td>
                                <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{format_number(App\Helpers\CurrencyConverter::convert($transaction->total))}}</td>
                                <td>
                                    <div class="progress-w-percent mb-0">
                                        <span class="progress-value">{{$transaction->paid}}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($transaction->status == 'PENDING')
                                        <span class="badge badge-info px-3">@lang("general.PENDING")</span>
                                    @else
                                        <span class="badge badge-success px-3">@lang("general.PAID")</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                {{$debts->withPath(url()->full())->links('vendor.pagination.default')}}

            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>



@endsection

@section('script')
    <script>
        @if(count($errors) > 0)
        $('#con-close-modal').modal('show');
        @endif

        function print() {
            var printContents = $('#layout').html();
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
