@extends('layout.vendor')
@section('section')
    <x-bread stitle="Purchases" route="user.shop.purchase.index" :title="$title"/>

    <div id="layout" class="row">
        <div class="col-12">
            <div  class="card-box">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">Purchase Invoice</h4>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table mt-4 table-centered">
                                <thead>
                                <tr><th style="width: 10%">#</th>
                                    <th>Item</th>
                                    <th>Times Purchased</th>
                                    <th>Quantity Purchased</th>
                                    <th>Quantity Available</th>
                                    <th style="width: 10%">Total Price</th>
                                </tr></thead>
                                <tbody>
                                @foreach($finalSales as $index => $sale)
                                    <tr>
                                        <td>{{$index +1}}</td>
                                        <td>
                                            @if($sale->product)
                                                <a class="pr-2" href="{{route('user.shop.products.show',$sale->product->slug)}}">
                                                    <img class="rounded-circle" src="{{route('image.render', $sale->product->image?$sale->product->image:'')}}"
                                                         onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"  height="32" />
                                                </a>
                                                <b>{{$sale->product->name}}</b>
                                            @endif
                                        </td>
                                        <td>{{$sale->number}}</td>
                                        <td>{{$sale->quantity}}</td>
                                        <td>{{$sale->left}}</td>
                                        <td>XAF {{$sale->amount}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection


@section('script')
    <script>
        function print() {
            var printContents = $('#layout').html();
            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('</head><body>');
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
