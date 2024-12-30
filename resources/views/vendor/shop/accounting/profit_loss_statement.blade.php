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
                   
                  
                    <td>{{format_number($revenue, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Cost of Service</td>
                    <td>{{format_number($expenseRecords)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Gross Profit</h4> </td>
                    <td></td>
                    <td>{{format_number($grossP,2)}}</td>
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
                    <td>{{format_number($rentOrLease,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Equipment Rent </td>
                    <td>{{format_number($equipmentRental,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Salaries </td>
                   
                    <td>{{format_number($salariesWages, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Supplies/Toiletries </td>
                    <td>{{format_number($supplies, 2)}}</td>
                    <td></td>
                </tr>


                <tr>
                    <td>Transportation </td>
                    <td>{{format_number($travel,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Marketing </td>
                   
                    <td>{{format_number($marketingExp,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Bills (Water And light)</td>
                    <td>{{format_number($utilities,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Employee Benefits </td>
                    <td>{{format_number($employeeB,2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Renovations </td>  
                    <td>{{format_number($maintenance, 2)}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Bank Charges </td>
                    <td>{{format_number($bankFees,2)}}</td>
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
                    <td>{{format_number($total, 2)}}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Operating Profit before Tax</h4> </td>
                    <td></td>
                    <td>{{format_number($profit_b_tax, 2)}}</td>
                </tr>
                <tr>
                    <td style=" padding-top: 0px; padding-bottom: 0px; "><h4>Tax Expense</h4> </td>
                    <td></td>
                    <td>{{format_number($taxExp, 2)}}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-top: 0px; padding-bottom: 0px; "><h4>Profit after tax</h4> </td>
                    <td></td>
                    <td>{{format_number( $profit_a_tax, 2)}}</td>
                </tr>
               
                
            
            </tbody>
        </table>

    </div>
@endsection