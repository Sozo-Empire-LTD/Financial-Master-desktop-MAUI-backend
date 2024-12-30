@extends('layout.vendor')
@section('section')
{{--    <x-bread stitle="Purchases" route="user.shop.purchase.index" :title="$title"/>--}}

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="filter">
                    <div class="row">
{{--                        <div class="col-md-6 col-sm-12 mb-2">--}}
{{--                            <div class="d-flex">--}}
{{--                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"--}}
{{--                                        title="Filter results" type="button" data-toggle="collapse"--}}
{{--                                        data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">--}}
{{--                                    <i class="fa fa-search"></i>--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-md-6 col-sm-12">
                            <div class=" align-items-center">
{{--                                <small>page {{ $purchase_orders->currentPage() }} of {{ $purchase_orders->lastPage() }} result</small>--}}
{{--                                <a href="{{route('user.shop.purchase.purchaseTable')}}" class="btn btn-info waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-table mr-1"></i><span class="visible-xs-inline-block">Purchase Table</span></a>--}}
                                <form action="{{route('user.shop.purchase_order.store')}}" method="post"    enctype="multipart/form-data">
                                    @csrf

                                    <button type="submit" class="btn btn-danger waves-effect waves-light mb-2 mx-2"><i class="mdi mdi-basket mr-1"></i> Add</button>
                                    <button type="button" onclick="print()" class="btn btn-light waves-effect mb-2">@lang("general.Print")</button>

                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="collapse {{ $search['q'] ? 'show' : ''}}" id="collapseFilter">
                        <form action="{{ route('user.shop.purchase.index') }}">
                            <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                            <div class="row">
                                <div class="col-md-5">
                                    <input type="text" name="q" value="{{ $search['q'] }}" class="form-control"
                                           placeholder="@lang("general.Type here to search")...">
                                </div>

                                <div class="col-md-5">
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
                                <th>@lang("general.Status")</th>
                                <th>@lang("general.Date")</th>
                                <th>@lang("general.Total")</th>
                                <th style="width: 125px;">@lang("general.Action")</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php
                            $total = 0;
                        @endphp

                            @foreach($purchase_orders as $k=>$purchase_order)
                                <tr>
                                    <td>
                                        {{$k+1}}
                                    </td>
                                    <td>
                                        @if($purchase_order->status == 'PENDING')
                                            <span class="badge badge-warning px-3">{{$purchase_order->status}}</span>
                                        @else
                                            <a href="{{route('user.shop.purchase_order.show',$purchase_order->id)}}" class="btn btn-outline-light action-icon">
                                                <span class="badge badge-success px-3">{{$purchase_order->status}}</span>    <i  class="mdi mdi-arrow-right-bold-circle"></i></a>
                                        @endif
                                    </td>
{{--                                    <td><a href="{{route('user.shop.purchase_order.show',$purchase_order->id)}}" class="text-body font-weight-bold">{{$purchase_order->supplier}}</a> </td>--}}
                                    <td>
                                        {{$purchase_order->updated_at->format('d/m/Y')}}
                                    </td>
                                    <td>
                                        @php
                                            $total += $purchase_order->total;
                                        @endphp
                                        {{format_number(App\Helpers\CurrencyConverter::convert($purchase_order->total))}}
                                    </td>
                                    <td>
                                        @if (Auth::user()->hasPermissions(get_b(), 'delete_transactions' && \Auth::user()->isAdmin()))
                                        <button  data-toggle="modal" data-target="#modals{{ $purchase_order->id }}"  class="btn btn-outline-light action-icon text-red">
                                            <span>@lang("general.Delete")</span>    <i  class="mdi mdi-trash-can"></i></button>
                                        @endif
                                        <div class="modal fade" id="modals{{ $purchase_order->id }}" role="dialog">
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
                                                        {!! Form::open(['method'=>'DELETE', 'route' => ['user.shop.purchase_order.destroy', $purchase_order->id] ]) !!}
                                                        <div class="form-group">
                                                            {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                        </div>
                                                        {!! Form::close() !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{route('user.shop.purchase_order.show',$purchase_order->id)}}" class="btn btn-outline-light action-icon">
                                            <span>View</span>    <i  class="mdi mdi-arrow-right-bold-circle"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        <tr>
                            <th></th>
                            <th>@lang("general.Total")</th>
                            <th></th>
                            {{--                                <th>Payment Status</th>--}}
                            <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{format_number(App\Helpers\CurrencyConverter::convert($total))}}</th>
                            <th style="width: 125px;"></th>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="container">
                    {{$purchase_orders->links('vendor.pagination.default')}}
                </div>
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col -->
</div>
<!-- end row -->

{{--    <div class="d-none">--}}
{{--        <div id="print" class="table-responsive">--}}
{{--            <table class="table table-centered mb-0">--}}
{{--                <thead class="thead-light">--}}
{{--                <tr>--}}
{{--                    <th>SN</th>--}}
{{--                    <th>@lang("general.Supplier")</th>--}}
{{--                    <th>@lang("general.Products")</th>--}}
{{--                    <th>@lang("general.Actual Date")</th>--}}
{{--                    <th>@lang("general.Inserted Date")</th>--}}
{{--                    <th>@lang("general.Total")</th>--}}
{{--                </tr>--}}
{{--                </thead>--}}
{{--                <tbody>--}}
{{--                @php--}}
{{--                    $total = 0;--}}
{{--                @endphp--}}
{{--                @foreach($purchase_orders as $k=>$purchase_orders)--}}
{{--                    <tr>--}}
{{--                        <td>--}}
{{--                            {{$k+1}}--}}
{{--                        </td>--}}
{{--                        <td>{{$purchase_orders->supplier}}</td>--}}
{{--                        <td>--}}
{{--                            @foreach($purchase_orders->purchaseProduct()->paginate(5) as $product)--}}
{{--                                @if($product->product)--}}
{{--                                 {{$product->product->name}}--}}
{{--                                @endif--}}
{{--                            @endforeach--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                            {{$purchase_orders->created_at->format('d/m/Y')}}--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                            {{$purchase_orders->updated_at->format('d/m/Y')}}--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                            @php--}}
{{--                                $total += $purchase_orders->amount;--}}
{{--                            @endphp--}}
{{--                            {{$purchase_orders->amount}}--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                @endforeach--}}
{{--                <tr>--}}
{{--                    <th></th>--}}
{{--                    <th>@lang("general.Total")</th>--}}
{{--                    <th></th>--}}
{{--                    <th></th>--}}
{{--                    <th></th>--}}
{{--                    --}}{{--                                <th>Payment Status</th>--}}
{{--                    <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{$total}}</th>--}}
{{--                    <th style="width: 125px;"></th>--}}
{{--                </tr>--}}
{{--                </tbody>--}}
{{--            </table>--}}
{{--        </div>--}}
{{--    </div>--}}
@endsection

@section('extrascript')
    @if(Session::has('success'))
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
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            w.document.write('<div class="clearfix">' +
                '                    <div class="float-left">' +
                '                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">' +
                '                    </div>' +
                '                    <div class="float-right">' +
                '                        <h4 class="m-0 d-print-none">Purchase Order</h4>' +
                '                    </div>' +
                '                </div>' +
                '' +
                '                <div class="row">' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <p><b>Shop Name: {{\App\Business::find(get_b())->name}}</b></p>' +
                '                            <p><b>Shop Address: {{\App\Business::find(get_b())->address}}</b></p>' +
                '                            <p><b>Shop Phone: {{\App\Business::find(get_b())->phone}}</b></p>' +
                '                            <p><b>Printed Date: {{\Illuminate\Support\Carbon::now()->toDayDateTimeString()}}</b></p>' +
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

