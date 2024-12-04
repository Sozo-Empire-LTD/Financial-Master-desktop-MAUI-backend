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
        <br/>
        <h2>{{ $title }}</h2>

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
        </thead>
        <tbody>
            @php
                $total = 0;
                $i = 0;
                $aggregatedSalesData = getAggregatedAutoSalesData($business->id, $search['from'], $search['to']);
            @endphp
            @if (\App\Business::find($business->id)->isServiceShop() )
                @php
                    $aggregatedSalesData = getAggregatedAutoSalesServData($business->id, $search['from'], $search['to']);
                @endphp
                @if($aggregatedSalesData->isNotEmpty())
                    @foreach ( $aggregatedSalesData as $k => $data)
                        @php
                            $product = $data['product'];
                            $quantity = $data['total_quantity'];
                            $avgPrice = $data['avg_price'];
                            $totalSales = $data['total_sales'];
                            
                            $total += $totalSales;
                            $i++;
                        @endphp

                        @if ($quantity > 0)
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $quantity }}</td>
                                <td>{{ round((float) App\Helpers\CurrencyConverter::convert($avgPrice, 2, '.', ''), 2) }}</td>
                                <td class="text-right">
                                    {{ round(App\Helpers\CurrencyConverter::convert($totalSales), 2) }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @else
                <tr>
                    <td colspan="10" style="text-align: center;">@lang('general.No Transactions')</td>
                </tr>
                @endif

            @else
                @php
                    $aggregatedSalesData = getAggregatedAutoSalesData($business->id, $search['from'], $search['to']);
                @endphp
                @if($aggregatedSalesData->isNotEmpty())
                    @foreach ( $aggregatedSalesData as $k => $data)
                        @php
                            $product = $data['product'];
                            $quantity = $data['total_quantity'];
                            $avgPrice = $data['avg_price'];
                            $totalSales = $data['total_sales'];
                            
                            $total += $totalSales;
                            $i++;
                        @endphp

                        @if ($quantity > 0)
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $quantity }}</td>
                                <td>{{ round((float) App\Helpers\CurrencyConverter::convert($avgPrice, 2, '.', ''), 2) }}</td>
                                <td class="text-right">
                                    {{ round(App\Helpers\CurrencyConverter::convert($totalSales), 2) }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @else
                <tr>
                    <td colspan="10" style="text-align: center;">@lang('general.No Transactions')</td>
                </tr>
                @endif
            @endif


           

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
