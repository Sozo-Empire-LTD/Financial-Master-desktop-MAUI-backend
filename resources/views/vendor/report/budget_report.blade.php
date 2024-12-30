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

                        <form class="form-row" method="GET">
                                <div class="form-group col-md-2">
                                    <label for="year">@lang('general.Select Year')</label>
                                    <select name="year" id="year" class="form-control">
                                        @foreach(range(2000, now()->year + 2) as $year)
                                            <option value="{{ $year }}" {{ request()->get('year', now()->year) == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="form-group m-2 pt-1">
                                    <div class="input-group">
                                        <button type="submit" class="btn btn-success waves-effect m-2 waves-light rounded h-100">@lang('general.Apply Filter')</button>
                                    </div>
                                </div>
                            </form>

                            
                        </div>

                        <div class="col-lg-3">
                            <div class="text-lg-right">
                            <a href="{{ route('print.budgeting.report', [
                                                    'year' => $search['year'],
                                                  
                                                  
                                                ]) }}" 
                                                class="btn  btn-primary">
                                                    Print Report
                                                </a>
                            </div>
                        </div>
                    </div>
                <div id="layout" class="mb-5 table-responsive overflow-y-scroll">
                       
                          

                    <table id="datatable-buttons" style="font-size:12px;" class="table  mb-5 table-striped dt-responsive nowrap">
                            @php 
                                use Carbon\Carbon;
                                use App\Business;

                                $business = Business::find(get_b());
                                $yearStart = Carbon::createFromDate($search['year'])->startOfYear();

                                $secondQuarterIncome = $business->incomes()
                                    ->whereBetween('created_at', [
                                        $yearStart->copy()->addMonths(3),
                                        $yearStart->copy()->addMonths(6)->subSecond()
                                    ])
                                    ->exists();

                                $thirdQuarterIncome = $business->incomes()
                                    ->whereBetween('created_at', [
                                        $yearStart->copy()->addMonths(6),
                                        $yearStart->copy()->addMonths(9)->subSecond()
                                    ])
                                    ->exists();

                                $fourthQuarterIncome = $business->incomes()
                                    ->whereBetween('created_at', [
                                        $yearStart->copy()->addMonths(9),
                                        $yearStart->copy()->addMonths(12)->subSecond()
                                    ])
                                    ->exists();
                                
                                $secondQuarterExpense = $business->expenses()
                                    ->whereBetween('created_at', [
                                        $yearStart->copy()->addMonths(3),
                                        $yearStart->copy()->addMonths(6)->subSecond()
                                    ])
                                    ->exists();

                                $thirdQuarterExpense = $business->expenses()
                                    ->whereBetween('created_at', [
                                        $yearStart->copy()->addMonths(6),
                                        $yearStart->copy()->addMonths(9)->subSecond()
                                    ])
                                    ->exists();

                                $fourthQuarterExpense = $business->expenses()
                                    ->whereBetween('created_at', [
                                        $yearStart->copy()->addMonths(9),
                                        $yearStart->copy()->addMonths(12)->subSecond()
                                    ])
                                    ->exists();
                            @endphp
                               
                           <thead>
                             @if ($secondQuarterIncome)
                                <th></th>
                               @endif
                               @if ($thirdQuarterIncome)
                               <th></th>
                               @endif
                               <th class="text-center" colspan="8">@lang('general.INCOME')</th>
                               <th></th>
                               @if ($fourthQuarterIncome)
                                <th></th>
                               @endif
                          
                           <tr class="ptexthead">
                          
                               <th>@lang('general.Code')</th>
                               <th colspan="3">@lang('general.Description')</th>
                               <th>@lang('general.Budget')</th>
                               <th>@lang('general.First Quarter')</th>
                               
                               @if ($secondQuarterIncome)
                                    <th>@lang('general.Second Quarter')</th>
                                @endif

                                @if ($thirdQuarterIncome)
                                    <th>@lang('general.Third Quarter')</th>
                                @endif

                                @if ($fourthQuarterIncome)
                                    <th>@lang('general.Fourth Quarter')</th>
                                @endif
                               <th>@lang('general.Total')</th>
                               <th class="text-right">@lang('general.Balance')</th>
                               <th class="text-right">@lang('general.Positive')</th>
                           </tr>
                    
                           </thead>
                           <tbody>
                           <tr>
                               <td></td>
                               <td colspan="6"><b>Balance Brought Forward</b></td>
                               @if ($secondQuarterIncome)
                               <td></td>
                               @endif
                               @if ($thirdQuarterIncome)
                               <td></td>
                               @endif
                               <td class="text-center">{{format_number($carryover)}}</td>
                               <td class="text-right">0.00</td>
                               @if ($fourthQuarterIncome)
                               <td></td>
                               @endif
                              
                             
                         
                    
                           </tr>
                        
                           @php 
                           $balancetotal = $carryover;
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
                                   $incometots = 0;
                               @endphp
                               @foreach ($budgetIncomeSections as $budgetSection)

                           
                                   
                                       @php
                                           $total = 0; // Initialize section total
                                       @endphp

                                       <tr>
                                       <td></td>
                                           <td colspan="3"><b>{{ strtoupper($budgetSection->name) }}</b></td>
                                       
                                           <td colspan="4"></td>
                                           @if ($secondQuarterIncome)
                                                <td></td>
                                                @endif
                                                @if ($thirdQuarterIncome)
                                                <td></td>
                                                @endif
                                                @if ($fourthQuarterIncome)
                                                <td></td>
                                                @endif
                                           <td></td>
                                          
                                           <!-- Display the budget section name -->
                                       </tr>
                                       @foreach ($budgetSection->budgetings as $k => $budget)
                                       @php
                                           // Sum up the totals for each column
                                           $totalBudget += $budget->budget;

                                           $yearStart = \Carbon\Carbon::createFromDate($search['year'])->startOfYear();

                                            $reportOne = $budget->category->incomes()->whereBetween('created_at', [$yearStart, $yearStart->copy()->addMonths(3)->subSecond()])->sum('amount');
                                            $totalReportOne += $reportOne;

                                            $reportTwo = $budget->category->incomes()->whereBetween('created_at', [$yearStart->copy()->addMonths(3), $yearStart->copy()->addMonths(6)->subSecond()])->sum('amount');
                                            $totalReportTwo += $reportTwo;

                                            $reportThree = $budget->category->incomes()->whereBetween('created_at', [$yearStart->copy()->addMonths(6), $yearStart->copy()->addMonths(9)->subSecond()])->sum('amount');
                                            $totalReportThree += $reportThree;

                                            $reportFour = $budget->category->incomes()->whereBetween('created_at', [$yearStart->copy()->addMonths(9), $yearStart->copy()->addMonths(12)->subSecond()])->sum('amount');
                                            $totalReportFour += $reportFour;

                                           // Calculate balance and positive
                                           $currentYearIncome = $reportOne + $reportTwo +  $reportThree + $reportFour;
                                           $incometots += $currentYearIncome;
                                           $balancetotal +=  $incometots;
                                           $balance = $budget->budget - $currentYearIncome;

                                           if ($balance >= 0) {
                                               $totalBalance += abs($balance);
                                           } else {
                                               $totalPositive += abs($balance);
                                               
                                           }
                                       @endphp
                                           <tr>
                                               <td>{{ $budget->budget_code ?? 'None' }}</td>
                                               <td colspan="3" >{{ strtoupper($budget->category->name ?? 'None')  }}</td>
                                               <td>{{ format_number(App\Helpers\CurrencyConverter::convert($budget->budget)) }}</td>

                                               
                                               <td>{{ format_number( $reportOne ?? 'None') }}</td>
                                               @if ($secondQuarterIncome)
                                                    <td>{{ format_number( $reportTwo ?? 'None') }}</td>
                                                @endif
                                                @if ($thirdQuarterIncome)
                                                    <td>{{ format_number( $reportThree ?? 'None') }}</td>
                                                @endif
                                                @if ($fourthQuarterIncome)
                                                    <td>{{ format_number( $reportFour ?? 'None') }}</td>
                                                @endif
                                               
                                              
                                              
                                               <td>{{ format_number($currentYearIncome)}}</td>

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
                                               <td class="text-right">{{format_number($budbalance)}}</td>
                                               <td class="text-right">{{format_number($budpositive)}}</td>
                                           
                                           </tr>
                                       @endforeach

                                       <!-- Display total for the section -->
                                      
                               @endforeach
                                            <tr>
                                                <td></td>
                                               <td colspan="3"><strong>Total</strong></td>
                                               <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalBudget)) }}</td>
                                               <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportOne)) }}</td>
                                               @if ($secondQuarterIncome)
                                                    <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportTwo)) }}</td>
                                                @endif
                                                @if ($thirdQuarterIncome)
                                                    <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportThree)) }}</td>
                                                @endif
                                                @if ($fourthQuarterIncome)
                                                    <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportFour) )}}</td>
                                                @endif
                                                                
                                             
                                             
                                               <td>{{format_number($incometots)}}</td>
                                               <td class="text-right">{{ format_number(App\Helpers\CurrencyConverter::convert($totalBalance)) }}</td>
                                               <td class="text-right">{{ format_number(App\Helpers\CurrencyConverter::convert($totalPositive)) }}</td>
                                              
                                           </tr>
                                   </tbody>
                               @else
                           

                               @if ($secondQuarterIncome)
                               <td></td>
                               @endif
                               @if ($thirdQuarterIncome)
                               <td></td>
                               @endif
                               <tr><td class="text-center" colspan="9">No Income Budgeted</td></tr>
                               @if ($fourthQuarterIncome)
                               <td></td>
                               @endif
                             
                               <tr>
                                   <td></td>
                                   <td colspan="4" ><strong>Total</strong></td>
                                   @if ($secondQuarterIncome)
                                    <td></td>
                                    @endif
                                    @if ($thirdQuarterIncome)
                                    <td></td>
                                    @endif
                                    @if ($fourthQuarterIncome)
                                    <td></td>
                                    @endif
                                   <td colspan="5"></td>
                               </tr>
                               
                               @endif
                           </tbody>
                    </table>


                    <table id="datatable-buttons"  style="font-size:12px;" class="table table-striped dt-responsive nowrap">
                               
                               <thead>
                                    @if ($secondQuarterExpense)
                                       <th></th>
                                       @endif
                                       @if ($thirdQuarterExpense)
                                       <th></th>
                                       @endif
                                       <th class="text-center" colspan="8">@lang('general.EXPENDITURE')</th>
                                        <th></th>
                                       @if ($fourthQuarterExpense)
                                       <th></th>
                                      @endif

                               <tr class="ptexthead">
                                   
                                   <th>@lang('general.Code')</th>
                                   <th colspan="3">@lang('general.Description')</th>
                                   <th>@lang('general.Budget')</th>
                                   <th>@lang('general.First Quarter')</th>
                                   @if ($secondQuarterExpense)
                                           <th>@lang('general.Second Quarter')</th>
                                       @endif
       
                                       @if ($thirdQuarterExpense)
                                           <th>@lang('general.Third Quarter')</th>
                                       @endif
       
                                       @if ($fourthQuarterExpense)
                                           <th>@lang('general.Fourth Quarter')</th>
                                       @endif
                                   <th>@lang('general.Total')</th>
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
                                       $exptots = 0;
       
                                   @endphp
                                   @foreach ($budgetExpenseSections as $budgetSection)
       
                               
                                       
                                           @php
                                               $total = 0; // Initialize section total
                                           @endphp
       
                                           <tr>
                                           <td></td>
                                               <td colspan="3"><b>{{ strtoupper($budgetSection->name) }}</b></td>
                                           
                                               <td colspan="4"></td>
                                                  @if ($secondQuarterExpense)
                                                       <td></td>
                                                       @endif
                                                       @if ($thirdQuarterExpense)
                                                       <td></td>
                                                       @endif
                                                       @if ($fourthQuarterExpense)
                                                       <td></td>
                                                       @endif
                                                  <td></td>
                                               <!-- Display the budget section name -->
                                           </tr>
                                           
                                               @foreach ($budgetSection->budgetings as $k => $budget)
                                               @php
                                                   // Sum up the totals for each column
                                                   $totalBudget += $budget->budget;
       
                                                   $yearStart = \Carbon\Carbon::createFromDate($search['year'])->startOfYear();
       
                                                   $reportOne = $budget->category->expenses()->whereBetween('created_at', [$yearStart, $yearStart->copy()->addMonths(3)->subSecond()])->sum('amount');
                                                   $totalReportOne += $reportOne;
       
                                                   $reportTwo = $budget->category->expenses()->whereBetween('created_at', [$yearStart->copy()->addMonths(3), $yearStart->copy()->addMonths(6)->subSecond()])->sum('amount');
                                                   $totalReportTwo += $reportTwo;
       
                                                   $reportThree = $budget->category->expenses()->whereBetween('created_at', [$yearStart->copy()->addMonths(6), $yearStart->copy()->addMonths(9)->subSecond()])->sum('amount');
                                                   $totalReportThree += $reportThree;
       
                                                   $reportFour = $budget->category->expenses()->whereBetween('created_at', [$yearStart->copy()->addMonths(9), $yearStart->copy()->addMonths(12)->subSecond()])->sum('amount');
                                                   $totalReportFour += $reportFour;


       
       
                                                   // Calculate balance and positive
                                                   $currentYearIncome = $reportOne + $reportTwo +  $reportThree + $reportFour;
                                                   $exptots += $currentYearIncome;
                                                   $balancetotal -=  $exptots;
                                                   $balance = $currentYearIncome;
       
                                                   
                                               @endphp
                                                   <tr>
                                                       <td>{{ $budget->budget_code ?? 'None' }}</td>
                                                       <td colspan="3">{{ strtoupper($budget->category->name ?? 'None') }}</td>
                                                       <td>{{ format_number(App\Helpers\CurrencyConverter::convert($budget->budget)) }}</td>
       
                                                       <td>{{ format_number( $reportOne ?? 'None') }}</td>
                                                      @if ($secondQuarterExpense)
                                                           <td>{{ format_number( $reportTwo ?? 'None') }}</td>
                                                       @endif
                                                       @if ($thirdQuarterExpense)
                                                           <td>{{ format_number( $reportThree ?? 'None') }}</td>
                                                       @endif
                                                       @if ($fourthQuarterExpense)
                                                           <td>{{ format_number( $reportFour ?? 'None') }}</td>
                                                       @endif
                                                       <td>{{ format_number($currentYearIncome)}}</td>
       
                                                       @php
                                                           // Get the total expenses for the current year
                                                           $currentYearIncome = $reportOne + $reportTwo +  $reportThree + $reportFour;
                                                           
                                                           // Calculate the balance
                                                           $balance = $budget->budget - $currentYearIncome;
                                                           
                                                           // Check if the balance is positive or negative
                                                           if ($balance >= 0) {
                                                               $budbalance = abs($balance); // Store positive balance in budbalance
                                                               
                                                               $budpositive = 0; // Set to 0 for positive balance
                                                               
                                                               $totalBalance +=  abs($budbalance);
                                                               $totalPositive += abs($budpositive);
                                                           } else {
                                                               $budpositive = abs($totalPositive - $balance); // Store negative balance as positive in budpositive
                                                               $budbalance = 0; // Set to 0 for negative balance
       
                                                               $totalBalance +=  abs($budbalance);
                                                               $totalPositive += abs($budpositive);
                                                              
                                                           }
       
                                                       @endphp
       
                                                       <!-- Display the balance values -->
                                                       <td class="text-center">{{ App\Helpers\CurrencyConverter::convert($budbalance) }}</td>
                                                       <td class="text-center">{{ App\Helpers\CurrencyConverter::convert($budpositive) }}</td>
                                                   </tr>
                                                   
                                               @endforeach
                                       
       
       
                                           <!-- Display total for the section -->
                                           
                                   
                                   @endforeach
                                   <tr>
                                   <td></td>
                                       <td colspan="3"><strong>Total</strong></td>
                                       <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalBudget) )}}</td>
                                       <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportOne)) }}</td>

                                       @if ($secondQuarterExpense)
                                           <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportTwo)) }}</td>
                                       @endif
                                       @if ($thirdQuarterExpense)
                                           <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportThree)) }}</td>
                                       @endif
                                       @if ($fourthQuarterExpense)
                                           <td>{{ format_number(App\Helpers\CurrencyConverter::convert($totalReportFour)) }}</td>
                                       @endif
                                       <td>{{format_number( $exptots )}}</td>
                                       <td class="text-center">{{ format_number(App\Helpers\CurrencyConverter::convert($totalBalance)) }}</td>
                                        <td class="text-center">{{ format_number(App\Helpers\CurrencyConverter::convert($totalPositive)) }}</td>
                     
                                   </tr>

                                   <tr>
                                   <td></td>
                                       <td colspan="5"><strong>BALANCE</strong></td>
                                       
                                      

                                       @if ($secondQuarterExpense)
                                           <td></td>
                                       @endif
                                       @if ($thirdQuarterExpense)
                                           <td></td>
                                       @endif
                                       @if ($fourthQuarterExpense)
                                           <td></td>
                                       @endif
                                       <td>{{ format_number($balancetotal) }}</td>
                                       <td class="text-center"></td>
                                        <td class="text-center"></td>
                                   </tr>
                               @else
                               
                              

                               @if ($secondQuarterExpense)
                               <td></td>
                               @endif
                               @if ($thirdQuarterExpense)
                               <td></td>
                               @endif
                               <tr><td class="text-center" colspan="9">No Expenditure Budgeted</td></tr>
                               @if ($fourthQuarterExpense)
                               <td></td>
                               @endif
                             
                               
                               <tr>
                                   <td></td>
                                   <td colspan="3" ><strong>Total</strong></td>
                                   @if ($secondQuarterExpense)
                                    <td></td>
                                    @endif
                                    @if ($thirdQuarterExpense)
                                    <td></td>
                                    @endif
                                    @if ($fourthQuarterExpense)
                                    <td></td>
                                    @endif
                                   <td colspan="5"></td>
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
