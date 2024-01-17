@extends('layout.vendor')
@section('section')
    <x-bread stitle="Home" route="user.users.index" :title="$title"/>

    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-primary">
                            <i class="dripicons-wallet font-24 avatar-title text-primary"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup">{{net_income(get_b())}}</span></h3>
                            <p class="text-muted mb-1 text-truncate">Total Income</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-success">
                            <i class="dripicons-basket font-24 avatar-title text-success"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <span data-plugin="counterup">{{net_expense(get_b())}}</span></h3>
                            <p class="text-muted mb-1 text-truncate">Total Expenses</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-info">
                            <i class="dripicons-store font-24 avatar-title text-info"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{App\Business::find(get_b())->products->count()}}</span></h3>
                            @if(App\Business::find(get_b())->type->name == "Shop")
                                <p class="text-muted mb-1 text-truncate">Stock</p>
                            @else
                                <p class="text-muted mb-1 text-truncate">@lang("general.Income Category")</p>
                            @endif
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-warning">
                            <i class="dripicons-user-group font-24 avatar-title text-warning"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{App\Business::find(get_b())->members->count()}}</span></h3>
                            @if(App\Business::find(get_b())->type->name == "Shop")
                                <p class="text-muted mb-1 text-truncate">Sellers</p>
                            @else
                                <p class="text-muted mb-1 text-truncate">Workers</p>
                            @endif
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->
    </div>
    <!-- end row -->


    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <canvas id="myChart" style="width:100%;max-width:100%"></canvas>

            </div>  <!-- end card-box-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->


    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
                <h4 class="header-title mb-3">Recent Transactions</h4>

                <div class="table-responsive">
                    <table class="table table-centered table-hover mb-0">
                        <thead>
                        <tr>
                            <th class="border-top-0">User Name</th>
                            <th class="border-top-0">@lang("general.Type")</th>
                            <th class="border-top-0">@lang("general.Date")</th>
                            <th class="border-top-0">Amount</th>
                            <th class="border-top-0"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(App\Business::find(get_b()) != null)
                            @forelse(App\Business::find(get_b())->transactions()->paginate(10) as $transaction)
                                <tr>
                                    <td>{{$transaction->user->first_name}} {{$transaction->user->last_name}}</td>
                                    <td>{{$transaction->type->name}}</td>
                                    <td>{{$transaction->created_at->format('d.m.y')}}</td>
                                    <td>{{$transaction->amount}}</td>
                                    <td>
                                        <a href="" class="action-icon"> <i class="fa fa-arrow-alt-circle-right"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" align="center">No Recent Transactions </td>
                                </tr>
                            @endforelse
                        @else
                            <tr>
                                <td colspan="6" align="center">No Recent Transactions </td>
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
    <script src="{{ url('/assets') }}/libs/morris-js/morris.min.js"></script>
    <script src="{{ url('/assets') }}/libs/raphael/raphael.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/ecommerce-dashboard.init.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script>
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
        clearItems();
        datedWeek();
        function clearItems() {
            sessionStorage.setItem('items',JSON.stringify([]));
            sessionStorage.setItem('purchase',JSON.stringify([]));
            sessionStorage.setItem('cart',JSON.stringify([]));
            sessionStorage.setItem('defect',JSON.stringify([]));
            sessionStorage.setItem('promotion',JSON.stringify([]));

        }
        var label = [];
        var purchase = [];
        var sales = [];
        var profit = [];
        var items = {};
        dated(value);

        function dated(value){
            label = [];
            purchase = [];
            sales = [];
            profit = [];
            items = {};
            if(value === 30){
                return datedMonth(value)
            }
            else if(value === 7){
                return datedWeek(value)

            }
        }

        function datedWeek() {
            $.ajax({
                type: "GET",
                url: "/products/profits_week",
                dataType: 'JSON',
                data: {
                    'param':name
                },
                success: function (response) {
                    let html = "";
                    items = response;
                    // purchase = items.purchases;
                    // sales = items.sales;
                    // profit = items.profit
                    console.dir(items.purchases)
                    calculate(7)
                },
                error: function(e){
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
                    'param':value
                },
                success: function (response) {
                    let html = "";
                    items = response;
                    // purchase = items.purchases;
                    // sales = items.sales;
                    // profit = items.profit
                    console.dir(items.purchases)
                    calculate(value)
                },
                error: function(e){
                    console.log(e);
                }
            });


        }

        function calculate(value){

            if(value === 7){
                let weekdays = [ "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
                //Use the getDay() method to get the day.
                let date = new Date();
                let day = date.getDay();
                console.log(day);
                for(let i = day; i > day-7; i--){
                    if(i < 0){
                        label.push(weekdays[7+i]);
                    }
                    else
                        label.push(weekdays[i]);
                }
                for(let i = 0; i < 7; i++){
                    console.log(i);
                    purchase.push(0);
                    sales.push(0);
                    profit.push(0);
                }
                console.log(items.purchases);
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

                console.dir(purchase);
                console.dir(sales);
                console.dir(profit);
                setGraph()
            }
            else if(value === 30){

                let date = new Date();
                let year = date.getFullYear();
                let month = date.getMonth();
                let day = date.getDate();
                console.log(month);
                if(month === 0){
                    month = 12
                }
                let month_days = new Date(year, month, 0).getDate();
                console.log(month_days)
                for(let i = day; i > day-30; i--){
                    if(i < 0){
                        label.push(month_days + i);
                    }
                    else if(i === 0){
                        label.push(month_days);

                    }
                    else
                        label.push(i);
                }
                for(let i = 0; i < 30; i++){
                    console.log(i);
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
                console.dir(purchase);
                console.dir(sales);
                console.dir(profit);
                setGraph()

            }

        }

        function setGraph(){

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
                    legend: {display: true}
                }
            });

        }
    </script>
@endsection
