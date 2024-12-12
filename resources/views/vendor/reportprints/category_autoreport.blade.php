<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Expense Report</title>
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
         

           @else
           <h1>{{ $mainbusiness->name }}</h1>
           <p>{{ $mainbusiness->address }}</p>
           <p>{{ $mainbusiness->local }}</p>
           <h2>{{ $title }}</h2>
          

           @endif
       </div>

    <table class="table">
            <thead>
                <tr class="ptexthead">
                    <th>SN</th>
                    <th>@lang('general.Category')</th>
                    <th class="text-right">@lang('general.Total'){{App\Helpers\CurrencyConverter::getCurrencyCode()}}</th>
                </tr>

            </thead>
            <tbody class="ptext">
                @php
                    $total = 0;
                    $startingIndex = ($categories->currentPage() - 1) * $categories->perPage();
                @endphp
                
                @foreach ($categories as $k => $category)
                    <tr>
                            <td>{{ $startingIndex + $k + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <!-- <td class="text-right">
                            {{ $category->amount($search['type'], $search['from'], $search['to']) }}</td> -->
                            <td class="text-right">
                            {{ number_format($category->total_amount, 2, '.', '') }}</td>

                    </tr>
                    @php
                        
                        $total += $category->total_amount;
                    @endphp
                @endforeach
                
                <tr>
                    <th></th>
                    <th>@lang('general.Page Total')</th>
                    <th class="text-right">{{ App\Helpers\CurrencyConverter::convert($total) }}</th>
                </tr>
               
            </tbody>
    </table>
    <p style="text-align: center; font-size: 15px;">
    Printed From FinancialMaster.app
    </p>

</body>

</html>
