@extends('layout.vendor')
@section('section')
    <x-bread stitle="Cashier" route="user.shop.sales.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">@lang('general.Order Invoice')</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mt-3">
                            <p><b>@lang('general.Shop Name'): {{ $sales->business->name }}</b></p>
                            <p><b>@lang('general.Shop Address'): {{ $sales->business->address }}</b></p>
                            <p><b>@lang('general.Shop Phonezz'): {{ $sales->business->phone }}</b></p>
                            <p><b>@lang('general.Client Name'): {{ $sales->client_name }}</b></p>
                        </div>
                        @if ($sales->status === 'Awaiting Approval')
                            <div class="form-group col-lg-4">
                                <label for="given" class="col-form-label">@lang('general.Amount Given')</label>
                                <input id="given" type="text" onchange="changeBalance(this.value)" on
                                    onkeypress="changeBalance(this.value)" class="form-control"
                                    placeholder="@lang('general.Amount Given')">
                            </div>
                            <div class="form-group col-lg-4">
                                <label for="balance" class="col-form-label">@lang('general.Balance')</label>
                                <input id="balance" readonly type="text" class="form-control"
                                    placeholder="@lang('general.Balance')">
                            </div>
                        @endif

                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3">
                            <img class="d-flex align-self-center mr-3 rounded-circle"
                                src="{{ route('image.render', $sales->business->logo) }}"
                                onerror="this.onerror=null; this.src='{{ url('/assets') }}/images/avatar.png'"
                                height="150">
                        </div>
                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3 float-right">
                            <p class="m-b-10"><strong>@lang('general.Actual Date') : </strong>
                                {{ $sales->created_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>@lang('general.Recorded Date') : </strong>
                                {{ $sales->updated_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>@lang('general.Sales Time') : </strong> {{ $sales->created_at->format('H:i') }}
                            <p class="m-b-10"><strong>@lang('general.Sales Status') : </strong> {{ $sales->status }}</p>

                            {{-- <p class="m-b-10"><strong>Sales Status : </strong> <x-status :status="$sales->status"/></p> --}}
                            <p class="m-b-10"><strong>@lang('general.Sales Id'). : </strong> <span
                                    class="float-center">{{ $sales->id }}</span></p>
                            <p class="m-b-10"><strong>@lang('general.Agent Name'). : </strong> <span
                                    class="float-center">{{ ucwords($sales->user->first_name) }}
                                    {{ ucwords($sales->user->last_name) }}</span></p>

                            <br />
                            @if ($sales->status === 'Awaiting Approval')
                                <div class="container">
                                    <a href="{{ url('accept_order', $sales->id) }}" class="btn btn-success"
                                        style="width: 75px;">@lang('general.Approve')</a>
                                    <a href="{{ url('deny_order', $sales->id) }}" class="btn btn-secondary"
                                        style="width: 75px;">@lang('general.Deny')</a>
                                    <a href="{{ url('cancel_order', $sales->id) }}" class="btn btn-danger"
                                        style="width: 75px;">@lang('general.Cancel')</a>
                                </div>
                            @endif


                        </div>

                    </div><!-- end col -->
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table mt-4 table-centered">
                                <thead>
                                    <tr>
                                        <th style="width: 10%">#</th>
                                        <th>@lang('general.Item')</th>
                                        <th style="width: 10%">@lang('general.Quantity')</th>
                                        <th style="width: 10%">@lang('general.Price')</th>
                                        <th style="width: 10%" class="text-right">@lang('general.Total')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    @foreach ($sales->salesProduct as $product)
                                        @if ($product->product)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>
                                                    <a class="pr-2"
                                                        href="{{ route('user.shop.products.show', $product->product->slug) }}">
                                                        <img class="rounded-circle"
                                                            src="{{ route('image.render', $product->product->image ? $product->product->image : '') }}"
                                                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                                                            height="32" />
                                                    </a>

                                                    <b>{{ $product->product->name }}</b>
                                                </td>
                                                <td>{{ $product->quantity }}</td>
                                                <td>XAF {{ $product->price }}</td>
                                                <td class="text-right">XAF
                                                    {{ $product->price * $product->quantity }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-sm-12">
                        <div class="float-right">
                            <h3>XAF
                                <input id="sales_total" value="{{ $sales->total() }}" class="d-none" />
                                {{ $sales->total() }}
                            </h3>

                        </div>
                        <div class="clearfix"></div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="mt-4 mb-1">
                    <div class="text-right d-print-none">
                        @if (\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sales->created_at->isToday())
                            <a href="{{ route('user.shop.sales.edit', $sales->slug) }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                @lang('general.Edit')</a>
                        @elseif(\App\Business::find(get_b())->isMine())
                            <a href="{{ route('user.shop.sales.edit', $sales->slug) }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                @lang('general.Edit')</a>
                        @endif
                        <button onclick="print()" class="btn btn-primary waves-effect waves-light"><i
                                class="mdi mdi-printer mr-1"></i> @lang('general.Print')</button>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
     @if ($sale->status === 'Paid')
        <div class="d-none">
            <div id="print" class="table-responsive print-content">
                <div style="font-size: 70px; font-weight: bold; font-family: monospace; ">
                    ============================
                </div>
                <table style="font-size: 70px; font-family: monospace; " class="table table-bordered table-centered mb-0">
                    <thead class="thead-light">
                        <tr>
                            {{--                <th>SN</th> --}}
                            {{--                        <th>@lang("general.Client Name")</th> --}}
                            <th>@lang('general.Product')</th>
                            {{--                <th>@lang("general.Actual Date")</th> --}}
                            <th>#</th>
                            <th>@lang('general.Price')</th>
                            <th>@lang('general.Total')</th>
                        </tr>
                        <tr>
                            <th colspan="4"> ----------------------------</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = 0;
                        @endphp
                        @foreach ($sales_item as $k => $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td style="font-size: 70px; font-family: monospace; ">{{ $item->quantity }} </td>
                                {{--                    <td> --}}
                                {{--                        {{$item->created_at->format('d/m/Y')}} --}}
                                {{--                    </td> --}}

                                <td style="font-size: 70px; font-family: monospace; ">
                                    @php
                                        $total += $item->price * $item->quantity;
                                    @endphp
                                    {{ $item->price }}
                                </td>
                                <td style="font-size: 70px; font-family: monospace; ">
                                    {{ $item->price * $item->quantity }}
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4">----------------------------</td>
                        </tr>
                        <tr>
                            <th>@lang('general.Total')</th>
                            <th></th>
                            <th style="font-size: 70px; font-family: monospace; " colspan="2">XAF {{ $total }}
                            </th>
                        </tr>
                        <tr>
                            <th style="font-size: 70px; font-family: monospace; " colspan="4">
                                ============================</th>
                        </tr>
                        @if ($sale->debt != null)
                            <tr>
                                <th>@lang('general.Amount Payed')</th>
                                <th></th>
                                <th></th>
                                <th>XAF {{ $sale->debt->paid }}</th>
                            </tr>
                        @endif
                        @if ($sale->debt != null && $sale->debt->company != null)
                            <tr>
                                <th>@lang('general.Insurance')</th>
                                <th></th>
                                <th></th>
                                <th>{{ $sale->debt->customer->percentage }}%</th>
                            </tr>
                        @elseif($sale->debt != null && $sale->debt->company == null)
                            <tr>
                                <th>@lang('general.Debt')</th>
                                <th></th>
                                <th></th>
                                <th>XAF -{{ $total - $sale->debt->paid }}</th>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <div style="font-size: 50px; font-family: monospace; " class="row">
                    <div class="col-md-12">
                        &copy;
                        <script>
                            let CurrentYear = new Date().getFullYear();
                            document.write(CurrentYear)
                        </script> Sozo Empire Ltd. All Rights Reserved.
                    </div>

                </div>
            </div>
        </div>
    @endif

@endsection

@section('script')
    <script>
        function print1() {
            var printContents = $('#layout').html();
            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('</head><body>');
            w.document.write(printContents);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }

        function print() {
            var printContents = $('#print').html();



            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/xeus.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            if ($sale != null) {

                w.document.write('<div class="clearfix">' +
                    '                    <div class="float-left">' +
                    {{--                '                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">' + --}} '                    </div>' +
                    '                    <div class="float-right">' +
                    // '                        <h4 class="m-0 d-print-none">Sales Invoice</h4>' +
                    '                    </div>' +
                    '                </div>' +
                    '' +
                    '                <div style="font-size: 60px; font-family: monospace;"  class="row">' +
                    '                    <div class="col-md-8">' +
                    '                        <div class="mt-3">' +
                    '                            <p><b>{{ \App\Business::find(get_b())->name }}</b></p>' +
                    '                            <p><b>Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                    '                            <p><b>Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                    '                            <p><b>Date: {{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p>' +
                    '                        </div>' +
                    '' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('/assets/images/avatar.png') }}\'"  height="120">' + --}} '                        </div>' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                    </div><!-- end col -->' +
                    '                   </div>' +
                    '                     <div class="row">' +
                    '                    <div style="font-size: 60px; font-family: monospace;" class="col-md-8">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <p><b>Shop Name: {{\App\Business::find(get_b())->name}}</b></p>' + --}} {{-- '                            <p><b>Shop Address: {{\App\Business::find(get_b())->address}}</b></p>' + --}} {{-- '                            <p><b>Shop Phone: {{\App\Business::find(get_b())->phone}}</b></p>' + --}} '                            <p><b>Client: ' +
                    $sale.client_name + '</b></p>' +
                    '                            <p><b>Agent: {{ \Illuminate\Support\Facades\Auth::user()->first_name }} {{ \Illuminate\Support\Facades\Auth::user()->last_name }}</b></p>' +
                    '                        </div>' +
                    '' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('/assets/images/avatar.png') }}\'"  height="120">' + --}} '                        </div>' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                    </div><!-- end col -->' +
                    '                </div>')
                {{--            w.document.write('<h2 class="mt-4">{{$title}}</h2>'); --}}
            }
            w.document.write(printContents);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }

        function changeBalance() {
            let given_amount = $('#given').val();
            let sales_total = $('#sales_total').val();
            let balance = (given_amount - sales_total);
            $('#balance').val(balance)
        }
    </script>
@endsection
