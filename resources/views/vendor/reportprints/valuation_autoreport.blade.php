<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Valuation Report</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }
        .content{
            height:99%;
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

        .footer {
            text-align: center;
            font-size: 10px;
            height:1%;
            
        }
        .footer p{
            opacity: ;
        }

        @page {
            size: landscape;
            margin: 20mm;
        }
    </style>
</head>

<body>
    <div class="content">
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
                <th>Quantity Sold / Transferred</th>
                <th>Quantity Purchased</th>
                <th>Quantity Defected</th>
                <th>Valuation by Cost Price</th>
                <th>Valuation by Selling Price</th>
            </tr>
        </thead>
        <tbody>
                   

                @foreach ($products as $k => $product)
                    <tr>
                        <td>{{ $k + 1 }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ format_number($product->average_cp) }}</td>
                        <td>{{ format_number($product->average_sp) }}</td>
                        <td>{{ $product->quantity_available }}</td>
                        <td>{{ $product->quantity_sold }}</td>
                        <td>{{ $product->quantity_purchased }}</td>
                        <td>{{ $product->quantity_defected }}</td>
                        <td>{{ format_number($product->valuation_cost) }}</td>
                        <td>{{ format_number($product->valuation_selling) }}</td>
                    </tr>
                @endforeach

                <tr>
                    <td colspan="4"><b>@lang('general.Total')</b></td>
                    <td><b>{{ $totals['quantity'] }}</b></td>
                    <td><b>{{ $totals['sold'] }}</b></td>
                    <td><b>{{ $totals['purchased'] }}</b></td>
                    <td><b>{{ $totals['defected'] }}</b></td>
                    <td><b>{{ format_number($totals['valuation']) }}</b></td>
                    <td><b>{{ format_number($totals['selling_valuation']) }}</b></td>
                </tr>
        </tbody>
    </table>
    </div>

    <div class="footer">
        <p>Printed From FinancialMaster.app</p>
    </div>
    
</body>


</html>
