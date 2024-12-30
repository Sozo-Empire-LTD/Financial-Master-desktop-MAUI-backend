<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>SALES REPORT</title>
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
            $businessList = App\Business::whereIn('id', $mainbusiness)->get();
        @endphp
        <p> <b>Businesses: </b>
        @foreach ($businessList as $businessItem)
            - {{ $businessItem->name }}
        @endforeach</p>

       


        @else
        <h1>{{ $mainbusiness->name }}</h1>
        <p>{{ $mainbusiness->address }}</p>
        <p>{{ $mainbusiness->local }}</p>
        <h2>{{ $title }}</h2>
        @php
            $businessList = App\Business::whereIn('id', $mainbusiness)->get();
        @endphp
        <p> <b>Businesses: </b>
        @foreach ($businessList as $businessItem)
            - {{ $businessItem->name }}
        @endforeach</p>

        @endif
    </div>

    @if(isset($servicesMorning))
                        <div id="layout" class="table-responsive">

                            <!-- Table for sales between 7:00 AM and 2:00 PM -->
                            <h4><p>Morning Shift: From {{ $timeRanges['morning'][0] }} to {{ $timeRanges['morning'][1] }}</p></h4>
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('general.Service Name')</th>
                                        <th>@lang('general.Average Cost')</th>
                                        
                                        <th>@lang('general.Sold')</th>
                                        <th>@lang('general.Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($servicesMorning as $service)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $service->name }}</td>
                                            <td>{{ format_number($service->average_price) }}</td>
                                          
                                            <td>{{ $service->number_of_sales }}</td>
                                           
                                            <td>{{format_number( $service->num_sum_price)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">@lang('general.Total')</th>
                                        <th>{{ $totalSoldMorning }}</th>
                                        
                                        <th>{{format_number( $totalAmountMorning) }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4><p>Afternoon Shift: From {{ $timeRanges['afternoon'][0] }} to {{ $timeRanges['afternoon'][1] }}</p></h4>
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('general.Product Name')</th>
                                        <th>@lang('general.Average Cost')</th>
                                      
                                        <th>@lang('general.Sold')</th>
                                       
                                        <th>@lang('general.Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($servicesAfternoon as $service)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $service->name }}</td>
                                            <td>{{ format_number($service->average_price) }}</td>
                                            
                                            <td>{{ $service->number_of_sales }}</td>
                                            
                                            <td>{{ format_number($service->num_sum_price)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">@lang('general.Total')</th>
                                        <th>{{ $totalSoldAfternoon }}</th>
                                      
                                        <th>{{ format_number($totalAmountAfternoon )}}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4><p>Night Shift: From {{ $timeRanges['night'][0] }} to {{ $timeRanges['night'][1] }}</p></h4>
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('general.Service Name')</th>
                                        <th>@lang('general.Average Cost')</th>
                                       
                                        <th>@lang('general.Sold')</th>
                                       
                                        <th>@lang('general.Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($servicesNight as $service)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $service->name }}</td>
                                            <td>{{format_number($service->average_price) }}</td>
                                           
                                            <td>{{ $service->number_of_sales }}</td>
                                           
                                            <td>{{ format_number($service->num_sum_price)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            
                                <tfoot>
                                    
                                    <tr>
                                        <th colspan="3">@lang('general.Final Total Of The Day')</th>
                                        <th>{{ $totalSoldNight + $totalSoldAfternoon + $totalSoldMorning }}</th>
                                        <th>{{ format_number($totalAmountNight + $totalAmountAfternoon + $totalAmountMorning) }}</th>
                                      
                                    </tr>
                                </tfoot>
            
                                <tfoot>
                                    <tr>
                                        <th colspan="3">@lang('general.Total')</th>
                                        <th>{{ $totalSoldNight }}</th>
                                      
                                        <th>{{ format_number($totalAmountNight) }}</th>
                                    </tr>
                                </tfoot> 
                                
                            
                            </table>

                        </div>
                    @else
                        <div id="layout" class="table-responsive">

                            <!-- Table for sales between 7:00 AM and 2:00 PM -->
                            <h4><p>Morning Shift: From {{ $timeRanges['morning'][0] }} to {{ $timeRanges['morning'][1] }}</p></h4>
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('general.Product Name')</th>
                                        <th>@lang('general.Average Cost')</th>
                                        <th>@lang('general.Quantity Available')</th>
                                        <th>@lang('general.Sold')</th>
                                        <th>@lang('general.Purchased')</th>
                                        <th>@lang('general.Defect')</th>
                                        <th>@lang('general.Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($productsMorning as $product)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ format_number($product->average_price) }}</td>
                                            <td>{{ $product->C_quantity() ?? 'N/A' }}</td>
                                            <td>{{ $product->number_of_sales }}</td>
                                            <td>{{ $product->number_of_purchases }}</td>
                                            <td>{{ $product->number_of_defects }}</td>
                                            <td>{{ format_number($product->num_sum_price)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">@lang('general.Total')</th>
                                        <th>{{ $totalSoldMorning }}</th>
                                        <th>{{ $totalPurchasedMorning }}</th>
                                        <th>{{ $totalDefectsMorning }}</th>
                                        <th>{{ format_number($totalAmountMorning) }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4><p>Afternoon Shift: From {{ $timeRanges['afternoon'][0] }} to {{ $timeRanges['afternoon'][1] }}</p></h4>
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('general.Product Name')</th>
                                        <th>@lang('general.Average Cost')</th>
                                        <th>@lang('general.Quantity Available')</th>
                                        <th>@lang('general.Sold')</th>
                                        <th>@lang('general.Purchased')</th>
                                        <th>@lang('general.Defect')</th>
                                        <th>@lang('general.Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($productsAfternoon as $product)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ format_number($product->average_price) }}</td>
                                            <td>{{ $product->C_quantity() ?? 'N/A' }}</td>
                                            <td>{{ $product->number_of_sales }}</td>
                                            <td>{{ $product->number_of_purchases }}</td>
                                            <td>{{ $product->number_of_defects }}</td>
                                            <td>{{ format_number($product->num_sum_price)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">@lang('general.Total')</th>
                                        <th>{{ $totalSoldAfternoon }}</th>
                                        <th>{{ $totalPurchasedAfternoon }}</th>
                                        <th>{{ $totalDefectsAfternoon }}</th>
                                        <th>{{ format_number($totalAmountAfternoon) }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4><p>Night Shift: From {{ $timeRanges['night'][0] }} to {{ $timeRanges['night'][1] }}</p></h4>
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('general.Product Name')</th>
                                        <th>@lang('general.Average Cost')</th>
                                        <th>@lang('general.Quantity Available')</th>
                                        <th>@lang('general.Sold')</th>
                                        <th>@lang('general.Purchased')</th>
                                        <th>@lang('general.Defect')</th>
                                        <th>@lang('general.Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($productsNight as $product)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ format_number($product->average_price) }}</td>
                                            <td>{{ $product->C_quantity() ?? 'N/A' }}</td>
                                            <td>{{ $product->number_of_sales }}</td>
                                            <td>{{ $product->number_of_purchases }}</td>
                                            <td>{{ $product->number_of_defects }}</td>
                                            <td>{{ format_number($product->num_sum_price)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            
                                <tfoot>
                                    
                                    <tr>
                                        <th colspan="4">@lang('general.Final Total Of The Day')</th>
                                        <th>{{ $totalSoldNight + $totalSoldAfternoon + $totalSoldMorning }}</th>
                                        <th>{{ $totalPurchasedNight + $totalPurchasedAfternoon + $totalPurchasedMorning }}</th> 
                                        <th>{{ $totalDefectsNight + $totalDefectsAfternoon + $totalDefectsMorning }}</th>
                                        <th>{{ format_number($totalAmountNight + $totalAmountAfternoon + $totalAmountMorning) }}</th>
                                    </tr>
                                </tfoot>
            
                                <tfoot>
                                    <tr>
                                        <th colspan="4">@lang('general.Total')</th>
                                        <th>{{ $totalSoldNight }}</th>
                                        <th>{{ $totalPurchasedNight }}</th>
                                        <th>{{ $totalDefectsNight }}</th>
                                        <th>{{ format_number($totalAmountNight )}}</th>
                                    </tr>
                                </tfoot> 
                                
                            
                            </table>

                        </div>
                    @endif
    <p style="text-align: center; font-size: 15px;">
        Printed From FinancialMaster.app
    </p>

</body>

</html>
