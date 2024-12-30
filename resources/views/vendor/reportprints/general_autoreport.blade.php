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
           @if($mainbusiness->image_logo)
           <img src="{{ storage_path('app/files/' . $mainbusiness->image_logo) }}" alt="Business Logo" style="width: 100%;">
           <br/>
           <h2>{{ $title }}</h2>
            @php
                    $businesses = App\Business::whereIn('id', $business_ids)->get();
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
                    $businesses = App\Business::whereIn('id', $business_ids)->get();
                @endphp
                <p> <b>Businesses: </b>
                @foreach ($businesses as $business)
                    - {{ $business->name }}
                @endforeach </p>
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
                                                $total += $result->amountt($business_ids, $month, $year);
                                                $sales += $result->amountt($business_ids, $month, $year);
                                            }elseif ($result->id == 8) {
                                                $totalserv += $result->amountt($business_ids, $month, $year);
                                                $service += $result->amountt($business_ids, $month, $year);
                                            }elseif ($result->id == 2) {
                                                $total -= $result->amountt($business_ids, $month, $year);
                                                $purchase += $result->amountt($business_ids, $month, $year);
                                            } elseif ($result->id === 3) {
                                                $total -= $result->amountt($business_ids, $month, $year);
                                                $totalserv -= $result->amountt($business_ids, $month, $year);
                                                $expense += $result->amountt($business_ids,$month, $year);
                                            } elseif ($result->id == 4) {
                                                $total += $result->amountt($business_ids, $month, $year);
                                                $totalserv += $result->amountt($business_ids, $month, $year);
                                                $income += $result->amountt($business_ids, $month, $year);
                                            } elseif ($result->id == 5) {
                                                $total -= $result->amountt($business_ids, $month, $year);
                                                $defect += $result->amountt($business_ids, $month, $year);
                                            } elseif ($result->id == 6) {
                                               
                                                $transfer_out += $result->amountt($business_ids, $month,$year);
                                            } elseif ($result->id == 7) {

                                                $transfer_in += $result->amountt($business_ids, $month, $year);
                                            }
                                        @endphp



                                      
                                    @endforeach

                                    @if((\App\Business::find(get_b())->isShop()))
                                       
                                       
                                        <tr>
                                            <td>1</td>
                                            <td>@lang('general.Total Income') </td>
                                            <td class="pull-right">
                                            <b>{{format_number( App\Helpers\CurrencyConverter::convert($income + $sales) )}}</b>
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
                                            <b>{{ format_number(App\Helpers\CurrencyConverter::convert($defect)) }}</b>
                                            </td>
                                        </tr>
                                      
                                    @elseif(\App\Business::find(get_b())->isServiceShop())
                                       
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
                                            <b>{{format_number( App\Helpers\CurrencyConverter::convert($expense)) }}</b>
                                            </td>
                                        </tr>

                                    @endif





                                    @if(\App\Business::find(get_b())->isServiceShop())
                                    <tr>
                                        <td colspan="2"><b>@lang('general.Net Balance')</b></td>
                                        <td class="pull-right"><b>{{ format_number(App\Helpers\CurrencyConverter::convert($totalserv)) }}</b>
                                        </td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="2"><b>@lang('general.Net Balance')</b></td>
                                        <td class="pull-right"><b>{{ format_number(App\Helpers\CurrencyConverter::convert($total)) }}</b>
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
