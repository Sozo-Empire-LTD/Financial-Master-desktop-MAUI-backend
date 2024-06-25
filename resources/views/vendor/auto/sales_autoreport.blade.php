<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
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
        <p>{{ $business->logo }}</p>
        <h2>{{ $title }}</h2>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>SN</th>
                <th>@lang('general.Product Name')</th>
                <th>@lang('general.Quantity Sold')</th>
                <th>@lang('general.Average Selling Price')</th>
                <th class="text-right">@lang('general.Total')</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $i = 0;
                $business_ids = $business;
            @endphp
            @foreach ($products as $k => $product)
                @php
                    $sales_id = explode(',', $product->ids);
                    $sales = ['quantity' => 0, 'total' => 0];
                    $sales = (object) $sales;

                    foreach ($sales_id as $id) {
                        $salesS = sales($id, $search['from'], $search['to'], $business_ids);
                        $sales->quantity += $salesS->quantity;
                        $sales->total += $salesS->total;
                    }
                    $total += $sales->total;
                @endphp

                @if ($sales->quantity > 0)
                    @php
                        $i++;

                    @endphp
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $sales->quantity }}</td>
                        <td>{{ round((float) App\Helpers\CurrencyConverter::convert($sales->quantity > 0 ? $sales->total / $sales->quantity : 0, 2, '.', ''), 2) }}
                        </td>
                        <td class="text-right">
                            {{ round(App\Helpers\CurrencyConverter::convert($sales->total), 2) }}</td>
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
    <div class="d-flex justify-content-center mt-4 mb-4 " style="font-size: 5px;">
        @include('layout.footer')
    </div>
</body>

</html>
