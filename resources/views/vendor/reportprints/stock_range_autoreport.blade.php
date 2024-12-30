<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>SALES REPORT</title>
    <style>
          @page {
            size: landscape;
            margin: 0;
        }
        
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
        @php
            $businesses = App\Business::whereIn('id', $business)->get();
        @endphp

        <p> <b>Businesses: </b>
        @foreach ($businesses as $business)
            - {{ $business->name }}
        @endforeach</p>

        @endif
    </div>

    <table class="table table-centered mb-0">
                           
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>Average Cost Price</th>
                                    <th>Average Selling Price</th>
                                    <th>@lang('general.Quantity Available')</th>
                                    <th>@lang('general.Transfer In')</th>
                                    <th>Quantity Sold</th>
                                    <th>Quantity Purchased</th>
                                    <th>Quantity Defected</th>
                                    <th>@lang('general.Transfer Out')</th>
                                    <th>@lang('general.Profit') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                    <th>@lang('general.Loss') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ format_number($product->average_cp) }}</td>
                                        <td>{{ format_number($product->average_sp) }}</td>
                                        <td>{{ $product->quantity_available }}</td>
                                        <td>{{ $product->transferIn }}</td>
                                        <td>{{ $product->quantity_sold }}</td>
                                        <td>{{ $product->quantity_purchased }}</td>
                                        <td>{{ $product->quantity_defected }}</td>

                                        <td>{{ $product->transferOut }}</td>

                                        <td>{{ format_number($product->profit) }}</td>
                                        <td>{{ format_number($product->loss) }}</td>
                                        <!-- <td><b>{{  $product->quantity_sold }}</b><div>{{ $product->quantity_sold}}</div></td> -->
                                    </tr>
                                @endforeach

                                <tr>
                                    <td colspan="4"><b>@lang('general.Total')</b></td>
                                    <td><b>{{ $totals['quantity'] }}</b></td>
                                    <td><b>{{ $totals['transfer_in'] }}</b></td>
                                    <td><b>{{ $totals['sold'] }}</b></td>
                                    <td><b>{{ $totals['purchased'] }}</b></td>
                                    <td><b>{{ $totals['defected'] }}</b></td>
                                    <td><b>{{ $totals['transfer_out'] }}</b></td>
                                    <td><b>{{ format_number($totals['profit']) }}</b></td>
                                    <td><b>{{ format_number($totals['loss']) }}</b></td>
                                   
                                </tr>
                            </tbody>
                        </table>
    <p style="text-align: center; font-size: 15px;">
        Printed From FinancialMaster.app
    </p>

</body>

</html>
