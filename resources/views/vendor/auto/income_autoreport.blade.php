<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Income Report</title>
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
                <th>@lang('general.Category')</th>
                <th>@lang('general.Title')</th>
                <th>@lang('general.Date')</th>
                <th class="text-right">@lang('general.Amount')</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $aggregatedIncomeData = getAggregatedAutoIncomeData($business->id, $search['from'], $search['to']);
            @endphp
            @if($aggregatedIncomeData->isNotEmpty())
                @foreach ($aggregatedIncomeData as $k => $income)
                    <tr>
                        <td>{{ $k + 1 }}</td>
                        <td>{{ $income->category ? $income->category->name : "None" }}</td>
                        <td>{{ $income->title }}</td>
                        <td>{{ $income->created_at->format('d/m/Y') }}</td>
                        <td class="text-right">{{ App\Helpers\CurrencyConverter::convert($income->amount) }} {{App\Helpers\CurrencyConverter::getShopCurrencyCode($business->id)}}</td>
                    </tr>
                    @php
                        $total += $income->amount;
                    @endphp
                @endforeach
            @else
            <tr>
                <td colspan="10" style="text-align: center;">@lang('general.No Transactions')</td>
            </tr>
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
        Printed From FinancialMaster &copy; <script>document.write(new Date().getFullYear());</script> Sozo Empire Ltd. All Rights Reserved
    </p>

</body>

</html>
