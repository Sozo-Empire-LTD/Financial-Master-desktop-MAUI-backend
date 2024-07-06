<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Valuation Report</title>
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

        @page {
            size: landscape;
            margin: 20mm;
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

    <table class="table table-centered mb-0">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>@lang('general.Product Name')</th>
                <th>Average Cost Price</th>
                <th>Average Selling Price</th>
                <th>@lang('general.Quantity Available')</th>
                <th>Quantity Sold / Transferred</th>
                <th>Quantity Purchased</th>
                <th>Quantity Defected</th>
                <th>Valuation by Cost Price</th>
                <th>Valuation by Selling Price</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalQuantity = 0;
                $totalQuantitySold = 0;
                $totalQuantityPurchased = 0;
                $totalQuantityDefected = 0;
                $totalValuation = 0;
                $totalSellingValuation = 0;
                $i = 1;
            @endphp

            @foreach ($products as $product)
                @php
                    $ids = collect(explode(',', $product->ids))->unique()->all();
                    $sales = ['quantity' => 0, 'price' => 0];
                    $purchase = ['quantity' => 0, 'price' => 0];
                    $defect = ['quantity' => 0, 'price' => 0];
                    $cp = 0;
                    $sp = 0;
                    $quantity = 0;

                    foreach ($ids as $id) {
                        $productItem = \App\Product::find($id);

                        $cp += $productItem->cp();
                        $sp += $productItem->sp();
                        $quantity += $productItem->C_quantity();

                        $salesW = $productItem->total_sales_valuation($search['to']);
                        $sales['quantity'] += $salesW->quantity;
                        $sales['price'] += $salesW->price;

                        $purchaseW = $productItem->total_purchases_valuation($search['to']);
                        $purchase['quantity'] += $purchaseW->quantity;
                        $purchase['price'] += $purchaseW->price;

                        $defectW = $productItem->total_defects($search['to']);
                        $defect['quantity'] += $defectW->quantity;
                        $defect['price'] += $defectW->price;
                    }
                @endphp

                @if (($sales['quantity'] > 0 || $purchase['quantity'] > 0 || $defect['quantity'] > 0) && $quantity > 0)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ App\Helpers\CurrencyConverter::convert($cp) }}</td>
                        <td>{{ App\Helpers\CurrencyConverter::convert($sp) }}</td>
                        <td>{{ $quantity }}</td>
                        <td>{{ $sales['quantity'] }}</td>
                        <td>{{ $purchase['quantity'] }}</td>
                        <td>{{ $defect['quantity'] }}</td>
                        <td>{{ App\Helpers\CurrencyConverter::convert($cp * $quantity) }}</td>
                        <td>{{ App\Helpers\CurrencyConverter::convert($sp * $quantity) }}</td>
                    </tr>

                    @php
                        $totalQuantity += $quantity;
                        $totalQuantitySold += $sales['quantity'];
                        $totalQuantityPurchased += $purchase['quantity'];
                        $totalQuantityDefected += $defect['quantity'];
                        $totalValuation += $cp * $quantity;
                        $totalSellingValuation += $sp * $quantity;
                    @endphp
                @endif
            @endforeach

            <tr>
                <td colspan="4"><b>@lang('general.Total')</b></td>
                <td><b>{{ $totalQuantity }}</b></td>
                <td><b>{{ $totalQuantitySold }}</b></td>
                <td><b>{{ $totalQuantityPurchased }}</b></td>
                <td><b>{{ $totalQuantityDefected }}</b></td>
                <td><b>{{ App\Helpers\CurrencyConverter::convert($totalValuation) }}</b></td>
                <td><b>{{ App\Helpers\CurrencyConverter::convert($totalSellingValuation) }}</b></td>
            </tr>
        </tbody>
    </table>
</body>

</html>
