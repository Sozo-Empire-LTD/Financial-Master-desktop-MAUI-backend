<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>General Report</title>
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

    <table class="table table-centered mb-0">
        <thead class="thead-light">
            <tr>
                <th>SN</th>
                <th>@lang('general.Name')</th>
                <th>@lang('general.Amount')</th>
               
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
            @endphp

            @foreach ($results as $k => $result)
                @php
                    if ($result->id == 1) {
                        $total += $result->amount($business_a);
                    } elseif ($result->id == 2) {
                        $total -= $result->amount($business_a);
                    } elseif ($result->id == 3) {
                        $total -= $result->amount($business_a);
                    } elseif ($result->id == 4) {
                        $total += $result->amount($business_a);
                    } elseif ($result->id == 5) {
                        $total -= $result->amount($business_a);
                    }
                @endphp

                @if ($result->amount($business_a) > 0)
                    <tr>
                        <td>{{ $k + 1 }}</td>
                        <td>@lang('general.Total') {{ $result->name }}</td>
                        <td class="pull-right"><b>{{ App\Helpers\CurrencyConverter::convert($result->amount($business_a)) }}</b></td>
                    </tr>
                @endif
            @endforeach

            <tr>
                <td colspan="2">@lang('general.Total')</td>
                <td class="pull-right"><b>{{ App\Helpers\CurrencyConverter::convert($total) }}</b></td>
            </tr>
        </tbody>
    </table>
</body>

</html>
