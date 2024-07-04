<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Purchases Report</title>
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

    <table class="table">
        <thead>
            <tr>
                <th>SN</th>
                <th>@lang('general.Product Name')</th>
                <th>@lang('general.Quantity Purchased')</th>
                <th>@lang('general.Average Purchase Price')</th>
                <th class="text-right">@lang('general.Total')</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $i = 0;
            @endphp

            @foreach ($products as $k => $product)
                @php
                    $purchases_id = explode(',', $product->ids);
                    $purchases = (object) ['quantity' => 0, 'total' => 0];

                    foreach ($purchases_id as $id) {
                        $purchasesS = purchase($id, $search['from'], $search['to'], $business->id);
                        $purchases->quantity += $purchasesS->quantity;
                        $purchases->total += $purchasesS->total;
                    }
                    $averagePrice = $purchases->quantity > 0 ? $purchases->total / $purchases->quantity : 0;
                    $total += $purchases->total;
                    $i++;
                @endphp

                @if ($purchases->quantity > 0)
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $purchases->quantity }}</td>
                        <td>{{ round($averagePrice, 2) }}</td>
                        <td class="text-right">{{ round($purchases->total, 2) }}</td>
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
