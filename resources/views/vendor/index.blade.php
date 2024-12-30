@extends('layout.vendor')
@section('section')
    <x-bread stitle="Home" route="user.users.index" :title="$title" />

    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded-circle bg-soft-primary border">
                            @php
                                $businessId = get_b();
                                $currencyCode = $businessId ? App\Business::find(get_b())->business_currency : 'XAF';
                            @endphp

                            @switch($currencyCode)
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-primary"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-primary"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-primary"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                            @endswitch
                        </div>

                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ format_number(round($value1, 2)) }}</span></h3>
                            <p class="text-muted mb-0">@lang("vendor/index.Today's Income")</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div onclick="dated(7)" class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div data-toggle="tooltip" data-placement="bottom" title="Click to View Weekly Chart" class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded-circle bg-soft-success border">

                            @php
                                $businessId = get_b();
                                $currencyCode = $businessId ? App\Business::find(get_b())->business_currency : 'XAF';
                            @endphp

                            @switch($currencyCode)
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-primary"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-primary"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-primary"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                            @endswitch
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ format_number(round($value2, 2)) }}</span></h3>
                            <p class="text-muted  mb-0">@lang('vendor/index.Weekly Income')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div onclick="dated(30)" class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div data-toggle="tooltip" data-placement="bottom" title="Click to View Monthly Chart" class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded-circle bg-soft-info border">

                            @php
                                $businessId = get_b();
                                $currencyCode = $businessId ? App\Business::find(get_b())->business_currency : 'XAF';
                            @endphp

                            @switch($currencyCode)
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-primary"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-primary"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-primary"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                            @endswitch
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ format_number(round($value3, 2)) }}</span></h3>
                            <p class="text-muted  mb-0">@lang('vendor/index.Monthly Income')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded-circle bg-soft-warning border">

                            @php
                                $businessId = get_b();
                                $currencyCode = $businessId ? App\Business::find(get_b())->business_currency : 'XAF';
                            @endphp

                            @switch($currencyCode)
                                @case('XAF')
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                                @break

                                @case('NGN')
                                    <i class="fe-dollar-signa font-22 avatar-title text-primary"></i>
                                @break

                                @case('USD')
                                    <i class="fe-dollar-signb font-22 avatar-title text-primary"></i>
                                @break

                                @case('EUR')
                                    <i class="fe-dollar-signc font-22 avatar-title text-primary"></i>
                                @break

                                @default
                                    <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                            @endswitch

                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ format_number(round($value4, 2)) }}</span></h3>
                            <p class="text-muted  mb-0">@lang('vendor/index.Annual Income')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->
    </div>

    @if (\Auth::user()->hasRole(get_b(), 'admin'))
        <form action="{{ route('selectDay') }}" method="post" id="selectDayForm">
            @csrf
            <label for="selectedDay">Select First Week Day:</label>
            <select name="selectedDay" id="selectedDay">
                @foreach (['MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY', 'SUNDAY'] as $day)
                    <option class="custom-select" value="{{ $day }}"
                        {{ old('selectedDay', App\Business::getSelectedDay()) === $day ? 'selected' : '' }}>
                        {{ $day }}
                    </option>
                @endforeach
            </select>
        </form>
    @endif



    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#selectedDay').on('change', function() {
                $('#selectDayForm').submit();
            });
        });
    </script>
    <!-- end row -->
    @if (\Auth::user()->hasPermissionTo(get_b(), ['create_roles', 'see_roles', 'see_users']))
        @if (\App\Business::find(get_b()) && \App\Business::find(get_b())->isShop())
            <div class="row">
                <div class="col-xl-12">
                    <div class="card-box">
                        <canvas id="myChart" style="width:100%;max-width:100%"></canvas>


                    </div>
                </div>
            </div>
        @endif
    @endif

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
                <h4 class="header-title mb-3">@lang('vendor/index.Recent Transactions')</h4>

                <div class="table-responsive">
                    <table class="table table-centered table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="border-top-0">@lang('vendor/index.User Name')</th>
                                <th class="border-top-0">@lang('vendor/index.Type')</th>
                                <th class="border-top-0">@lang('vendor/index.Date')</th>
                                <th class="border-top-0">@lang('vendor/index.Amount')</th>
                                <th class="border-top-0">@lang('general.Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (App\Business::find(get_b()) != null)
                                @forelse(App\Business::find(get_b())->transactions()->latest()->paginate(20) as $transaction)
                                    <tr>
                                        <td>{{ ucwords($transaction->user->first_name) }}
                                            {{ ucwords($transaction->user->last_name) }}</td>
                                        <td>{{ $transaction->type->name }}</td>
                                        <td>{{ $transaction->created_at->format('d/m/y') }}</td>
                                        <td>{{ format_number(App\Helpers\CurrencyConverter::convert($transaction->amount)) }}
                                            {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}</td>
                                        <td>
                                            <!-- <x-transaction-detail :type="$transaction->type_id" :slug="$transaction->slug" /> -->
                                            @if($transaction->type_id === 1 || $transaction->type_id === 8 || $transaction->type_id === 6)
                                                <a href="{{ route('user.shop.sales.show', $transaction->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span>
                                                    <i class="mdi mdi-arrow-right-bold-circle"></i>
                                                </a>
                                           
                                            @elseif($transaction->type_id === 2 || $transaction->type_id === 7)
                                                <a href="{{ route('user.shop.purchase.show', $transaction->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span>
                                                    <i class="mdi mdi-arrow-right-bold-circle"></i>
                                                </a>

                                            @elseif($transaction->type_id === 3)
                                                <a href="{{ route('user.expenses.show', $transaction->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span>
                                                    <i class="mdi mdi-arrow-right-bold-circle"></i>
                                                </a>
                                            @elseif($transaction->type_id === 4)
                                                <a href="{{ route('user.income.show', $transaction->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span>
                                                    <i class="mdi mdi-arrow-right-bold-circle"></i>
                                                </a>
                                            @elseif($transaction->type_id === 5)
                                                <a href="{{ route('user.shop.defects.show', $transaction->slug) }}"
                                                    class="btn btn-outline-light action-icon">
                                                    <span>@lang('general.View')</span>
                                                    <i class="mdi mdi-arrow-right-bold-circle"></i>
                                                </a>

                                            @endif

                                        </td>
                                        
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" align="center">@lang('vendor/index.No Recent Transactions') </td>
                                    </tr>
                                @endforelse
                            @else
                                <tr>
                                    <td colspan="6" align="center">@lang('vendor/index.No Recent Transactions') </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div> <!-- end table-responsive -->

            </div> <!-- end card-box-->
        </div> <!-- end col-->
    </div>
    <!-- end row-->
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
        clearItems();
        datedWeek();

        function clearItems() {
            sessionStorage.setItem('items', JSON.stringify([]));
            sessionStorage.setItem('purchase', JSON.stringify([]));
            sessionStorage.setItem('cart', JSON.stringify([]));
            sessionStorage.setItem('defect', JSON.stringify([]));
            sessionStorage.setItem('promotion', JSON.stringify([]));

        }
        var label = [];
        var purchase = [];
        var sales = [];
        var profit = [];
        var items = {};
        // dated(value);

        function dated(value) {
            label = [];
            purchase = [];
            sales = [];
            profit = [];
            items = {};
            if (value === 30) {
                return datedMonth(value)
            } else if (value === 7) {
                return datedWeek(value)

            }
        }

        function datedWeek() {
            $.ajax({
                type: "GET",
                url: "/products/profits_week",
                dataType: 'JSON',
                data: {
                    'param': name
                },
                success: function(response) {
                    let html = "";
                    items = response;
                    // purchase = items.purchases;
                    // sales = items.sales;
                    // profit = items.profit
                    // console.dir(items.purchases)
                    calculate(7)
                },
                error: function(e) {
                    console.log(e);
                }
            });


        }

        function datedMonth(value) {
            $.ajax({
                type: "GET",
                url: "/products/profits_month",
                dataType: 'JSON',
                data: {
                    'param': value
                },
                success: function(response) {
                    let html = "";
                    items = response;
                    // purchase = items.purchases;
                    // sales = items.sales;
                    // profit = items.profit
                    // console.dir(items.purchases)
                    calculate(value)
                },
                error: function(e) {
                    console.log(e);
                }
            });


        }


        function calculate(value) {

            if (value === 7) {
                let weekdays = ["Wednesday", "Tuesday", "Monday", "Sunday", "Saturday", "Friday", "Thursday"];
                //Use the getDay() method to get the day.
                let date = new Date();
                let day = date.getDay();
                // console.log(day);
                for (let i = day; i > day - 7; i--) {
                    if (i < 0) {
                        label.push(weekdays[7 + i]);
                    } else
                        label.push(weekdays[i]);
                }
                for (let i = 0; i < 7; i++) {
                    // console.log(i);
                    purchase.push(0);
                    sales.push(0);
                    profit.push(0);
                }
                // console.log(items.purchases);
                /**
                 *
                 * Success
                 */
                items.purchases.forEach((stats) => {
                    let date = new Date(stats.date)
                    let day = date.getDay();
                    let index_of = weekdays[day]
                    let day_index = label.indexOf(index_of);
                    purchase[day_index] = stats.amount
                    // if(stats.amount > this.max_value_height){
                    //     this.max_value_height = stats.amount + 100
                    // }
                });
                /**
                 *
                 * Pending
                 */
                items.sales.forEach((stats) => {
                    let date = new Date(stats.date)
                    let day = date.getDay();
                    let index_of = weekdays[day]
                    let day_index = label.indexOf(index_of);
                    sales[day_index] = stats.amount
                    // if(stats.amount > this.max_value_height){
                    //     this.max_value_height = stats.amount + 100
                    // }
                });
                /**
                 *
                 * Failed
                 */
                items.profits.forEach((stats) => {
                    let date = new Date(stats.date)
                    let day = date.getDay();
                    let index_of = weekdays[day]
                    let day_index = label.indexOf(index_of);
                    profit[day_index] = stats.profit
                    // if(stats.amount > this.max_value_height){
                    //     this.max_value_height = stats.amount + 100
                    // }
                });

                // console.dir(purchase);
                // console.dir(sales);
                // console.dir(profit);
                setGraph()
            } else if (value === 30) {

                let date = new Date();
                let year = date.getFullYear();
                let month = date.getMonth();
                let day = date.getDate();
                // console.log(month);
                if (month === 0) {
                    month = 12
                }
                let month_days = new Date(year, month, 0).getDate();
                // console.log(month)
                for (let i = 1; i <= month_days; ++i) {
                    label.push(i);
                }
                for (let i = 0; i < 30; i++) {
                    // console.log(i);
                    purchase.push(0);
                    sales.push(0);
                    profit.push(0);
                }

                items.purchases.forEach((stats) => {
                    let day_index = label.indexOf(stats.date);
                    purchase[day_index] = stats.amount
                    // if(stats.amount > this.max_value_height){
                    //     this.max_value_height = stats.amount + 100
                    // }
                });
                items.sales.forEach((stats) => {
                    let day_index = label.indexOf(stats.date);
                    sales[day_index] = stats.amount
                    // if(stats.amount > this.max_value_height){
                    //     this.max_value_height = stats.amount + 100
                    // }
                });
                items.profits.forEach((stats) => {
                    let day_index = label.indexOf(stats.date);
                    profit[day_index] = stats.profit
                    // if(stats.amount > this.max_value_height){
                    //     this.max_value_height = stats.amount + 100
                    // }
                });
                // console.dir(purchase);
                // console.dir(sales);
                // console.dir(profit);
                setGraph()

            }

        }

        function setGraph() {

            new Chart("myChart", {
                type: "line",
                data: {
                    labels: label,
                    datasets: [{
                        data: purchase,
                        borderColor: "red",
                        fill: false,
                        label: "Purchase/TransferIn"
                    }, {
                        data: sales,
                        borderColor: "green",
                        fill: false,
                        label: "Sales/TransferOut"
                    }, {
                        data: profit,
                        borderColor: "blue",
                        fill: false,
                        label: "Profit"
                    }]
                },
                options: {
                    legend: {
                        display: true
                    }
                }
            });

        }
    </script>
@endsection
