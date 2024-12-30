@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection
@section('section')
    <x-bread stitle="Purchases" route="user.shop.sales.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">@lang('general.Sales Invoice')</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mt-3">
                            <p><b>@lang('general.Shop Name'): {{ $sales->business->name }}</b></p>
                            <p><b>@lang('general.Shop Address'): {{ $sales->business->address }}</b></p>
                            <p><b>@lang('general.Shop Phone'): {{ $sales->business->phone }}</b></p>
                            <p><b>@lang('general.Client Name'): {{ $sales->client_name }}</b></p>
                        </div>
                        <br/><br/><br/>

                        @if($sales->type === 'SERVICE' && $sales->receipt === null  && $sales->status === 'Awaiting Approval' )
                        <button type="button" onclick="printa()" title="Print sales"
                        class="btn btn-light waves-effect mr-1 mb-2 last">@lang('general.Print')</button>

                        
                 
                            <a href="#custom-modal"  class="btn btn-blue waves-effect mr-1 mb-2 last"
                                    data-animation="fadein" data-plugin="custommodal" title="Upload Receipt"
                                    data-overlaycolor="#38414a"><i class="mdi mdi-plus-circle mr-1"></i>
                                    @lang('general.Upload Proof') </a>
                        
                        @else
                            <button type="button" onclick="print()" title="Print sales"
                            class="btn btn-light waves-effect mr-1 mb-2 last">@lang('general.Print')</button>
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
                            @if($sales->status === 'Paid' && $sales->verified_by)
                                <p class="m-b-10"><strong>@lang('general.Verified By') : </strong> {{ $sales->verifyUser->first_name }}{{ $sales->verifyUser->last_name }}</p>
                            @endif
                            @if($sales->status === 'Paid' && $sales->payment_method)
                                <p class="m-b-10"><strong>@lang('general.Payment Method') : </strong> {{ $sales->payment_method }}</p>
                            @endif

                            <p class="m-b-10"><strong>@lang('general.Sales Id'). : </strong> <span
                                    class="float-center">{{ $sales->id }}</span></p>
                            <p class="m-b-10"><strong>@lang('general.Agent Name'). : </strong> <span
                                    class="float-center">{{ ucwords($sales->user->first_name) }}
                                    {{ ucwords($sales->user->last_name) }}</span></p>

                            @if ($sales->type === 'SERVICE' && !empty($sales->salesService) && $sales->salesService->isNotEmpty() && $sales->status != 'Payment failed')
                                @if($sales->status != 'Paid' )
                                    <a href="{{ route('user.shop.sales.proforma', $sales->slug) }}" style="width:90%; text-decoration: none;">
                                        <button type="button" title="Print "  class="btn btn-light waves-effect mr-1 mb-2 last">
                                            @lang('general.Print Proforma Invoice')
                                        </button>
                                    </a>
                                    
                                    <a href="{{ route('user.shop.sales.servinvoice', $sales->slug) }}" style="width:100%; text-decoration: none;">
                                        <button type="button" title="Print invoice"  class="btn btn-blue waves-effect mr-1 mb-2 last">
                                        @lang('general.Print Invoice')
                                        </button>
                                    </a>
                                    
                                @endif
                         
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
                                    
                                    {{-- If salesProduct exists and is not empty, show Product columns --}}
                                    @if (!empty($sales->salesProduct) && $sales->salesProduct->isNotEmpty())
                                        <th>@lang('general.Item')</th>
                                        <th style="width: 10%">@lang('general.Quantity')</th>
                                        <th style="width: 10%">@lang('general.Price')</th>
                                        <th style="width: 10%" class="text-right">@lang('general.Total')</th>
                                    
                                    {{-- If salesService exists and is not empty, show Service columns --}}
                                    @elseif (!empty($sales->salesService) && $sales->salesService->isNotEmpty())
                                    <th>@lang('general.Service Name')</th>
                                    <th>@lang('general.Plan')</th>
                                    <th>@lang('general.Location')</th>
                                    <th>@lang('general.Duration')</th>
                                    <th>@lang('general.Start')</th>
                                    <th>@lang('general.End')</th>
                                    <th>@lang('general.Price')</th>
                                    <th>@lang('general.Discount')</th>
                                    <th>@lang('general.Total')</th>
                                    
                                    {{-- Default message when neither products nor services exist --}}
                                    @else
                                        <th colspan="4" class="text-center">@lang('general.No Items Found')</th>
                                    @endif
                                </tr>

                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>

                                    {{-- Case 1: If there are products in salesProduct --}}
                                    @if (!empty($sales->salesProduct) && $sales->salesProduct->isNotEmpty())
                                        @foreach ($sales->salesProduct as $product)
                                            @if ($product->product)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>
                                                        <a class="pr-2" href="{{ route('user.shop.products.show', $product->product->slug) }}">
                                                            <img class="rounded-circle"
                                                                src="{{ route('image.render', $product->product->image ? $product->product->image : '') }}"
                                                                onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                                                                height="32" />
                                                        </a>
                                                        <b>{{ $product->product->name }}</b>
                                                    </td>
                                                    <td>
                                                        <span>
                                                            {{ 
                                                                $product->product->unit->base_unit != null 
                                                                    ? ( 
                                                                        $product->product->unit->base_unit == 'box'
                                                                            ? ($product->quantity * $product->product->unit->box_unit)
                                                                            : (
                                                                                $product->product->unit->base_unit == 'pcs'
                                                                                    ? ($product->quantity * $product->product->unit->pcs_unit)
                                                                                    : ($product->quantity * $product->product->unit->kg_unit)
                                                                            )
                                                                    )
                                                                    : 'Pcs'
                                                            }}{{ $product->product->unit->base_unit ? $product->product->unit->base_unit : '' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                                        {{ format_number(App\Helpers\CurrencyConverter::convert($product->price)) }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                                        {{ format_number(App\Helpers\CurrencyConverter::convert($product->price * $product->quantity)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach

                                    {{-- Case 2: If there are no products in salesProduct, check salesService --}}
                                    @elseif (!empty($sales->salesService) && $sales->salesService->isNotEmpty())
                                        @foreach ($sales->salesService as $service)
                                            @if ($service->service)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>
                                                        <b>{{ $service->service->name }}</b>
                                                    </td>
                                                    <td>
                                                        <span>{{ $service->servicePlan->name}}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{ $service->location }}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{ $service->duration }}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{ \Carbon\Carbon::parse($service->start_date)->format('m/d/y H:i:s') }}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{ \Carbon\Carbon::parse($service->end_date)->format('m/d/y H:i:s') }}</span>
                                                    </td>

                                                    <td class="text-right">
                                                        {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                                        {{ format_number(App\Helpers\CurrencyConverter::convert($sales->amount)) }}
                                                    </td>
                                                    <td>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                                        {{ format_number(App\Helpers\CurrencyConverter::convert($sales->sale_discount))}}
                                                    </td>
                                                    <td>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                                        {{ format_number(App\Helpers\CurrencyConverter::convert($sales->amount + $sales->sale_discount)) }}
                                                    </td>
                                                   
                                                </tr>
                                            @endif
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center">No products or services found.</td>
                                        </tr>
                                    @endif
                                </tbody>

                            </table>
                        </div> <!-- end table-responsive -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-sm-12">
                        <div class="float-right">
                            <h3>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                {{ format_number(App\Helpers\CurrencyConverter::convert($sales->amount)) }}</h3>
                        </div>
                        <div class="clearfix"></div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="mt-4 mb-1">
                    <div class="text-right d-print-none">
                        @if (\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sales->created_at->isToday())
                            @if($sales->type != 'SERVICE')
                                <a href="{{ route('user.shop.sales.edit', $sales->slug) }}"
                                    class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                    @lang('general.Edit')</a>
                            @else
                                <a href="{{ route('user.shop.sales.editserv', $sales->slug) }}"
                                    class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                    @lang('general.Edit')</a>
                            @endif

                        @elseif(\App\Business::find(get_b())->isMine())
                            @if($sales->type != 'SERVICE')
                                    <a href="{{ route('user.shop.sales.edit', $sales->slug) }}"
                                        class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                        @lang('general.Edit')</a>
                                @else
                                    <a href="{{ route('user.shop.sales.editserv', $sales->slug) }}"
                                        class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                        @lang('general.Edit')</a>
                                @endif
                        @endif

                        @if ($sales->type === 'SERVICE' && $sales->status != 'Paid' && $sales->status != 'Payment failed')
                            <form action="{{ route('validateService', $sales->slug) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-success waves-effect waves-light">
                                    <i class="fa fa-edit mr-1"></i>
                                    @lang('general.Validate Sale')
                                </button>
                            </form>
                            <form action="{{ route('failedService', $sales->slug) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger waves-effect waves-light">
                                    <i class="fa fa-edit mr-1"></i>
                                    @lang('general.Order Failed')
                                </button>
                            </form>
                        @endif

                        
                      
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
    
    @if (!empty($sales->salesProduct) && $sales->salesProduct->isNotEmpty())
        @if ($sales)
            <div class="d-none">
                <div id="print" class="table-responsive print-content">
                    <div style="font-size: 70px; font-weight: bold; font-family: monospace; ">
                        ============================
                    </div>
                    <table style="font-size: 70px; font-family: monospace; "
                        class="table table-bordered table-sm table-centered table-striped mb-0 ">
                        <thead class="thead-dark table-group-divider">
                            <tr>
                                <th scope="col">@lang('general.Product')</th>
                                <th scope="col">@lang('general.Qty')</th>
                                <th scope="col">@lang('general.Price')</th>
                                <th scope="col">@lang('general.Total')</th>
                            </tr>
                            <tr>
                                <th scope="row" colspan="4"> ----------------------------</th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            @php
                                $total = 0;
                            @endphp
                            @foreach ($sales->salesProduct as $k => $item)
                                <tr>
                                    <td scope="row">{{ $item->product->name }}</td>
                                    <td style="font-size: 70px; font-family: monospace; ">
                                        {{ $item->quantity }} </td>
                                    <td style="font-size: 70px; font-family: monospace; ">
                                        @php
                                            $total += $item->price * $item->quantity;
                                        @endphp
                                        {{ format_number(App\Helpers\CurrencyConverter::convert($item->price)) }}
                                    </td>
                                    <td style="font-size: 70px; font-family: monospace; ">
                                        {{ format_number(App\Helpers\CurrencyConverter::convert($item->price * $item->quantity)) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td scope='row' colspan="4">----------------------------</td>
                            </tr>
                            <tr>
                                <th scope="col">@lang('general.Total')</th>
                                <th></th>
                                <th></th>
                                <th scope="col" style="font-size: 60px; font-family: monospace; " colspan="2">
                                    {{ App\Helpers\CurrencyConverter::convert($total) }}
                                    {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                </th>
                            </tr>
                            <tr>
                                <th scope="row" style="font-size: 70px; font-family: monospace; " colspan="4">
                                    ============================</th>
                            </tr>
                            @if ($sales->debt != null)
                                <tr>
                                    <th>@lang('general.Amount Payed')</th>
                                    <th></th>
                                    <th></th>
                                    <th>
                                        {{ App\Helpers\CurrencyConverter::convert($sales->debt->paid) }}
                                        {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                    </th>
                                </tr>
                            @endif
                            @if ($sales->debt != null && $sales->debt->company != null)
                                <tr>
                                    <th>@lang('general.Insurance')</th>
                                    <th></th>
                                    <th></th>
                                    <th>{{ $sales->debt->customer->percentage }}%</th>
                                </tr>
                            @elseif($sales->debt != null && $sales->debt->company == null)
                                <tr>
                                    <th>@lang('general.Debt')</th>
                                    <th></th>
                                    <th></th>
                                    <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} -
                                        {{ App\Helpers\CurrencyConverter::convert($total - $sales->debt->paid) }}</th>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        @endif
    @elseif (!empty($sales->salesService) && $sales->salesService->isNotEmpty())
        @if ($sales)
            <div class="d-none">
                <div id="print" class="table-responsive print-content">
                    <div style="font-size: 40px; font-weight: bold; font-family: monospace; ">
                    =========================================================
                    </div>
                    <table style="font-size: 40px; font-family: monospace; " class="table table-bordered table-centered mb-0">
                        <thead class="thead-light">
                            <tr style="width:80%;">
                                <th>@lang('general.Service Name')</th>
                                <th>@lang('general.Plan')</th>
                                <th>@lang('general.Location')</th>
                                <th>@lang('general.Duration')</th>
                                <th>@lang('general.Start')</th>
                                <th>@lang('general.End')</th>
                                <th>@lang('general.Total')</th>
                            </tr>
                            <tr>
                                <th colspan="7">---------------------------------------------------------</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                            @endphp
                            @foreach ($sales->salesService as $k => $item)
                                <tr>
                                    <td>{{ $item->service->name }}</td>
                                    <td style="font-size: 40px; font-family: monospace; ">
                                        {{ $item->name }} {{-- Display the selected service plan --}}
                                    </td>
                                    <td style="font-size: 40px; font-family: monospace; ">
                                        {{ $item->location }} 
                                    </td>
                                    <td style="font-size: 40px; font-family: monospace; ">
                                        {{ $item->duration }} 
                                    </td>
                                    <td style="font-size: 25px; font-family: monospace;">
                                        {{ \Carbon\Carbon::parse($item->startDate)->format('d-m-Y') }}
                                        <br/>
                                        {{ \Carbon\Carbon::parse($item->startDate)->format('H:i') }} 
                                    </td>
                                    <td style="font-size: 25px; font-family: monospace;">
                                        {{ \Carbon\Carbon::parse($item->endDate)->format('d-m-Y') }}
                                        <br/>
                                        {{ \Carbon\Carbon::parse($item->endDate)->format('H:i') }}
                                    </td>


                                    <td style="font-size: 40px; font-family: monospace; ">
                                        @php
                                            $total += floatval($item->price);
                                        @endphp
                                        {{ format_number(App\Helpers\CurrencyConverter::convert($item->price)) }} {{-- Price from the selected plan --}}
                                    </td>
                                
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="7">---------------------------------------------------------</td>
                            </tr>
                            <tr>
                                <th  colspan="6">@lang('general.Total')</th>
                            
                            
                                <th style="font-size: 40px; font-family: monospace; " colspan="2">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ $total }}
                                </th>
                            </tr>
                            <tr>
                                <th style="font-size: 40px; font-family: monospace; " colspan="7">
                                    =========================================================
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
               

            </div>                                          
        @endif
    @else
        <th colspan="4" class="text-center">@lang('general.No Items Found')</th>
    @endif
    @if(session('print'))
        <script>
            window.addEventListener('load', function() {
                window.print();
            });
        </script>
    @endif


    <div id="custom-modal" class="modal-demo">
        <button type="button" class="close" onclick="Custombox.modal.close();">
            <span>&times;</span><span class="sr-only">@lang('general.Close')</span>
        </button>
        <h4 class="custom-modal-title">@lang('general.Proof Of Payment')</h4>
        <div class="custom-modal-text text-left">
            <form id="receiptForm" method="post" action="{{ route('validateServiceReceipt') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="sale_id" value="{{ $sales->id }}">
                <div class="form-group">
                    <label for="receiptFile">@lang('general.Upload Proof')</label>
                    <input type="file" class="form-control" required name="receipt" id="receiptFile" accept="image/*">
                </div>

                <div class="text-right">
                    <button type="button" class="btn btn-danger waves-effect waves-light m-l-10" onclick="Custombox.modal.close();">
                        @lang('general.Cancel')
                    </button>
                    <button type="submit" class="btn btn-success waves-effect waves-light">@lang('general.Validate Sale')</button>
                </div>
                
            </form>
        </div>
    </div>

    

@endsection

@section('script')
    <script>
        var $sale = {!! json_encode($sales) !!};

        function print() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;" class="text-center">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';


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
                    {{-- '                            <p><b>Shop Name: {{\App\Business::find(get_b())->name}}</b></p>' + --}} {{-- '                            <p><b>Shop Address: {{\App\Business::find(get_b())->address}}</b></p>' + --}} {{-- '                            <p><b>Shop Phone: {{\App\Business::find(get_b())->phone}}</b></p>' + --}} ' <p><b>Client: ' +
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
     <script>
       

        function printa() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 40px;" class="text-center">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';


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
                    '                <div style="font-size: 50px; font-family: monospace;"  class="row">' +
                    '                    <div class="col-md-8" style="text-align: center;>' +
                    '    <div class="mt-3">' +
                    '      <p><b>{{ \App\Business::find(get_b())->name }}</b></p>' +
                    '      <p><b>{{ \App\Business::find(get_b())->address }}</b></p>' +
                    '      <p><b> {{ \App\Business::find(get_b())->phone }}</b></p>' +
                    '      <p><b>{{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p><br/><br/>' +
                    '      <p style="font-size: 50px; font-family: monospace;" ><b><u>Service Receipt</u></b></p>' +
                    '    </div>' +
                    '  </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('/assets/images/avatar.png') }}\'"  height="120">' + --}} '                        </div>' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                    </div><!-- end col -->' +
                    '                   </div>' +
                    '                     <div class="row">' +
                    '                    <div style="font-size: 50px; font-family: monospace;" class="col-md-8">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <p><b>Shop Name: {{\App\Business::find(get_b())->name}}</b></p>' + --}} {{-- '                            <p><b>Shop Address: {{\App\Business::find(get_b())->address}}</b></p>' + --}} {{-- '                            <p><b>Shop Phone: {{\App\Business::find(get_b())->phone}}</b></p>' + --}} 
                    ' <p><b>Client: ' +$sale.client_name + '</b></p>' +
                    ' <p><b>Email: ' +$sale.client_email + '</b></p>' +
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
      <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
@endsection
