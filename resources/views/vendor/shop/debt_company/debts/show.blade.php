@extends('layout.vendor')
@section('section')
    <x-bread stitle="Companies" route="user.shop.companies.index" :title="$title"/>

    <!-- end row -->

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="d-inline-flex align-items-center flex-nowrap mb-3">
                            <h4 class="">@lang("general.Transaction Details")</h4>
                            @if($debt->status === 'PENDING')
                                <a href="{{route('user.shop.debts.pay', $debt->id)}}" class="btn btn-md btn-success border-radius-fix mx-2"><span><i class="fa fa-edit"></i></span>@lang("general.Paid")</a>
                            @endif
                        </div>

                        <div class="pl-xl-3 mt-3 mt-xl-0">
                            <h4 class="mb-2">@lang("general.Customer") : <span class="text-muted mr-2"></span> <b>{{$debt->customer->name}}</b></h4>
                            @if($debt->company)
                                <h4 class="mb-2">@lang("general.Company") : <span class="text-muted mr-2"></span> <b>{{$debt->company->name}}</b></h4>
                            @endif
                            <h4 class="mb-2">@lang("general.Total") : <span class="text-muted mr-2"></span> <b>{{format_number(App\Helpers\CurrencyConverter::convert($debt->total))}}</b></h4>
                            <h4 class="mb-2">@lang("general.Paid") : <span class="text-muted mr-2"></span> <b>{{format_number(App\Helpers\CurrencyConverter::convert($debt->paid))}}</b></h4>


                        </div>
                    </div> <!-- end col -->
                    <div class="col-xl-8">
                        <div class="d-flex align-items-center justify-content-between flex-nowrap">
                            <h4 class="">@lang("general.Debt Products")</h4>
{{--                            <button type="button" class="btn btn-md btn-success border-radius-fix mx-2" data-toggle="modal" data-target="#con-close-modal"><span><i class="fa fa-plus"></i></span>Add</button>--}}
                        </div>
                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-centered mb-0">
                                <thead class="thead-light">
                                <tr>
                                    <th>SN</th>
                                    <th>@lang("general.Product")</th>
                                    <th>@lang("general.Quantity")</th>
                                    <th>@lang("general.Price")</th>
{{--                                    <th>@lang("general.Total")</th>--}}
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($debt->sale->salesProduct as $k=>$saleProduct)
                                    <tr>
                                        <td>{{$k+1}} </td>
                                        <td>{{$saleProduct->product->name}} </td>
                                        <td>{{$saleProduct->quantity}}</td>
                                        <td>{{format_number(App\Helpers\CurrencyConverter::convert($saleProduct->price))}}</td>
{{--                                        <td>{{$saleProduct->price * $saleProduct->quantity}}</td>--}}
                                        {{--                                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{$type->item->C_quantity()}}</td>--}}
                                        {{--                                            <td>--}}
                                        {{--                                                <div class="progress-w-percent mb-0">--}}
                                        {{--                                                    <span class="progress-value">{{App\Helpers\CurrencyConverter::convert($type->price)}}</span>--}}
                                        {{--                                                </div>--}}
                                        {{--                                            </td>--}}
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                       
                    </div> <!-- end col -->
                </div>
                <div class="mt-4 mb-1">
                    <div class="text-right d-print-none">
                         <button onclick="print()" class="btn btn-primary waves-effect waves-light"><i class="mdi mdi-printer mr-1"></i> Print</button>
                    </div>
                </div>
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
