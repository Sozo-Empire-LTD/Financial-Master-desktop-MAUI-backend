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
           @if($mainbusiness->image_logo)
           <img src="{{ storage_path('app/files/' . $mainbusiness->image_logo) }}" alt="Business Logo" style="width: 100%;">
           <br/>
           <h2>{{ $title }}</h2>
           @php
            // Ensure $business is an array
            $businessArray = (array) $business;
                $businesses = App\Business::whereIn('id', $businessArray)->get();
            @endphp

            <p><b>Businesses: </b>
            @foreach ($businesses as $business)
                - {{ $business->name }}
            @endforeach
            </p>
   
           @else
           <h1>{{ $mainbusiness->name }}</h1>
           <p>{{ $mainbusiness->address }}</p>
           <p>{{ $mainbusiness->local }}</p>
           <h2>{{ $title }}</h2>
           @php
                // Ensure $business is an array
                $businessArray = (array) $business;
                $businesses = App\Business::whereIn('id', $businessArray)->get();
            @endphp

            <p><b>Businesses: </b>
            @foreach ($businesses as $business)
                - {{ $business->name }}
            @endforeach
            </p>
            @endif
       </div>
   

    <table class="table">
        <thead>
            <tr>
                <th>SN</th>
                <th>@lang('general.Category')</th>
                <th>@lang('general.Title')</th>
                <th>@lang('general.Actual Date')</th>
                <th>@lang('general.Registered Date')</th>
                <th class="text-right">@lang('general.Amount')</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $startingIndex = ($incomes->currentPage() - 1) * $incomes->perPage();
            @endphp
            @foreach ($incomes as $k => $income)
                <tr>
                    <td>{{ $startingIndex + $k + 1 }}</td>
                    <td>{{ $income->category ? $income->category->name : "None" }}</td>
                    <td>{{ $income->title }}</td>
                    
                    <td>{{ $income->created_at->format('d/m/Y') }}</td>
                    <td class="hide-on-mobile">{{ $income->updated_at->format('d/m/Y') }}</td>
                    <td class="text-right">{{ App\Helpers\CurrencyConverter::convert($income->amount) }} {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}</td>
                </tr>
                @php
                    $total += $income->amount;
                @endphp
            @endforeach

            <tr>
                <th></th>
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
