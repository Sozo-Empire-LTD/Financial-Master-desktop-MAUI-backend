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
           @if($mainbusiness->image_logo)
           <img src="{{ storage_path('app/files/' . $mainbusiness->image_logo) }}" alt="Business Logo" style="width: 100%;">
           <br/>
           <h2>{{ $title }}</h2>
           @php
                $businesses = App\Business::whereIn('id', $businessIds)->get();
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
            $businesses = App\Business::whereIn('id', $businessIds)->get();
        @endphp
        <p> <b>Businesses: </b>
        @foreach ($businesses as $business)
            - {{ $business->name }}
        @endforeach</p>
           @endif
       </div>

    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
        <thead>
            <tr>
                <th>SN</th>
                <th>@lang('general.Product Name')</th>
                <th>@lang('general.Product Price')</th>
                <th>@lang('general.Transfers In')</th>
                <th>@lang('general.TI Total')</th>
       
                <th>@lang('general.Transfers Out')</th>
                <th>@lang('general.TO Total')</th>
            </tr>
        </thead>
        <tbody>
                @php
                    $total = 0;
                    $i = 0; // Custom counter for continuous numbering
                    $total_TI = 0;
                    $total_TO = 0;
                    $totalQ_TI = 0;
                    $totalQ_TO = 0;
                   
                @endphp
                @foreach ($products as $k => $product)
                    @if ($product->purchase_quantity > 0 || $product->sales_quantity > 0)
                        @php
                            $i++; // Increment only when the row meets the condition
                        @endphp

                        <tr>
                            <td>{{ $k + 1 }}</td> <!-- Use $startingIndex + $i for continuous numbering -->
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->purchase_quantity }}</td>
                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($product->purchase_price) )}}</td>
           
                            <td>{{ $product->sales_quantity }}</td>
                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($product->sales_price)) }}</td>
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
                <th>{{ format_number($totalQ_TO) }}</th>
                <th>{{ format_number(App\Helpers\CurrencyConverter::convert($total_TO)) }}</th>
     
                <th>{{ format_number($totalQ_TI) }}</th>
                <th>{{format_number(App\Helpers\CurrencyConverter::convert($total_TI)) }}</th>
            </tr>
        </tbody>
    </table>
    <p style="text-align: center; font-size: 15px;">
        Printed From FinancialMaster.app
    </p>

</body>

</html>
