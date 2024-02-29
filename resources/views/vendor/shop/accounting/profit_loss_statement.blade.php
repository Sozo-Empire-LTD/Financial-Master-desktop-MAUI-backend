@extends('layout.vendor')
@section('section')
    <x-bread stitle="New Sales" route="user.shop.p_l_statement" :title="$title"/>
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
                        <h4 style="text-align: center;">STATEMENT OF THE FINANCIAL PERFORMANCE PROFORMER</h4>
                    </th>
                </tr>
                <tr>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>Description<h5> </th>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>XAF</h5></th>
                    <th style="padding-top: 0px; padding-bottom: 0px; "><h5>Appendix</h5></th>
                </tr>
            </thead>
            <tbody>
               
              
                <tr>
                    <td>Revenue </td>
                   
                  
                    <td>{{round($revenue, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Cost of Service</td>
                    <td>{{round($expenseRecords)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Gross Profit</h4> </td>
                    <td></td>
                    <td>{{round($grossP,2)}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
             

                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Operating Expenses</h4> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr>
                    <td>Rent </td>
                    <td>{{round($rentOrLease,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Equipment Rent </td>
                    <td>{{round($equipmentRental,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Salaries </td>
                   
                    <td>{{round($salariesWages, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Supplies/Toiletries </td>
                    <td>{{round($supplies, 2)}}</td>
                    <td></td>
                </tr>


                <tr>
                    <td>Transportation </td>
                    <td>{{round($travel,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Marketing </td>
                   
                    <td>{{round($marketingExp,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Bills (Water And light)</td>
                    <td>{{round($utilities,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Employee Benefits </td>
                    <td>{{round($employeeB,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Renovations </td>  
                    <td>{{round($maintenance, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Bank Charges </td>
                    <td>{{round($bankFees,2)}}</td>
                    <td></td>
                </tr>

                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>


                
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Total</h4> </td>
                    <td></td>
                    <td>{{round($total, 2)}}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Operating Profit before Tax</h4> </td>
                    <td></td>
                    <td>{{round($profit_b_tax, 2)}}</td>
                </tr>
                <tr>
                    <td style=" padding-top: 0px; padding-bottom: 0px; "><h4>Tax Expense</h4> </td>
                    <td></td>
                    <td>{{round($taxExp, 2)}}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Profit after tax</h4> </td>
                    <td></td>
                    <td>{{round( $profit_a_tax, 2)}}</td>
                </tr>
               
                
            
            </tbody>
        </table>

    </div>
@endsection