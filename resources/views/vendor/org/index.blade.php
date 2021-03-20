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
                            <h3 class="text-dark mt-1">XAF <span data-plugin="counterup">{{net_income(get_b())}}</span></h3>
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
                            <h3 class="text-dark mt-1">XAF <span data-plugin="counterup">{{net_expense(get_b())}}</span></h3>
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
                                <p class="text-muted mb-1 text-truncate">Income Category</p>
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
                <h4 class="header-title mb-3">Revenue Analytics</h4>
                <div class="row">
                    <div class="col-lg-8" dir="ltr">
                        <div class="text-center">
                            <p class="text-muted font-15 font-family-secondary mb-0">
                                <span class="mx-2"><i class="mdi mdi-checkbox-blank-circle text-light"></i> Desktops</span>
                                <span class="mx-2"><i class="mdi mdi-checkbox-blank-circle text-danger"></i> Tablets</span>
                                <span class="mx-2"><i class="mdi mdi-checkbox-blank-circle text-blue"></i> Mobiles</span>
                            </p>
                        </div>
                        <div id="morris-area-with-dotted" style="height: 320px;" class="morris-chart my-3 mb-lg-0"></div>
                    </div> <!-- end col -->

                    <div class="col-lg-4">
                        <h5 class="mt-0">iMacs <span class="text-muted float-right">70%</span></h5>
                        <div class="progress progress-md">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 72%;" aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <h5 class="mt-3">iBooks <span class="text-muted float-right">39%</span></h5>
                        <div class="progress progress-md">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 39%;" aria-valuenow="39" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <h5 class="mt-3">iPhone 5s <span class="text-muted float-right">65%</span></h5>
                        <div class="progress progress-md">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <h5 class="mt-3">iPhone 6 <span class="text-muted float-right">92%</span></h5>
                        <div class="progress progress-md">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 92%;" aria-valuenow="92" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <h5 class="mt-3">iPhone X <span class="text-muted float-right">38%</span></h5>
                        <div class="progress progress-md">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 38%;" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <div class="row text-center">
                            <div class="col-6 mt-3">
                                <h3 class="font-weight-light"> <i class="mdi mdi-cloud-download text-info"></i> 79%</h3>
                                <p class="text-muted text-overflow">Per min user</p>
                            </div> <!-- end col -->
                            <div class="col-6 mt-3">
                                <h3 class="font-weight-light"> <i class="mdi mdi-cloud-upload text-danger"></i> 23%</h3>
                                <p class="text-muted text-overflow">Bounce Rate</p>
                            </div> <!-- end col -->
                        </div>
                    </div> <!-- end col -->
                </div> <!-- end row-->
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
                            <th class="border-top-0">Type</th>
                            <th class="border-top-0">Date</th>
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
    <script src="{{ url('public/assets') }}/libs/morris-js/morris.min.js"></script>
    <script src="{{ url('public/assets') }}/libs/raphael/raphael.min.js"></script>
    <script src="{{ url('public/assets') }}/js/pages/ecommerce-dashboard.init.js"></script>
@endsection
