@extends('layout.vendor')
@section('section')
    <x-bread stitle="New Sales" route="user.shop.balance_sheet_report" :title="$title"/>
    <div>
        <table border="1">
            <thead>
                <tr>
                    <th colspan="3">
                        <h2 style="text-align: center;">BUSINESS NAME</h2>
                    </th>
                </tr>
                <tr>
                    <th colspan="3">
                        <h4 style="text-align: center;">STATEMENT OF FINANCIAL POSITION FOR CAMPANY NAME AS AT [DATE] </h4>
                    </th>
                </tr>
                <tr>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>Current Assets<h5> </th>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>XAF</h5></th>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>XAF</h5></th>
                </tr>
            </thead>
            <tbody>
                @php
                $i = 1
                @endphp
              
                <tr>
                    <td>Cash </td>
                   
                    @php
                        $cash = 0;
                        $t_assets = 0;
                        $cash += $sales + $incomes;
                        $t_assets += $sales + $incomes + $debtOwed + $inventory + $prepaid;
                    @endphp
             
                    <td>{{round($cash, 0)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Accounts Receivables</td>
                    <td>{{round( $debtOwed, 0)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Inventory</td>
                    <td>{{round($inventory, 0)}}</td>
                   
                    <td></td>
                </tr>
                <tr>
                    <td>Prepaid Expenses</td>
                    <td>{{$prepaid}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Current assets</h4> </td>
                    <td></td>
                    <td>{{round($t_assets, 2)}}</td>
                </tr>

                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>


                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Non Current Assets </h4> </td>
                    <td></td>
                    <td></td>
                </tr>

                     @php
                        $t_asset_b = 0;
                        $t_asset_b += $ppe + $l_investment + $s_investment;
                    @endphp
              
        
                <tr>
                    <td>Property, Plant, and Equipment (PP&E) </td>
                    <td>{{$ppe}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Long-term Investments</td>
                   
                    <td>{{$l_investment}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Intangible Assets:</td>
                    <td>{{$s_investment}}</td>
                    <td></td>
                </tr>
                
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Non-current assets</h4> </td>
                    <td></td>
                    <td>{{round($t_asset_b, 2)}}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h3>Total Assets </h3> </td>
                    <td></td>
                    <td>{{round($t_asset_b + $t_assets, 2)}}</td>
                </tr>

                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Equity and Liabilities </h4> </td>
                    <td></td>
                    <td></td>
                </tr>
               
            
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Current Liabilities</h4> </td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Accounts payable</td>
                    @php
                        
                        $t_liab = 0;
                        $t_liab += $s_debts + $expenses;
                        $s_debts_li = 0;
                        $expense_li = 0;

                    @endphp
                   
                    <td>stock_borrow</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Short term Loans </td>
                    <td>{{$s_debts}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Accrued Expenses </td>
                    <td>{{round($expenses, 2)}}</td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Current Liability</h4> </td>
                    <td>{{round($t_liab, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Non Current Liabilities</h4> </td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Long term debt</td>
                    @php
                        
                        $t_liab_b = 0;
                        $t_liab_b = $l_debts + $tax + $others;

                        $l_debts_li = 0;
                        $tax_li = 0;
                        $other_li = 0;

                    @endphp
                    <td>{{$l_debts}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Deferred Tax Liabilities</td>
                    <td>{{round($tax, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Other non-current liabilities</td>
                    <td>{{$others}}</td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Non-current Liabilities</h4> </td>
                    <td></td>
                    <td>{{$t_liab_b}}</td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Liability</h4> </td>
                    <td></td>
                    <td>{{round($t_liab + $t_liab_b, 2)}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Shareholders Equity</h4> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>Common stock</td>
                    <td>{{$purchT}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Retained Earnings</td>
                    <td>{{$inventory}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Shareholders Equity</h4> </td>
                    <td></td>
                    <td>{{round($purchT + $inventory, 2)}}</td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Income Statement Summary</h4> </td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Sales Revenue</h4> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>Sales</td>
                    <td>{{$sales}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Purchases</td>
                    <td>{{$purchases}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Begining Inventory</td>
                    <td>{{$purchases}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Ending Inventory</td>
                    @php $end_inventory = $purchases-$sales-$defects @endphp
                    <td>{{$end_inventory}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Cost of Goods Sold (COGS)</td>
                    @php $cogs = $purchases - $end_inventory @endphp
                    <td>{{$cogs}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Gross Profit</td>
                    @php $gross_p = $cogs- $sales @endphp
                    <td>{{$gross_p}}</td>
                    <td></td>
                </tr>

                

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>NET INCOME OR NET LOSS</h4> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Net income(or net loss)</h4> </td>
                    <td></td>
                    <td></td>
                </tr>
               
                
            
            </tbody>
        </table>

    </div>
@endsection