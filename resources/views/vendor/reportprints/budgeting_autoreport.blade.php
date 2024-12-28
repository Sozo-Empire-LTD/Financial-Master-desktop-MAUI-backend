<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Budgeting Report</title>
    <style>
         @page {
            size: landscape;
            margin: 9;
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

        .flex-container {
        display: flex;
        flex-wrap: nowrap;
        width: 100%;
        }

        .flex-container > div {
        background-color: #f1f1f1;
        width: 170px;
       
        text-align: center;
        
       
        }

        .centtext{
            text-align: center;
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
         
        }

        .table th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
        <div class="header">
           @if($mainbusiness->image_logo)
           <img src="{{ storage_path('app/files/' . $mainbusiness->image_logo) }}" alt="Business Logo" style="width: 100%; margin-top: 10px;">
           <br/>
           <h2>{{ $title }}</h2>
         

           @else
           <h1>{{ $mainbusiness->name }}</h1>
           <p>{{ $mainbusiness->address }}</p>
           <p>{{ $mainbusiness->local }}</p>
           <h2>{{ $title }}</h2>
          

           @endif
       </div>
       @php
            $compileIncome = 0; 
            $compileExpense = 0; 
        @endphp

        <div id="layout" style="font-size:12px;" class="table-responsive overflow-y-scroll">
                       
        <table id="datatable-buttons" style="font-size:12px;" class="table  mb-5 table-striped dt-responsive nowrap">
                           <thead>
                           <th class="text-center" colspan="11">@lang('general.FINANCIAL INCOME BUDGETING')</th>
                           <tr class="ptexthead">
                               
                               <th>@lang('general.Code')</th>
                               <th colspan="3">@lang('general.Description')</th>
                               <th>@lang('general.Budget')</th>
                               <th>@lang('general.First Report')</th>
                               <th>@lang('general.Second Report')</th>
                               <th>@lang('general.Third Report')</th>
                               <th>@lang('general.Fourth Report')</th>
                               <th class="text-right">@lang('general.Balance')</th>
                               <th class="text-right">@lang('general.Positive')</th>
                           </tr>
                    
                           </thead>
                           <tbody>
                           <tr>
                               <td></td>
                               <td colspan="8"><b>CARRIED OVER</b></td>
                               <td class="text-right">0</td>
                               <td class="text-right">{{ $carryover}}</td>
                         
                    
                           </tr>
                          

                           @php 
                           $balancetotal = 0;
                           @endphp
                           @if($budgetIncomeSections && $budgetIncomeSections->isNotEmpty())
                               @php
                                   // Initialize the total variables
                                   $totalBudget = 0;
                                   $totalReportOne = 0;
                                   $totalReportTwo = 0;
                                   $totalReportThree = 0;
                                   $totalReportFour = 0;
                                   $totalBalance = 0;
                                   $totalPositive = 0;
                               @endphp
                               @foreach ($budgetIncomeSections as $budgetSection)

                           
                                   
                                       @php
                                           $total = 0; // Initialize section total
                                       @endphp

                                       <tr>
                                            <td style="width: 50px;"></td>
                                            <td colspan="3" style="width: 150px; word-wrap: break-word; word-break: break-word; white-space: normal;">
                                                <b>{{ strtoupper($budgetSection->name) }}</b>
                                            </td>
                                            <td colspan="6" style="width: 200px;"></td>
                                            <td style="width: 50px;"></td>
                                            <!-- Display the budget section name -->
                                        </tr>

                                       @foreach ($budgetSection->budgetings as $k => $budget)
                                       @php
                                           // Sum up the totals for each column
                                           $totalBudget += $budget->budget;

                                           $reportOne = $budget->category->incomes()->whereBetween('created_at', [now()->startOfYear(), now()->startOfYear()->addMonths(3)->subSecond()])->sum('amount');
                                           $totalReportOne += $reportOne;

                                           $reportTwo = $budget->category->incomes()->whereBetween('created_at', [now()->startOfYear()->addMonths(3), now()->startOfYear()->addMonths(6)->subSecond()])->sum('amount');
                                           $totalReportTwo += $reportTwo;

                                           $reportThree = $budget->category->incomes()->whereBetween('created_at', [now()->startOfYear()->addMonths(6), now()->startOfYear()->addMonths(9)->subSecond()])->sum('amount');
                                           $totalReportThree += $reportThree;

                                           $reportFour = $budget->category->incomes()->whereBetween('created_at', [now()->startOfYear()->addMonths(7), now()->startOfYear()->addMonths(12)->subSecond()])->sum('amount');
                                           $totalReportFour += $reportFour;

                                           // Calculate balance and positive
                                           $currentYearIncome = $reportOne + $reportTwo +  $reportThree + $reportFour;
                                           $balance = $budget->budget - $currentYearIncome;

                                           if ($balance >= 0) {
                                               $totalBalance += abs($balance);
                                           } else {
                                               $totalPositive += abs($balance) + $carryover;
                                               $balancetotal +=  $totalPositive;
                                           }
                                       @endphp
                                           <tr>
                                               <td>{{ $budget->budget_code ?? 'None' }}</td>
                                               <td colspan="3" >{{ strtoupper($budget->category->name ?? 'None')  }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($budget->budget) }}</td>

                                               <td>{{ strtoupper( $reportOne ?? 'None') }}</td>
                                               <td>{{ strtoupper( $reportTwo ?? 'None') }}</td>
                                               <td>{{ strtoupper( $reportThree ?? 'None') }}</td>
                                               <td>{{ strtoupper( $reportFour ?? 'None') }}</td>

                                           @php
                                                       // Get the total income for the current year
                                                       $currentYearIncome = $reportOne + $reportTwo +  $reportThree + $reportFour;
                                                      
                                                       // Calculate the balance
                                                       $balance = $budget->budget - $currentYearIncome;
                                                       
                                                       // Check if the balance is positive or negative
                                                       if ($balance >= 0) {
                                                           $budbalance = abs($balance); // Store positive balance in budbalance
                                                           $budpositive = 0; // No need to store for negative balance
                                                       } else {
                                                           $budpositive = abs($balance); // Store negative balance as positive in budpositive
                                                           $budbalance = 0; // No need to store for positive balance
                                                       }
                                                   @endphp
                                               <td class="text-right">{{$budbalance}}</td>
                                               <td class="text-right">{{$budpositive}}</td>
                                           
                                           </tr>
                                       @endforeach

                                       <!-- Display total for the section -->
                                      
                               @endforeach
                                            <tr>
                                                <td></td>
                                               <td colspan="3"><strong>Total</strong></td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalBudget) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportOne) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportTwo) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportThree) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportFour) }}</td>
                                               <td class="text-right">{{ App\Helpers\CurrencyConverter::convert($totalBalance) }}</td>
                                               <td class="text-right">{{ App\Helpers\CurrencyConverter::convert($totalPositive) }}</td>
                                           </tr>
                                   </tbody>
                               @else
                           
                               <tr><td class="centtext" colspan="11">No Income Budgeted</td></tr>
                               <tr>
                                   <td></td>
                                   <td colspan="3"><strong>Total</strong></td>
                                   <td colspan="7"></td>
                               </tr>
                               
                               @endif
                           </tbody>
                    </table>


                    <table id="datatable-buttons"  style="font-size:12px;" class="centtext table table-striped dt-responsive nowrap">
                        <thead>
                        <th class="centtext text-center" colspan="11">@lang('general.FINANCIAL EXPENSE BUDGETING')</th>
                        <tr class="ptexthead">
                            
                            <th>@lang('general.Code')</th>
                            <th colspan="3" >@lang('general.Description')</th>
                            <th>@lang('general.Budget')</th>
                            <th>@lang('general.First Report')</th>
                            <th>@lang('general.Second Report')</th>
                            <th>@lang('general.Third Report')</th>
                            <th>@lang('general.Fourth Report')</th>
                            <th class="text-right">@lang('general.Balance')</th>
                            <th class="text-right">@lang('general.Negative')</th>
                        </tr>
                
                        </thead>
                        <tbody>
                        

                        @if($budgetExpenseSections && $budgetExpenseSections->isNotEmpty())
                            @php
                                // Initialize the total variables
                                $totalBudget = 0;
                                $totalReportOne = 0;
                                $totalReportTwo = 0;
                                $totalReportThree = 0;
                                $totalReportFour = 0;
                                $totalBalance = 0;
                                $totalPositive = 0;

                                $OtotalBudget = 0;
                                $OtotalReportOne = 0;
                                $OtotalReportTwo = 0;
                                $OtotalReportThree = 0;
                                $OtotalReportFour = 0;
                                $OtotalBalance = 0;
                                $OtotalPositive = 0;

                            @endphp
                            @foreach ($budgetExpenseSections as $budgetSection)

                        
                                
                                    @php
                                        $total = 0; // Initialize section total
                                    @endphp

                                    <tr>
                                            <td style="width: 50px;"></td>
                                            <td colspan="3" style="width: 150px; word-wrap: break-word; word-break: break-word; white-space: normal;">
                                                <b>{{ strtoupper($budgetSection->name) }}</b>
                                            </td>
                                            <td colspan="6" style="width: 200px;"></td>
                                            <td style="width: 50px;"></td>
                                            <!-- Display the budget section name -->
                                        </tr>

                                    
                                        @foreach ($budgetSection->budgetings as $k => $budget)
                                        @php
                                            // Sum up the totals for each column
                                            $totalBudget += $budget->budget;

                                            $reportOne =  $budget->category->expenses()->whereBetween('created_at', [now()->startOfYear(), now()->startOfYear()->addMonths(3)->subSecond()])->sum('amount');
                                            $totalReportOne += $reportOne;

                                            $reportTwo = $budget->category->expenses()->whereBetween('created_at', [now()->startOfYear()->addMonths(3), now()->startOfYear()->addMonths(6)->subSecond()])->sum('amount');
                                            $totalReportTwo += $reportTwo;

                                            $reportThree = $budget->category->expenses()->whereBetween('created_at', [now()->startOfYear()->addMonths(6), now()->startOfYear()->addMonths(9)->subSecond()])->sum('amount');
                                            $totalReportThree += $reportThree;

                                            $reportFour = $budget->category->expenses()->whereBetween('created_at', [now()->startOfYear()->addMonths(9), now()->startOfYear()->addMonths(12)->subSecond()])->sum('amount');
                                            $totalReportFour += $reportFour;

                                            // Calculate balance and positive
                                            $currentYearIncome = $reportOne + $reportTwo +  $reportThree + $reportFour;
                                            
                                            $balance = $budget->budget - $currentYearIncome;

                                            
                                        @endphp
                                            <tr>
                                                <td>{{ $budget->budget_code ?? 'None' }}</td>
                                                <td colspan="3">{{ strtoupper($budget->category->name ?? 'None') }}</td>
                                                <td>{{ App\Helpers\CurrencyConverter::convert($budget->budget) }}</td>

                                                <td>{{ strtoupper( $reportOne ?? 'None') }}</td>
                                                <td>{{ strtoupper( $reportTwo ?? 'None') }}</td>
                                                <td>{{ strtoupper( $reportThree ?? 'None') }}</td>
                                                <td>{{ strtoupper( $reportFour ?? 'None') }}</td>

                                                @php
                                                    // Get the total expenses for the current year
                                                    $currentYearIncome = $reportOne + $reportTwo +  $reportThree + $reportFour;
                                                    
                                                    // Calculate the balance
                                                    $balance = $budget->budget - $currentYearIncome;
                                                    
                                                    // Check if the balance is positive or negative
                                                    if ($balance >= 0) {
                                                        $budbalance = abs($balance); // Store positive balance in budbalance
                                                        
                                                        $budpositive = 0; // Set to 0 for positive balance
                                                        
                                                        $totalBalance +=  $budbalance;
                                                        $totalPositive += $budpositive;
                                                    } else {
                                                        $budpositive = abs($totalPositive - $balance); // Store negative balance as positive in budpositive
                                                        $budbalance = 0; // Set to 0 for negative balance

                                                        $totalBalance +=  $budbalance;
                                                        $totalPositive += $budpositive;
                                                        $balancetotal -=  $budpositive;
                                                        
                                                    }
                                                @endphp

                                                <!-- Display the balance values -->
                                                <td class="text-right">{{ App\Helpers\CurrencyConverter::convert($budbalance) }}</td>
                                                <td class="text-right">- {{ App\Helpers\CurrencyConverter::convert($budpositive) }}</td>
                                            </tr>
                                        @endforeach
                                


                                    <!-- Display total for the section -->
                                    
                            
                            @endforeach
                            <tr>
                                <td></td>
                                <td colspan="3"><strong>Total</strong></td>
                                <td>{{ App\Helpers\CurrencyConverter::convert($totalBudget) }}</td>
                                <td>{{ App\Helpers\CurrencyConverter::convert($totalReportOne) }}</td>
                                <td>{{ App\Helpers\CurrencyConverter::convert($totalReportTwo) }}</td>
                                <td>{{ App\Helpers\CurrencyConverter::convert($totalReportThree) }}</td>
                                <td>{{ App\Helpers\CurrencyConverter::convert($totalReportFour) }}</td>
                                <td class="text-center">{{ App\Helpers\CurrencyConverter::convert($totalBalance) }}</td>
                                <td class="text-center">{{ App\Helpers\CurrencyConverter::convert($balancetotal) }}</td>
                            </tr>
                        @else
                        
                        <tr><td class="text-center" colspan="11">No Expenditure Budgeted</td></tr>
                        
                            <tr>
                                <td></td>
                                <td colspan="3"><strong>Total</strong></td>
                                <td colspan="7"></td>
                            </tr>
                        @endif
                        </tbody>
                    </table>


           </div>
           <div  class="flex-container">

                <!-- Left-aligned "SUMMARY" Section -->
               

               

            </div>
            <table style="margin:20px;">
                <tr >
                    <th >
                                                     <!-- Right-aligned "Approved By" Section -->
                            <div >
                                <p>Approved By:</p>
                                <br> <!-- Blank line for Name -->
                         

                                <div style="text-align: left; margin-bottom: 10px; ">
                                    <hr style="width: 140px;  border: 1px solid black;">
                                    <small>Name</small>
                                </div>

                                <div style="text-align: left; margin-bottom: 10px;">
                                    <hr style="width: 140px;  border: 1px solid black;">
                                    <small>Signature</small>
                                </div>

                                <div style="text-align: left; margin-bottom: 10px;">
                                    <hr style="width: 140px; border: 1px solid black;">
                                    <small>Name</small>
                                </div>

                                <div style="text-align: left; margin-bottom: 10px;">
                                    <hr style="width: 140px;  border: 1px solid black;">
                                    <small>Signature</small>
                                </div>

                                <div style="text-align: left; margin-bottom: 10px;">
                                    <hr style="width: 140px;  border: 1px solid black;">
                                    <small>Name</small>
                                </div>

                                <div style="text-align: left; margin-bottom: 10px;">
                                    <hr style="width: 140px; border: 1px solid black;">
                                    <small>Signature</small>
                                </div>
                            </div>

                    </th>
                    <th >
                        <div style="text-align: left; margin-left: 700px;" >
                            <p><strong>SUMMARY</strong></p>
                            <p>@lang('general.Income'): {{$compileIncome}}</p>
                            <p>@lang('general.Expenditure'): {{$compileExpense}}</p>
                            <p>@lang('general.Difference'): {{($compileIncome) - ($compileExpense)}}</p>
                            <br>
                        </div>

                    </th>
                    

                </tr>
            </table>


    <p style="text-align: center; font-size: 15px;">
    Printed From FinancialMaster.app
    </p>

</body>

</html>
