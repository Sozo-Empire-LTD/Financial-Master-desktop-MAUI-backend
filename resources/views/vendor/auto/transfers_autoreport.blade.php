<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transfer Report</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
        }

        .header p {
            margin: 5px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>{{ $business->name }}</h1>
        <p>{{ $business->address }}</p>
        <p>{{ $business->local }}</p>
        <h2>{{ $title }}</h2>
    </div>

    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
        <thead>
            <tr>
                <th>SN</th>
                <th>@lang('general.Product Name')</th>
                <th>@lang('general.Product Price')</th>
                <th>@lang('general.Transfers In')</th>
                <th>@lang('general.TI Total')</th>
                <th></th>
                <th>@lang('general.Transfers Out')</th>
                <th>@lang('general.TO Total')</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $i = 0;
                $total_TI = 0;
                $total_TO = 0;
                $totalQ_TI = 0;
                $totalQ_TO = 0;
            @endphp
            @foreach ($products as $product)
                @if ($product->purchase_quantity > 0 || $product->sales_quantity > 0)
                    @php
                        $i++;
                    @endphp

                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->purchase_quantity }}</td>
                        <td>{{ App\Helpers\CurrencyConverter::convert($product->purchase_price) }}</td>
                        <td></td>
                        <td>{{ $product->sales_quantity }}</td>
                        <td>{{ App\Helpers\CurrencyConverter::convert($product->sales_price) }}</td>
                    </tr>
                    @php
                        $total_TO += $product->purchase_price;
                        $total_TI += $product->sales_price;
                        $totalQ_TO += $product->purchase_quantity;
                        $totalQ_TI += $product->sales_quantity;
                    @endphp
                @endif
            @endforeach

            <tr>
                <th></th>
                <th></th>
                <th>@lang('general.Total')</th>
                <th>{{ round($totalQ_TO, 2) }}</th>
                <th>{{ round(App\Helpers\CurrencyConverter::convert($total_TO), 2) }}</th>
                <th></th>
                <th>{{ round($totalQ_TI, 2) }}</th>
                <th>{{ round(App\Helpers\CurrencyConverter::convert($total_TI), 2) }}</th>
            </tr>
        </tbody>
    </table>
</body>

</html>
