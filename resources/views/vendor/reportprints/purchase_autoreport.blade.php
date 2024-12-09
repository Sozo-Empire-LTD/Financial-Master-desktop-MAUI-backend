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
           
     
           @if($mainbusiness->image_logo)
           <img src="{{ storage_path('app/files/' . $mainbusiness->image_logo) }}" alt="Business Logo" style="width: 100%;">
           <br/>
           <h2>{{ $title }}</h2>
           @php
                $businesses = App\Business::whereIn('id', $business)->get();
            @endphp
           <p> <b>Businesses: </b>
            @foreach ($businesses as $business)
                - {{ $business->name }}
            @endforeach</p>
   
           @else
           <h1>{{ $mainbusiness->name }}</h1>
           <p>{{ $mainbusiness->address }}</p>
           <p>{{ $mainbusiness->local }}</p>
           <h2>{{ $title }}</h2>
           <p> <b>Businesses: </b>
           @php
                $businesses = App\Business::whereIn('id', $business)->get();
            @endphp
            @foreach ($businesses as $business)
                - {{ $business->name }}
            @endforeach</p>
           
           @endif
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
                                    $overalltotal = 0;
                                    $i = 0;
                                @endphp
                                
                                @foreach ($products ?? '' as $k => $product)
                                    @php
                                        $product_ids = explode(',', $product->ids);
                                        $purchase = (object) ['quantity' => 0, 'total' => 0];

                                        logger($products);

                                        foreach ($product_ids as $id) {
                                            $purchases = purchase($id, $search['from'], $search['to'], $business);
                                            $purchase->quantity += $purchases->quantity;
                                            $purchase->total += $purchases->total;
                                        }

                                        $overalltotal += $purchase->total;
                                    @endphp
                                @endforeach

                                @foreach ($products ?? '' as $k => $product)
                                    @php
                                        $product_ids = explode(',', $product->ids);
                                        $purchase = (object) ['quantity' => 0, 'total' => 0];

                                        logger($products);

                                        foreach ($product_ids as $id) {
                                            $purchases = purchase($id, $search['from'], $search['to'], $business);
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
                                            <td>{{ $k + 1 }}</td>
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
                <th class="text-right">{{ round($total, 2) }}</th>
            </tr>
        </tbody>
    </table>
    <p style="text-align: center; font-size: 15px;">
        Printed From FinancialMaster.app
    </p>
</body>

</html>
