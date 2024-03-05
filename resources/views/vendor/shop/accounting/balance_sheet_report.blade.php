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
                    <th colspan="3"></th>
                   
                </tr>
                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Current and Non Current Assets </h4> </th>
                  
                </tr>
                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Current Assets</h4> </th>
                   
                </tr>
                <tr>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>Name<h5> </th>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>XAF</h5></th>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>XAF</h5></th>
                </tr>
            </thead>
            <tbody>
              
                
                <tr>
                    <td>Cash </td>
                 
                    <td>{{round($cash, 0)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Accounts Receivables</td>
                    <td>{{round( $debts, 0)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Inventory</td>
                    <td>{{round($Inventory, 0)}}</td>
                   
                    <td></td>
                </tr>
                <tr>
                    <td>Prepaid Expenses</td>
                    <td>{{round($prepaid, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Short-term Investments</td>
                   
                    <td>{{round($s_investment, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Other Assets</td>
                   
                    <td>{{round($other, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Current assets</h4> </td>
                    <td></td>
                    <td>{{round($t_asset_a, 2)}}</td>
                </tr>

                <tr>
                    <td colspan="3"></td>
                   
                </tr>


                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Non Current Assets</h4> </th>
                   
                </tr>

                <tr>
                    <td>Property, Plant, and Equipment (PP&E) </td>
                    <td>{{round($ppe, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Long-term Investments</td>
                   
                    <td>{{round($l_investment, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Intangible Assets:</td>
                    <td>{{round($s_investment, 2)}}</td>
                    <td></td>
                </tr>
                
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Non-current assets</h4> </td>
                    <td></td>
                    <td>{{round($t_asset_b, 2)}}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Assets </h4> </td>
                    <td></td>
                    <td>{{round($t_assets, 2)}}</td>
                </tr>

                <tr>
                    <td colspan="3"></td>
                   
                </tr>
                
                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Equity and Liabilities </h4> </th>
                  
                </tr>
               
            
                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Current Liabilities</h4> </th>
                   
                </tr>
                <tr>
                    <td>Accounts payable</td>
                   
                    <td>{{round($stockborrow, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Short term Loans </td>
                    <td>{{round($s_debts, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Accrued Expenses </td>
                    <td>{{round($expenses, 2)}}</td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Current Liability</h4> </td>
                    <td></td>
                    <td>{{round($t_liab_a, 2)}}</td>
                </tr>
                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Non Current Liabilities</h4> </th>
                   
                </tr>
                <tr>
                    <td>Long term debt</td>

                    <td>{{round($l_debts, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Deferred Tax Liabilities</td>
                    <td>{{round($tax, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Other non-current liabilities</td>
                    <td>{{round($others, 2)}}</td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Non-current Liabilities</h4> </td>
                    <td></td>
                    <td>{{round($t_liab_b,2)}}</td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Liability</h4> </td>
                    <td></td>
                    <td>{{round($t_liab, 2)}}</td>
                </tr>
                <tr>
                    <td colspan="3"></td>
                   
                </tr>

                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Shareholders Equity</h4> </th>
                   
                </tr>

                <tr>
                    <td>Common stock</td>
                    <td>{{round($commonS,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Retained Earnings</td>
                    <td>{{round($retainedE,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Shareholders Equity</h4> </td>
                    <td></td>
                    <td>{{round($tsEquity,2)}}</td>
                    
                </tr>
                <tr>
                    <td colspan="3"></td>
                   
                </tr>

                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Income Statement Summary</h4> </th>
               
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Sales Revenue</h4> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>Sales</td>
                    <td>{{round($sales, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Purchases</td>
                    <td>{{round($purchases, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Begining Inventory</td>
                    <td>{{round($commonS, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Ending Inventory</td>
                  
                    <td>{{round($EndingInventory, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Cost of Goods Sold (COGS)</td>
                   
                    <td>{{round($cogs,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Gross Profit</td>
                   
                    <td>{{round($grossp,2)}}</td>
                   
                    <td>{{round($grossp,2)}}</td>
                    <td></td>
                </tr>

                

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>NET INCOME OR NET LOSS</h4> </td>
                    <td></td>
                    <td>{{round($grossp,2)}}</td>
                </tr>

            
            </tbody>
        </table>

    </div>
@endsection