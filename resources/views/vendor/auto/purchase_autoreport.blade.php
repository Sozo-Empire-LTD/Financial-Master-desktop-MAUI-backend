<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>{{env('APP_NAME','')}}</title>
    <style>
        .footer {
            left: 0 !important;
        }
    </style>
</head>
<body>
<div id="layout" class="table-responsive">
    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
        <thead>
            <tr>
                <thead>
                    <tr>
                        <th>@lang('general.SN')</th>
                        <th>@lang('general.Product Name')</th>
                        <th>@lang('general.Quantity Purchased')</th>
                        <th>@lang('general.Average Purchase Price')</th>
                        <th class="text-right">@lang('general.Total')</th>
                    </tr>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $i = 0;
                $business_ids = $business;
            @endphp

            @foreach ($products ?? '' as $k => $product)
                @php
                    $product_ids = explode(',', $product->ids);
                    $purchase = (object) ['quantity' => 0, 'total' => 0];

                    logger($products);

                    foreach ($product_ids as $id) {
                        $purchases = purchase($id, $fromDate, $toDate, $business_ids);
                        $purchase->quantity += $purchases->quantity;
                        $purchase->total += $purchases->total;
                    }

                    $total += $purchase->total;
                @endphp
                @if ($purchase->quantity > 0)
                    @php
                        $i++;
                        $averagePrice = $purchase->quantity > 0 ? $purchase->total / $purchase->quantity : 0;
                    @endphp
                    <tr>
                        {{ logger($products ?? '') }}
                        <td>{{ $i }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $purchase->quantity }}</td>
                        <td>{{ round((float) App\Helpers\CurrencyConverter::convert($averagePrice, 2, '.', ''), 2) }}
                        </td>
                        <td class="text-right">
                            {{ round(App\Helpers\CurrencyConverter::convert($purchase->total), 2) }}
                        </td>
                    </tr>
                @endif
            @endforeach


            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th>@lang('general.Total')</th>
                <th class="text-right">{{ round(App\Helpers\CurrencyConverter::convert($total), 2) }}
                </th>
            </tr>
        </tbody>
    </table>
</div>
@section('script')
    <script>
        let business_ids = {!! json_encode($business_ids) !!};
        console.log(business_ids);
        $("#business").val(business_ids);

        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div class="d-flex justify-content-center" style="font-size: 20px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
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
                '                            <p><b>Shop Name: {{ $business->name }}</b></p>' +
                '                            <p><b>Shop Address: {{ $business->address }}</b></p>' +
                '                            <p><b>Shop Phone: {{ $business->phone }}</b></p>' +
                '                            <p><b>Printed Date: {{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p>' +

                '                        </div>' +
                '' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{ route('image.render', $business->logo) }}" onerror="this.onerror=null; this.src=\'{{ url('/assets/images/avatar.png') }}\'"  height="120">' +
                '                        </div>' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                    </div><!-- end col -->' +
                '                </div>')
            w.document.write('<h2 class="mt-4 mb-4 d-flex justify-content-center">{{ $title }}</h2>');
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
</body>
