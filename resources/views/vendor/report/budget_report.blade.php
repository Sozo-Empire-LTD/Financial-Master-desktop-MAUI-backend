@extends('layout.vendor') 
<link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title" />
    <div class="repcontainer">
  
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-9">
                            <form class="form-row">
                                <div class="form-group col-md-12">
                                    <div class="input-group">
                                      

                                    
                                        <button type="submit"
                                            class="btn btn-success waves-effect m-2 waves-light rounded h-100">@lang('general.Apply Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-3">
                            <div class="text-lg-right">
                            <a href="{{ route('print.budgeting.report', [
                                                    'from' => $search['from'],
                                                    'to' => $search['to'],
                                                  
                                                ]) }}" 
                                                class="btn  btn-primary">
                                                    Print Report
                                                </a>
                            </div>
                        </div>
                    </div>
                <div id="layout" class="mb-5 table-responsive overflow-y-scroll">
                       
                          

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
                </div> <!-- end card body-->
               
            </div> <!-- end card -->
            
        </div> <!-- end col -->
    </div>
    </div>
@endsection

@section('script')
    <script>
        let business_ids = {!! json_encode(get_b()) !!};
       
        $("#business").val(business_ids);

   
    </script>
@endsection
