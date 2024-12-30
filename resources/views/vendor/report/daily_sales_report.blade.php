@extends('layout.vendor')
@section('style')
<link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">

    
@endsection
@section('section')
  
    <x-bread stitle="Report" route="user.dashboard" :title="$title ?? ''" />
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-6">
                            <form action="{{ route('user.daily_sales_report') }}"
                                class="d-flex flexmaxwidth justify-content-start flex-sm-nowrap">
                                
                                <div class="form-group m-2">
                                    <input type="date" name="date" value="{{ $date }}" id="basic-datepicker"
                                        class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                              
                                <button
                                    class="btn btn-success waves-effect m-2 text-nowrap waves-light">@lang('general.Get')</button>

                            </form>
                            
                        </div>
                        <div class="col-lg-4">
                            <div class=" mt-2 text-lg-right flexmaxwidth ">
                                
                                <a href="{{ route('user.shop.export_product') }}" title="Export Daily profit reports"
                                    class="btn btn-danger waves-effect waves-light "><i
                                        class="mdi mdi-printer mr-1"></i> @lang('general.Export')</a>
                                        <a href="{{ route('print.daily_sales.report', [
                                                    'date' => $date,
                                                   
                                                       
                                                ]) }}" 
                                                class="btn  btn-primary">
                                                    Print Report
                                                </a>
                                 
                                <button type="button" class="btn btn-light waves-effect " data-toggle="modal" data-target="#exampleModal">
                                    @lang('general.Set Time Ranges')
                                </button>

                                


                                
                            </div>
                        </div>
                    </div>
                    

                    @if(\App\Business::find(get_b())->isServiceShop())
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
                                           
                                            <td>{{ format_number($service->num_sum_price)}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">@lang('general.Total')</th>
                                        <th>{{ $totalSoldMorning }}</th>
                                        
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
                                      
                                        <th>{{ format_number($totalAmountAfternoon)}}</th>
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
                                      
                                        <th>{{ format_number($totalAmountNight )}}</th>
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
                                            <td>{{ number_format($product->average_price, 2) }}</td>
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
                                        <th>{{ format_number($totalAmountNight) }}</th>
                                    </tr>
                                </tfoot> 
                                
                            
                            </table>

                        </div>
                    @endif
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->

        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Change Shifts</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <form method="POST" action="{{ route('shifts.update') }}" class="p-4">
                            @csrf
                            @method('POST')

                            <!-- Morning -->
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <label for="morning_start" class="text-sm font-medium text-gray-700">Morning Start</label>
                                <input type="time" id="morning_start" name="timeRanges[morning][start]" 
                                    value="{{ old('timeRanges.morning.start', substr($timeRanges['morning']['0'] ?? '07:00:00', 0, 5)) }}"
                                    class="form-control ms-auto w-auto">
                            </div>
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <label for="morning_end" class="text-sm font-medium text-gray-700">Morning End</label>
                                <input type="time" id="morning_end" name="timeRanges[morning][end]" 
                                    value="{{ old('timeRanges.morning.end', substr($timeRanges['morning']['1'] ?? '14:00:00', 0, 5)) }}"
                                    class="form-control ms-auto w-auto">
                            </div>

                            <!-- Afternoon -->
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <label for="afternoon_start" class="text-sm font-medium text-gray-700">Afternoon Start</label>
                                <input type="time" id="afternoon_start" name="timeRanges[afternoon][start]" 
                                    value="{{ old('timeRanges.afternoon.start', substr($timeRanges['afternoon']['0'] ?? '14:00:00', 0, 5)) }}"
                                    class="form-control ms-auto w-auto">
                            </div>
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <label for="afternoon_end" class="text-sm font-medium text-gray-700">Afternoon End</label>
                                <input type="time" id="afternoon_end" name="timeRanges[afternoon][end]" 
                                    value="{{ old('timeRanges.afternoon.end', substr($timeRanges['afternoon']['1'] ?? '21:00:00', 0, 5)) }}"
                                    class="form-control ms-auto w-auto">
                            </div>

                            <!-- Night -->
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <label for="night_start" class="text-sm font-medium text-gray-700">Night Start</label>
                                <input type="time" id="night_start" name="timeRanges[night][start]" 
                                    value="{{ old('timeRanges.night.start', substr($timeRanges['night']['0'] ?? '21:00:00', 0, 5)) }}"
                                    class="form-control ms-auto w-auto">
                            </div>
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <label for="night_end" class="text-sm font-medium text-gray-700">Night End</label>
                                <input type="time" id="night_end" name="timeRanges[night][end]" 
                                    value="{{ old('timeRanges.night.end', substr($timeRanges['night']['1'] ?? '07:00:00', 0, 5)) }}"
                                    class="form-control ms-auto w-auto">
                            </div>

                            <!-- Modal Footer -->
                            <div class="d-flex justify-content-end">
                                <button type="button" id="cancelTimeRangeModal" data-dismiss="modal" aria-label="Close" 
                                        class="btn btn-danger waves-effect mr-2">
                                    Cancel
                                </button>
                                <button type="submit"  
                                        class="btn btn-light waves-effect ms-2">
                                    Save Changes
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

      
    </div>
    
          
@endsection

@section('script')
<script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.toggle('hidden');
    }
</script>

@endsection

