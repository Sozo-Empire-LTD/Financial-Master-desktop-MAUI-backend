<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>SALES REPORT</title>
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
           
     
        @if($business->image_logo)
        <img src="{{ storage_path('app/files/' . $business->image_logo) }}" alt="Business Logo" style="width: 100%;">

        @else
        <h1>{{ $business->name }}</h1>
        <p>{{ $business->address }}</p>
        <p>{{ $business->local }}</p>
        <h2>{{ $title }}</h2>
        @endif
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
            <tr>{{$products}}</tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $i = 0;
            @endphp

            @foreach ($products as $k => $product)
                @php
                    $sales_id = explode(',', $product->ids);
                    $sales = (object) ['quantity' => 0, 'total' => 0];

                    foreach ($sales_id as $id) {
                        $salesS = auto_sales($id, $search['from'], $search['to'], $business);
                        $sales->quantity += $salesS->quantity;
                        $sales->total += $salesS->total;
                    }
                    $averagePrice = $sales->quantity > 0 ? $sales->total / $sales->quantity : 0;
                    $total += $sales->total;
                    $i++;
                @endphp

                @if ($sales->quantity > 0)
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($sales->quantity, 0) }}</td>
                        <td>{{ number_format(round($averagePrice, 2), 2) }}</td>
                        <td class="text-right">{{ number_format(round($sales->total, 2), 2) }}</td>

                    </tr>
                @endif
            @endforeach

            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th>@lang('general.Total')</th>
                <th class="text-right">{{ round($total, 2) }}</th>
            </tr>
        </tbody>
    </table>
</body>

</html>
