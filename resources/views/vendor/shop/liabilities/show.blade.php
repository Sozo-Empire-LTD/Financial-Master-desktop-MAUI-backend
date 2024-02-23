@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection
@section('section')
    <x-bread stitle="Purchases" route="user.shop.sales.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">Invoice</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mt-3">
                            <p><b>Shop Name: {{ $liabilities->business->name }}</b></p>
                            <p><b>Shop Address: {{ $liabilities->business->address }}</b></p>
                            <p><b>Shop Phone: {{ $liabilities->business->phone }}</b></p>
                       
                        </div>

                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3">
                            <img class="d-flex align-self-center mr-3 rounded-circle"
                                src="{{ route('image.render', $liabilities->business->logo) }}"
                                onerror="this.onerror=null; this.src='{{ url('/assets') }}/images/avatar.png'"
                                height="150">
                        </div>
                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3 float-right">
                            <p class="m-b-10"><strong>Actual Date : </strong> {{ $liabilities->created_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>Recorded Date : </strong> {{ $liabilities->updated_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>Liabilities Id : </strong> <span>{{ $liabilities->id }}</span></p>
                            <p class="m-b-10"><strong>User Name : </strong> <span>{{ $liabilities->user->first_name }}
                                    {{ $liabilities->user->last_name }}</span></p>
                        </div>
                    </div><!-- end col -->
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table mt-4 table-centered">
                                <thead>
                                    <tr>
                                        <th style="width: 10%">#</th>
                                        <th>@lang('general.Liabilities Category')</th>
                                        <th>@lang('general.Liabilities Title')</th>
                                        <th>@lang('general.Liabilities Description')</th>
                                        <th style="width: 20%">@lang('general.Amount')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>{{ $liabilities->category}}</td>
                                        <td>{{ $liabilities->title }}</td>
                                        <td> {{ $liabilities->description}} </td>
                                        <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ round(App\Helpers\CurrencyConverter::convert($liabilities->amount), 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-sm-12">
                        <div class="float-right">
                            <h3>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ App\Helpers\CurrencyConverter::convert($liabilities->amount) }}</h3>
                        </div>
                        <div class="clearfix"></div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="mt-4 mb-1">
                    <div class="text-right d-print-none">
                        @if (\Auth::user()->hasPermissions(get_b(), 'update_report') || $liabilities->created_at->isToday())
                            <a href="#custom-modal" data-animation="fadein" data-plugin="custommodal"
                                data-overlaycolor="#38414a" class="btn btn-success waves-effect waves-light"><i
                                    class="fa fa-edit mr-1"></i> Edit</a>
                        @endif
                        <button onclick="print()" class="btn btn-primary waves-effect waves-light"><i
                                class="mdi mdi-printer mr-1"></i> Print</button>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <!-- end row -->

    <div id="custom-modal" class="modal-demo">
        <button type="button" class="close" onclick="Custombox.modal.close();">
            <span>&times;</span><span class="sr-only">@lang('general.Close')</span>
        </button>
        <div class="order-xl-1 order-2x">
            <div class="card-box mb-2">

            <form method="post" action="{{ route('user.shop.liabilities.update', $liabilities->slug) }}">
                    @csrf
                    <input type="hidden" name="_method" value="put" />
                    <div class="row">
                        <div class="col-lg-12">

                            <div class="form-group">
                                <label for="example-select">@lang('general.Liabilities Category')</label>
                                <select class="form-control" name="category" id="example-select">
                                        <option selected disabled>--Select category--</option>
                                        <option value="tax">Taxes</option>
                                        <option value="wages">Wages</option>
                                        <option value="l_debts">Long term Debts</option>
                                        <option value="s_debts">Short term Debts</option>
                                        <!-- <option value="v_liabilities">Operating Expenses</option> -->
                                        <option value="others">Others</option>
                                </select>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label class="col-form-label">Title</label>
                                    <input type="text" name="title" value="{{ old('title', $liabilities->title) }}"
                                        class="form-control" placeholder="">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="phone-number-1" class="col-form-label">Amount</label>
                                    <input type="number" name="amount" step='0.01'  value="{{ old('amount') ? App\Helpers\CurrencyConverter::convert(old('amount')) : App\Helpers\CurrencyConverter::convert($liabilities->amount) }}"
                                        class="form-control" id="phone-number-1" placeholder="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="phoneNumber2" class="col-form-label">@lang('general.Date')</label>
                                    <input type="date" name="date" id="basic-datepicker" class="form-control"
                                        placeholder="yyyy-mm-dd">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="example-textarea">Note/Comment</label>
                                <textarea name="comment" class="form-control" id="example-textarea" rows="5">{{ old('comment', $liabilities->description) }}</textarea>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 text-center">
                            <button type="submit"
                                class="btn btn-primary waves-effect waves-light">@lang('general.Save')</button>
                        </div>
                    </div> <!-- end row-->
                </form>
              
            </div> <!-- end card-box-->
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
    <script>
        @if (count($errors) > 0)
            $('#custom-modal').modal('show');
        @endif
    </script>
    <script>
        function print() {
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            var printContents = $('#layout').html();
            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('</head><body>');
            w.document.write(printContents);
            w.document.write(copyrightText);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }
    </script>
@endsection
