@extends('layout.vendor')
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title ?? ''" />

    <div class="row">

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                <div class="col-6">
                    <div class="avatar-lg rounded-circle bg-soft-danger border-danger border">
                        <i class="{{ \App\Helpers\CurrencyConverter::getCurrencyIcon($businessa->business_currency) }} font-22 avatar-title text-danger"></i>
                    </div>
                </div>

                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup">
                                    {{ App\Helpers\CurrencyConverter::convert(net_purchases(get_b())) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Purchases')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                <div class="col-6">
                    <div class="avatar-lg rounded-circle bg-soft-danger border-danger border">
                        <i class="{{ \App\Helpers\CurrencyConverter::getCurrencyIcon($businessa->business_currency) }} font-22 avatar-title text-danger"></i>
                    </div>
                </div>

                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span
                                    data-plugin="counterup">
                                    {{ App\Helpers\CurrencyConverter::convert(net_expense(get_b())) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">Other Expenses</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                <div class="col-6">
                    <div class="avatar-lg rounded-circle bg-soft-danger border-danger border">
                        <i class="{{ \App\Helpers\CurrencyConverter::getCurrencyIcon($businessa->business_currency) }} font-22 avatar-title text-danger"></i>
                    </div>
                </div>

                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} <span data-plugin="counterup">
                                    {{ App\Helpers\CurrencyConverter::convert(net_purchases(get_b()) + net_expense(get_b())) }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">Total Expenses</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

    </div>

    
@endsection

@section('script')
 
@endsection
