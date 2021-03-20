@extends('layout.vendor')
@section('section')
 <x-bread stitle="Home" route="user.users.index" :title="$title"/>

<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="widget-rounded-circle card-box">
            <div class="row">
                <div class="col-6">
                    <div class="avatar-lg rounded-circle bg-soft-primary border">
                        <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-right">
                        <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$value1}}</span></h3>
                        <p class="text-muted mb-0">Today's
                        Income</p>
                    </div>
                </div>
            </div> <!-- end row-->
        </div> <!-- end widget-rounded-circle-->
    </div> <!-- end col-->

    <div class="col-md-6 col-xl-3">
        <div class="widget-rounded-circle card-box">
            <div class="row">
                <div class="col-6">
                    <div class="avatar-lg rounded-circle bg-soft-success border">
                         <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-right">
                        <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$value2}}</span></h3>
                        <p class="text-muted  mb-0">Weekly
                            Income</p>
                    </div>
                </div>
            </div> <!-- end row-->
        </div> <!-- end widget-rounded-circle-->
    </div> <!-- end col-->

    <div class="col-md-6 col-xl-3">
        <div class="widget-rounded-circle card-box">
            <div class="row">
                <div class="col-6">
                    <div class="avatar-lg rounded-circle bg-soft-info border">
                        <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-right">
                        <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$value3}}</span></h3>
                        <p class="text-muted  mb-0">Monthly
                            Income</p>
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
                        <i class="fe-dollar-sign font-22 avatar-title text-primary"></i>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-right">
                        <h3 class="text-dark mt-1"><span data-plugin="counterup">{{$value4}}</span></h3>
                        <p class="text-muted  mb-0">Annual Income</p>
                    </div>
                </div>
            </div> <!-- end row-->
        </div> <!-- end widget-rounded-circle-->
    </div> <!-- end col-->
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
                                   <td>{{$transaction->created_at->format('d/m/y')}}</td>
                                   <td>{{$transaction->amount}} XAF</td>
                                   <td>
                                       <x-transaction_detail :type="$transaction->type_id" :slug="$transaction->slug"/>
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
