@extends('layout.vendor')
@section('section')
  
    <x-bread stitle="Report" route="user.dashboard" :title="$title ?? ''" />
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-9">
                            <form action="{{ route('user.daily_sales_report') }}"
                                class="d-flex justify-content-start flex-sm-nowrap">
                                <div class="form-group m-2">
                                    <input type="date" name="date" value="{{ $date }}" id="basic-datepicker"
                                        class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                              
                                <button
                                    class="btn btn-success waves-effect m-2 text-nowrap waves-light">@lang('general.Get')</button>

                            </form>
                        </div>
                        <div class="col-lg-3">
                            <div class="text-lg-right m-2">
                                <a href="{{ route('user.shop.export_product') }}" title="Export Daily profit reports"
                                    class="btn btn-danger waves-effect waves-light mb-2 mr-2"><i
                                        class="mdi mdi-printer mr-1"></i> @lang('general.Export')</a>
                                <button type="button" onclick="print()" title="Print Daily profit reports"
                                    class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
                            </div>
                        </div>
                    </div>

                    @if(\App\Business::find(get_b())->isServiceShop())
                        <div id="layout" class="table-responsive">

                            <!-- Table for sales between 7:00 AM and 2:00 PM -->
                            <h4>Sales from 07:00 AM to 02:00 PM</h4>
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
                                            <td>{{ number_format($service->average_price, 2) }}</td>
                                          
                                            <td>{{ $service->number_of_sales }}</td>
                                           
                                            <td>{{ $service->num_sum_price}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">@lang('general.Total')</th>
                                        <th>{{ $totalSoldMorning }}</th>
                                        
                                        <th>{{ $totalAmountMorning }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4>Sales from 02:00 PM to 09:00 PM</h4>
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
                                            <td>{{ number_format($service->average_price, 2) }}</td>
                                            
                                            <td>{{ $service->number_of_sales }}</td>
                                            
                                            <td>{{ $service->num_sum_price}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">@lang('general.Total')</th>
                                        <th>{{ $totalSoldAfternoon }}</th>
                                      
                                        <th>{{ $totalAmountAfternoon }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4>Sales from 09:00 PM to 07:00 AM</h4>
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
                                            <td>{{ number_format($service->average_price, 2) }}</td>
                                           
                                            <td>{{ $service->number_of_sales }}</td>
                                           
                                            <td>{{ $service->num_sum_price}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            
                                <tfoot>
                                    
                                    <tr>
                                        <th colspan="3">@lang('general.Final Total Of The Day')</th>
                                        <th>{{ $totalSoldNight + $totalSoldAfternoon + $totalSoldMorning }}</th>
                                        <th>{{ $totalAmountNight + $totalAmountAfternoon + $totalAmountMorning }}</th>
                                      
                                    </tr>
                                </tfoot>
            
                                <tfoot>
                                    <tr>
                                        <th colspan="3">@lang('general.Total')</th>
                                        <th>{{ $totalSoldNight }}</th>
                                      
                                        <th>{{ $totalAmountNight }}</th>
                                    </tr>
                                </tfoot> 
                                
                            
                            </table>

                        </div>
                    @else
                        <div id="layout" class="table-responsive">

                            <!-- Table for sales between 7:00 AM and 2:00 PM -->
                            <h4>Sales from 07:00 AM to 02:00 PM</h4>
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
                                            <td>{{ number_format($product->average_price, 2) }}</td>
                                            <td>{{ $product->C_quantity() ?? 'N/A' }}</td>
                                            <td>{{ $product->number_of_sales }}</td>
                                            <td>{{ $product->number_of_purchases }}</td>
                                            <td>{{ $product->number_of_defects }}</td>
                                            <td>{{ $product->num_sum_price}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">@lang('general.Total')</th>
                                        <th>{{ $totalSoldMorning }}</th>
                                        <th>{{ $totalPurchasedMorning }}</th>
                                        <th>{{ $totalDefectsMorning }}</th>
                                        <th>{{ $totalAmountMorning }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4>Sales from 02:00 PM to 09:00 PM</h4>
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
                                            <td>{{ number_format($product->average_price, 2) }}</td>
                                            <td>{{ $product->C_quantity() ?? 'N/A' }}</td>
                                            <td>{{ $product->number_of_sales }}</td>
                                            <td>{{ $product->number_of_purchases }}</td>
                                            <td>{{ $product->number_of_defects }}</td>
                                            <td>{{ $product->num_sum_price}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">@lang('general.Total')</th>
                                        <th>{{ $totalSoldAfternoon }}</th>
                                        <th>{{ $totalPurchasedAfternoon }}</th>
                                        <th>{{ $totalDefectsAfternoon }}</th>
                                        <th>{{ $totalAmountAfternoon }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <br/><br/><br/>

                            <h4>Sales from 09:00 PM to 07:00 AM</h4>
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
                                            <td>{{ number_format($product->average_price, 2) }}</td>
                                            <td>{{ $product->C_quantity() ?? 'N/A' }}</td>
                                            <td>{{ $product->number_of_sales }}</td>
                                            <td>{{ $product->number_of_purchases }}</td>
                                            <td>{{ $product->number_of_defects }}</td>
                                            <td>{{ $product->num_sum_price}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            
                                <tfoot>
                                    
                                    <tr>
                                        <th colspan="4">@lang('general.Final Total Of The Day')</th>
                                        <th>{{ $totalSoldNight + $totalSoldAfternoon + $totalSoldMorning }}</th>
                                        <th>{{ $totalPurchasedNight + $totalPurchasedAfternoon + $totalPurchasedMorning }}</th> 
                                        <th>{{ $totalDefectsNight + $totalDefectsAfternoon + $totalDefectsMorning }}</th>
                                        <th>{{ $totalAmountNight + $totalAmountAfternoon + $totalAmountMorning }}</th>
                                    </tr>
                                </tfoot>
            
                                <tfoot>
                                    <tr>
                                        <th colspan="4">@lang('general.Total')</th>
                                        <th>{{ $totalSoldNight }}</th>
                                        <th>{{ $totalPurchasedNight }}</th>
                                        <th>{{ $totalDefectsNight }}</th>
                                        <th>{{ $totalAmountNight }}</th>
                                    </tr>
                                </tfoot> 
                                
                            
                            </table>

                        </div>
                    @endif
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection

