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
                 
                    <td>{{format_number($cash, 0)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Accounts Receivables</td>
                    <td>{{format_number( $debts, 0)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Inventory</td>
                    <td>{{format_number($Inventory, 0)}}</td>
                   
                    <td></td>
                </tr>
                <tr>
                    <td>Prepaid Expenses</td>
                    <td>{{format_number($prepaid, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Short-term Investments</td>
                   
                    <td>{{format_number($s_investment, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Other Assets</td>
                   
                    <td>{{format_number($other, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Current assets</h4> </td>
                    <td></td>
                    <td>{{format_number($t_asset_a, 2)}}</td>
                </tr>

                <tr>
                    <td colspan="3"></td>
                   
                </tr>


                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Non Current Assets</h4> </th>
                   
                </tr>

                <tr>
                    <td>Property, Plant, and Equipment (PP&E) </td>
                    <td>{{format_number($ppe, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Long-term Investments</td>
                   
                    <td>{{format_number($l_investment, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Intangible Assets:</td>
                    <td>{{format_number($s_investment, 2)}}</td>
                    <td></td>
                </tr>
                
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Non-current assets</h4> </td>
                    <td></td>
                    <td>{{format_number($t_asset_b, 2)}}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Assets </h4> </td>
                    <td></td>
                    <td>{{format_number($t_assets, 2)}}</td>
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
                   
                    <td>{{format_number($stockborrow, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Short term Loans </td>
                    <td>{{format_number($s_debts, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Accrued Expenses </td>
                    <td>{{format_number($expenses, 2)}}</td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Current Liability</h4> </td>
                    <td></td>
                    <td>{{format_number($t_liab_a, 2)}}</td>
                </tr>
                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Non Current Liabilities</h4> </th>
                   
                </tr>
                <tr>
                    <td>Long term debt</td>

                    <td>{{format_number($l_debts, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Deferred Tax Liabilities</td>
                    <td>{{format_number($tax, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Other non-current liabilities</td>
                    <td>{{format_number($others, 2)}}</td>
                    <td></td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Non-current Liabilities</h4> </td>
                    <td></td>
                    <td>{{format_number($t_liab_b,2)}}</td>
                </tr>

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Liability</h4> </td>
                    <td></td>
                    <td>{{format_number($t_liab, 2)}}</td>
                </tr>
                <tr>
                    <td colspan="3"></td>
                   
                </tr>

                <tr>
                    <th colspan="3" style="text-align:center; font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Shareholders Equity</h4> </th>
                   
                </tr>

                <tr>
                    <td>Common stock</td>
                    <td>{{format_number($commonS,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Retained Earnings</td>
                    <td>{{format_number($retainedE,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total Shareholders Equity</h4> </td>
                    <td></td>
                    <td>{{format_number($tsEquity,2)}}</td>
                    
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
                    <td>{{format_number($sales, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Purchases</td>
                    <td>{{format_number($purchases, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Begining Inventory</td>
                    <td>{{format_number($commonS, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Ending Inventory</td>
                  
                    <td>{{format_number($EndingInventory, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Cost of Goods Sold (COGS)</td>
                   
                    <td>{{format_number($cogs,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Gross Profit</td>
                   
                    <td>{{format_number($grossp,2)}}</td>
                   
                    <td>{{format_number($grossp,2)}}</td>
                    <td></td>
                </tr>

                

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>NET INCOME OR NET LOSS</h4> </td>
                    <td></td>
                    <td>{{format_number($grossp,2)}}</td>
                </tr>

            
            </tbody>
        </table>

    </div>
@endsection