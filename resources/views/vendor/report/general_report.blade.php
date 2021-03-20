@extends('layout.vendor')
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title"/>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-6">
{{--                            <form class="form-row">--}}
{{--                                <div class="form-group col-md-12">--}}
{{--                                    <div class="input-group">--}}
{{--                                        <input type="text" placeholder="From..."  value="{{\Carbon\Carbon::createFromFormat('d/m/Y', $search['from'])->format('d/m/Y')}}" class="form-control dpd1" data-date-format="dd/mm/yyyy" name="from">--}}
{{--                                        <span class="d-flex align-items-center justify-content-center input-group-addon">To</span>--}}
{{--                                        <input type="text" placeholder="To..."  value="{{\Carbon\Carbon::createFromFormat('d/m/Y', $search['to'])->format('d/m/Y')}}" class="form-control dpd2" data-date-format="dd/mm/yyyy" name="to">--}}
{{--                                        <button type="submit" class="btn btn-success waves-effect waves-light">Apply Filter</button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </form>--}}
                        </div>

                        <div class="col-lg-6">
                            <div class="text-lg-right">
                                <button type="button" onclick="print()" class="btn btn-light waves-effect">Print</button>
                            </div>
                        </div>
                    </div>
                    <div id="layout">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                                <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Name</th>
                                    <th align="right">Amount (XAF)</th>
                                </tr>
                                </thead>
                                <tbody>

                                @php
                                    $total = 0;
                                @endphp

                                @foreach($results as $k=>$result)
                                    @php
                                        if($result->id == 1){
                                            $total += $result->amount();
                                        }elseif($result->id == 2){
                                            $total -= $result->amount();
                                        }elseif($result->id == 3){
                                            $total -= $result->amount();
                                        }elseif($result->id == 4){
$total += $result->amount();
                                        }elseif($result->id == 5){
$total -= $result->amount();
                                        }
                                    @endphp



                                    @if($result->amount() > 0)
                                        <tr>
                                            <td>{{$k+1}}</td>
                                            <td>Total {{$result->name}}</td>
                                            <td class="pull-right"><b>{{$result->amount()}}</b></td>
                                        </tr>
                                    @endif
                                @endforeach
                                <tr>
                                    <td colspan="2">Total</td>
                                    <td class="pull-right"><b>{{$total}}</b></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div> <!-- end card body-->
            </div> <!-- end card -->



        </div> <!-- end col -->
    </div>
@endsection

@section('script')
    <script>
        function print() {
            var printContents = $('#layout').html();
            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('public/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('public/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('<div><img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35"></div>')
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
                '                            <p><b>Printed Date: {{\Carbon\Carbon::now()->format('d M Y')}}</b></p>' +
                '                        </div>' +
                '' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('public/assets/images/avatar.png') }}\'"  height="120">' +
                '                        </div>' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                    </div><!-- end col -->' +
                '                </div>')
            w.document.write('<h2 class="mt-4">{{$title}}</h2>');
            w.document.write(printContents);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' + 'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }
    </script>
@endsection

