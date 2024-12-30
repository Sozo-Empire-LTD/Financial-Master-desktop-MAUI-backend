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
            $totalserv = 0;
            $sales = 0;
            $purchase = 0;
            $income = 0;
            $expense = 0;
            $defect = 0;
            $transfer_in = 0;
            $transfer_out = 0;
            $service = 0;
            $index = 1; // Counter for SN column
        @endphp

        @foreach ($results as $k => $result)
            @php

                if ($result->id == 1) {
                    $total += $result->amounttdate($business_a, $search['from'], $search['to']);
                    $sales += $result->amounttdate($business_a, $search['from'], $search['to']);
                }elseif ($result->id == 8) {
                    $totalserv += $result->amounttdate($business_a, $search['from'], $search['to']);
                    $service += $result->amounttdate($business_a, $search['from'], $search['to']);
                }elseif ($result->id == 2) {
                    $total -= $result->amounttdate($business_a, $search['from'], $search['to']);
                    $purchase += $result->amounttdate($business_a, $search['from'], $search['to']);
                } elseif ($result->id === 3) {
                    $total -= $result->amounttdate($business_a, $search['from'], $search['to']);
                    $totalserv -= $result->amounttdate($business_a, $search['from'], $search['to']);
                    $expense += $result->amounttdate($business_a, $search['from'], $search['to']);
                } elseif ($result->id == 4) {
                    $total += $result->amounttdate($business_a, $search['from'], $search['to']);
                    $totalserv += $result->amounttdate($business_a, $search['from'], $search['to']);
                    $income += $result->amounttdate($business_a, $search['from'], $search['to']);
                } elseif ($result->id == 5) {
                    $total -= $result->amounttdate($business_a, $search['from'], $search['to']);
                    $defect += $result->amounttdate($business_a, $search['from'], $search['to']);
                } elseif ($result->id == 6) {
                    
                    $transfer_out += $result->amounttdate($business_a, $search['from'], $search['to']);
                } elseif ($result->id == 7) {

                    $transfer_in += $result->amounttdate($business_a, $search['from'], $search['to']);
                }
            @endphp



            
        @endforeach

        @if((\App\Business::find($business->id)->isShop()))
            
            
            <tr>
                <td>1</td>
                <td>@lang('general.Total Income') </td>
                <td class="pull-right">
                <b>{{ format_number(App\Helpers\CurrencyConverter::convert($income + $sales)) }}</b>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>@lang('general.Total Expense') </td>
                <td class="pull-right">
                <b>{{ format_number(App\Helpers\CurrencyConverter::convert($expense + $purchase)) }}</b>
                </td>
            </tr>
            <tr>
                <td>3</td>
                <td>@lang('general.Total Defect') </td>
                <td class="pull-right">
                <b>{{ format_number(App\Helpers\CurrencyConverter::convert($defect) )}}</b>
                </td>
            </tr>
            
        @elseif(\App\Business::find($business->id)->isServiceShop())
            
            <tr>
                <td>1</td>
                <td>@lang('general.Total Income') </td>
                <td class="pull-right">
                <b>{{format_number( App\Helpers\CurrencyConverter::convert($income + $service)) }}</b>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>@lang('general.Total Expense') </td>
                <td class="pull-right">
                <b>{{ format_number(App\Helpers\CurrencyConverter::convert($expense) )}}</b>
                </td>
            </tr>

        @endif





        @if(\App\Business::find($business->id)->isServiceShop())
        <tr>
            <td colspan="2"><b>@lang('general.Net Balance')</b></td>
            <td class="pull-right"><b>{{ format_number(App\Helpers\CurrencyConverter::convert($totalserv) )}}</b>
            </td>
        </tr>
        @else
        <tr>
            <td colspan="2"><b>@lang('general.Net Balance')</b></td>
            <td class="pull-right"><b>{{format_number( App\Helpers\CurrencyConverter::convert($total) )}}</b>
            </td>
        </tr>
        @endif
        </tbody>
    </table>
    <p style="text-align: center; font-size: 15px;">
    Printed From FinancialMaster.app
    </p>
</body>

</html>
