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
           <img src="{{ storage_path('app/files/' . $mainbusiness->image_logo) }}" alt="Business Logo" style="width: 80%; margin-top: 10px;">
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
                       
                        <table id="datatable-buttons" class="table mb-5 table-striped dt-responsive nowrap">
                           <thead>
                           <th class="text-center" colspan="9">@lang('general.FINANCIAL INCOME BUDGETING')</th>
                           <tr class="ptexthead">
                               
                               <th>@lang('general.Code')</th>
                               <th>@lang('general.Description')</th>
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
                               <td colspan="6"><b>Carried Over</b></td>
                               <td >{{ $carryover}}</td>
                         
                               <td></td>
                           </tr>
                          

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
                                       <td></td>
                                           <td colspan="6"><b>{{ strtoupper($budgetSection->name) }}</b></td>
                                       
                                           <td></td>
                                           <td></td>
                                          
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
                                           $currentYearIncome = $budget->category->incomes()->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()->subSecond()])->sum('amount');
                                           $balance = $budget->budget - $currentYearIncome;

                                           if ($balance >= 0) {
                                               $totalBalance += abs($balance);
                                           } else {
                                               $totalPositive += abs($balance);
                                           }
                                       @endphp
                                           <tr>
                                               <td>{{ $budget->budget_code ?? 'None' }}</td>
                                               <td >{{ strtoupper($budget->category->name ?? 'None')  }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($budget->budget) }}</td>

                                               <td>{{ strtoupper($budget->category->incomes()->whereBetween('created_at', [now()->startOfYear(), now()->startOfYear()->addMonths(3)->subSecond()])->sum('amount') ?? 'None') }}</td>
                                               <td>{{ strtoupper($budget->category->incomes()->whereBetween('created_at', [now()->startOfYear()->addMonths(3), now()->startOfYear()->addMonths(6)->subSecond()])->sum('amount') ?? 'None') }}</td>
                                               <td>{{ strtoupper($budget->category->incomes()->whereBetween('created_at', [now()->startOfYear()->addMonths(6), now()->startOfYear()->addMonths(9)->subSecond()])->sum('amount') ?? 'None') }}</td>
                                               <td>{{ strtoupper($budget->category->incomes()->whereBetween('created_at', [now()->startOfYear()->addMonths(7), now()->startOfYear()->addMonths(12)->subSecond()])->sum('amount') ?? 'None') }}</td>

                                           @php
                                                       // Get the total income for the current year
                                                       $currentYearIncome = $budget->category->incomes()->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()->subSecond()])->sum('amount');
                                                       $compileIncome += $currentYearIncome;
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
                                               <td>{{$budbalance}}</td>
                                               <td>{{$budpositive}}</td>
                                           
                                           </tr>
                                       @endforeach

                                       <!-- Display total for the section -->
                                      
                               @endforeach
                                            <tr>
                                               <td colspan="2"><strong>Total</strong></td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalBudget) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportOne) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportTwo) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportThree) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalReportFour) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalBalance) }}</td>
                                               <td>{{ App\Helpers\CurrencyConverter::convert($totalPositive) }}</td>
                                           </tr>
                                   </tbody>
                               @else
                           
                               <tr><td class="text-center" colspan="9">No Expense Budgeted</td></tr>
                               <tr>
                                   <td></td>
                                   <td ><strong>Total</strong></td>
                                   <td colspan="7"></td>
                               </tr>
                               
                               @endif
                           </tbody>
                        </table>


                       <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                           <thead>
                            <th class="text-center" colspan="9">@lang('general.FINANCIAL EXPENSE BUDGETING')</th>
                           <tr class="ptexthead">
                               
                               <th>@lang('general.Code')</th>
                               <th>@lang('general.Description')</th>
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
                                       <td></td>
                                           <td colspan="6"><b>{{ strtoupper($budgetSection->name) }}</b></td>
                                       
                                           <td></td>
                                           <td></td>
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
                                               $currentYearIncome = $budget->category->expenses()->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()->subSecond()])->sum('amount');
                                               $compileExpense = $currentYearIncome;
                                               $balance = $budget->budget - $currentYearIncome;

                                              
                                           @endphp
                                               <tr>
                                                   <td>{{ $budget->budget_code ?? 'None' }}</td>
                                                   <td>{{ strtoupper($budget->category->name ?? 'None') }}</td>
                                                   <td>{{ App\Helpers\CurrencyConverter::convert($budget->budget) }}</td>

                                                   <!-- Expenses for January to March -->
                                                   <td>{{ strtoupper(App\Helpers\CurrencyConverter::convert($budget->category->expenses()->whereBetween('created_at', [now()->startOfYear(), now()->startOfYear()->addMonths(3)->subSecond()])->sum('amount') ?? 0)) }}</td>

                                                   <!-- Expenses for April to June -->
                                                   <td>{{ strtoupper(App\Helpers\CurrencyConverter::convert($budget->category->expenses()->whereBetween('created_at', [now()->startOfYear()->addMonths(3), now()->startOfYear()->addMonths(6)->subSecond()])->sum('amount') ?? 0)) }}</td>

                                                   <!-- Expenses for July to September -->
                                                   <td>{{ strtoupper(App\Helpers\CurrencyConverter::convert($budget->category->expenses()->whereBetween('created_at', [now()->startOfYear()->addMonths(6), now()->startOfYear()->addMonths(9)->subSecond()])->sum('amount') ?? 0)) }}</td>

                                                   <!-- Expenses for October to December -->
                                                   <td>{{ strtoupper(App\Helpers\CurrencyConverter::convert($budget->category->expenses()->whereBetween('created_at', [now()->startOfYear()->addMonths(9), now()->startOfYear()->addMonths(12)->subSecond()])->sum('amount') ?? 0)) }}</td>

                                                   @php
                                                       // Get the total expenses for the current year
                                                       $currentYearIncome = $budget->category->expenses()->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()->endOfMonth()])->sum('amount');
                                                       
                                                       // Calculate the balance
                                                       $balance = $budget->budget - $currentYearIncome;
                                                       
                                                       // Check if the balance is positive or negative
                                                       if ($balance >= 0) {
                                                           $budbalance = abs($balance); // Store positive balance in budbalance
                                                         
                                                           $budpositive = 0; // Set to 0 for positive balance
                                                           
                                                           $totalBalance +=  $budbalance;
                                                           $totalPositive += $budpositive;
                                                       } else {
                                                           $budpositive = abs($balance); // Store negative balance as positive in budpositive
                                                           $budbalance = 0; // Set to 0 for negative balance

                                                           $totalBalance +=  $budbalance;
                                                           $totalPositive += $budpositive;
                                                           
                                                       }
                                                   @endphp

                                                   <!-- Display the balance values -->
                                                   <td>{{ App\Helpers\CurrencyConverter::convert($budbalance) }}</td>
                                                   <td>{{ App\Helpers\CurrencyConverter::convert($budpositive) }}</td>
                                               </tr>
                                           @endforeach
                                   


                                       <!-- Display total for the section -->
                                       
                               
                               @endforeach
                               <tr>
                                   <td colspan="2"><strong>Total</strong></td>
                                   <td>{{ App\Helpers\CurrencyConverter::convert($totalBudget) }}</td>
                                   <td>{{ App\Helpers\CurrencyConverter::convert($totalReportOne) }}</td>
                                   <td>{{ App\Helpers\CurrencyConverter::convert($totalReportTwo) }}</td>
                                   <td>{{ App\Helpers\CurrencyConverter::convert($totalReportThree) }}</td>
                                   <td>{{ App\Helpers\CurrencyConverter::convert($totalReportFour) }}</td>
                                   <td>{{ App\Helpers\CurrencyConverter::convert($totalBalance) }}</td>
                                   <td>{{ App\Helpers\CurrencyConverter::convert($totalPositive) }}</td>
                               </tr>
                           @else
                           
                           <tr><td class="text-center" colspan="9">No Expense Budgeted</td></tr>
                           
                              <tr>
                                   <td></td>
                                   <td ><strong>Total</strong></td>
                                   <td colspan="7"></td>
                               </tr>
                           @endif
                           </tbody>
                       </table>


           </div>
           <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
                <div style="width:300px; ">
                            <p><strong>SUMMARY</strong></p>
                            <p>@lang('general.Income'): 
                                {{$compileIncome}}
                            </p>
                            <p>@lang('general.Expense'): 
                                {{$compileExpense}}
                            </p>
                            <p>@lang('general.Difference'): 
                                {{
                                    ($compileIncome)  -  ($compileExpense)
                                }}
                            </p>
                            <br>
                </div>
                <!-- Left-aligned "Approved By" Section -->
                <div >
                    <p>Approved By:</p>
                    <br> <!-- Blank line for Name -->
                     <br>
                    
                    <hr style="width: 140px; text-align: left; border: 1px solid black; margin: 5px 0;">
                    <small>Name</small>
                    <br><br>
                  
                    <hr style="width: 140px; text-align: left; border: 1px solid black; margin: 5px 0;">
                    <small>Signature</small>
                    <br><br>
                    <hr style="width: 140px; text-align: left; border: 1px solid black; margin: 5px 0;">
                    <small>Name</small>
                    <br><br>
                    <hr style="width: 140px; text-align: left; border: 1px solid black; margin: 5px 0;">
                    <small>Signature</small>
                    <br><br>
                    <hr style="width: 140px; text-align: left; border: 1px solid black; margin: 5px 0;">
                    <small>Name</small>
                    <br><br>
                    <hr style="width: 140px; text-align: left; border: 1px solid black; margin: 5px 0;">
                    <small>Signature</small>
                </div>

                <!-- Right-aligned "SUMMARY" Section -->
               
            </div>

    <p style="text-align: center; font-size: 15px;">
    Printed From FinancialMaster.app
    </p>

</body>

</html>
