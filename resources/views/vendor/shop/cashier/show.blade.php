@extends('layout.vendor')
@section('section')
    <x-bread stitle="Cashier" route="user.shop.sales.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">@lang('general.Order Invoice')</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mt-3">
                            <p><b>@lang('general.Shop Name'): {{ $sales->business->name }}</b></p>
                            <p><b>@lang('general.Shop Address'): {{ $sales->business->address }}</b></p>
                            <p><b>@lang('general.Shop Phonezz'): {{ $sales->business->phone }}</b></p>
                            <p><b>@lang('general.Client Name'): {{ $sales->client_name }}</b></p>
                        </div>


                        <div class="form-group col-lg-4">
                            <label for="given" class="col-form-label">@lang('general.Amount Given')</label>
                            <input id="given" type="text" onchange="changeBalance(this.value)" on
                                onkeypress="changeBalance(this.value)" class="form-control w-100"
                                placeholder="@lang('general.Amount Given')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="balance" class="col-form-label">@lang('general.Balance')</label>
                            <input id="balance" readonly type="text" class="form-control w-100"
                                placeholder="@lang('general.Balance')">
                        </div>


                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3">
                            <img class="d-flex align-self-center mr-3 rounded-circle"
                                src="{{ route('image.render', $sales->business->logo) }}"
                                onerror="this.onerror=null; this.src='{{ url('/assets') }}/images/avatar.png'"
                                height="150">
                        </div>
                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3 float-right">
                            <p class="m-b-10"><strong>@lang('general.Actual Date') : </strong>
                                {{ $sales->created_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>@lang('general.Recorded Date') : </strong>
                                {{ $sales->updated_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>@lang('general.Sales Time') : </strong> {{ $sales->created_at->format('H:i') }}
                            <p class="m-b-10"><strong>@lang('general.Sales Status') : </strong> {{ $sales->status }}</p>

                            {{-- <p class="m-b-10"><strong>Sales Status : </strong> <x-status :status="$sales->status"/></p> --}}
                            <p class="m-b-10"><strong>@lang('general.Sales Id'). : </strong> <span
                                    class="float-center">{{ $sales->id }}</span></p>
                            <p class="m-b-10"><strong>@lang('general.Agent Name'). : </strong> <span
                                    class="float-center">{{ ucwords($sales->user->first_name) }}
                                    {{ ucwords($sales->user->last_name) }}</span></p>

                            <br />
                            @if ($sales->status === 'Awaiting Approval')
                                <div class="container">
                                    <a href="{{ url('accept_order', $sales->id) }}" class="btn btn-success"
                                        style="width: 75px;">@lang('general.Approve')</a>
                                    <a href="{{ url('deny_order', $sales->id) }}" class="btn btn-secondary"
                                        style="width: 75px;">@lang('general.Deny')</a>
                                    <a href="{{ url('cancel_order', $sales->id) }}" class="btn btn-danger"
                                        style="width: 75px;">@lang('general.Cancel')</a>
                                </div>
                            @endif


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
                                        <th>@lang('general.Item')</th>
                                        <th style="width: 10%">@lang('general.Quantity')</th>
                                        <th style="width: 10%">@lang('general.Price')</th>
                                        <th style="width: 10%" class="text-right">@lang('general.Total')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    @foreach ($sales->salesProduct as $product)
                                        @if ($product->product)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>
                                                    <a class="pr-2"
                                                        href="{{ route('user.shop.products.show', $product->product->slug) }}">
                                                        <img class="rounded-circle"
                                                            src="{{ route('image.render', $product->product->image ? $product->product->image : '') }}"
                                                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                                                            height="32" />
                                                    </a>

                                                    <b>{{ $product->product->name }}</b>
                                                </td>
                                                <td>{{ $product->quantity }}</td>
                                                <td>XAF {{ $product->price }}</td>
                                                <td class="text-right" id="sales_total">XAF
                                                    {{ $product->price * $product->quantity }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-sm-12">
                        <div class="float-right">
                            <h3>XAF {{ $sales->total() }}</h3>
                        </div>
                        <div class="clearfix"></div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="mt-4 mb-1">
                    <div class="text-right d-print-none">
                        @if (\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sales->created_at->isToday())
                            <a href="{{ route('user.shop.sales.edit', $sales->slug) }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                @lang('general.Edit')</a>
                        @elseif(\App\Business::find(get_b())->isMine())
                            <a href="{{ route('user.shop.sales.edit', $sales->slug) }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i>
                                @lang('general.Edit')</a>
                        @endif
                        <button onclick="print()" class="btn btn-primary waves-effect waves-light"><i
                                class="mdi mdi-printer mr-1"></i> @lang('general.Print')</button>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection

@section('script')
    <script>
        function print() {
            var printContents = $('#layout').html();
            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('</head><body>');
            w.document.write(printContents);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }

        function changeBalance() {
            let given_amount = $('#given').val();
            let sales_total = $('#sales_total').val();
            let balance = given_amount - sales_total;
            $('#balance').val(balance)
        }
    </script>
@endsection
