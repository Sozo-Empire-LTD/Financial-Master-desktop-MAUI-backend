@extends('layout.vendor')
@section('section')
    <x-bread stitle="Purchases" route="user.shop.purchase.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">Purchase Invoice</h4>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <p><b>Shop Name: {{ $purchase->business->name }}</b></p>
                        <p><b>Shop Address: {{ $purchase->business->address }}</b></p>
                        <p><b>Shop Phone: {{ $purchase->business->phone }}</b></p>
                        <p><b>@lang('general.Client Name'): {{ $purchase->supplier }}</b></p>
                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3">
                            <img class="d-flex align-self-center mr-3 rounded-circle"
                                src="{{ route('image.render', $purchase->business->logo) }}"
                                onerror="this.onerror=null; this.src='{{ url('/assets') }}/images/avatar.png'"
                                height="150">
                        </div>
                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3 float-right">
                            <p class="m-b-10"><strong>Actual Date : </strong> {{ $purchase->created_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>Recorded Date : </strong> {{ $purchase->updated_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>Purchase Time : </strong> {{ $purchase->created_at->format('H:i') }}
                            <p class="m-b-10"><strong>Purchase Status : </strong> <x-status :status="$purchase->status" /></p>
                            <p class="m-b-10"><strong>Purchase Id : </strong> <span
                                    class="float-center">{{ $purchase->id }}</span></p>
                            <p class="m-b-10"><strong>Agent Name : </strong> <span
                                    class="float-center"> {{ ucwords( $purchase->user->first_name) }}
                                    {{ ucwords($purchase->user->last_name) }}</span></p>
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
                                        <th>@lang('general.Receipt')</th>
                                        <th style="width: 10%">Expires On</th>
                                        <th style="width: 10%">@lang('general.Quantity')</th>
                                        <th style="width: 10%">@lang('general.Price')</th>
                                        <th style="width: 10%" class="text-right">@lang('general.Total')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    @foreach ($purchase->purchaseProduct as $product)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>
                                                @if ($product->product)
                                                    <a class="pr-2"
                                                        href="{{ route('user.shop.products.show', $product->product->slug) }}">
                                                        <img class="rounded-circle"
                                                            src="{{ route('image.render', $product->product->image ? $product->product->image : '') }}"
                                                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                                                            height="32" />
                                                    </a>
                                                    <b>{{ $product->product->name }}</b>
                                                @endif
                                            </td>
                                            <td>
                                                @if (!$purchase->image)
                                                    <img class="d-flex" style="height:auto; width:100%; margin:10px;" 
                                                    src="{{ $purchase->image ? route('image.render', $purchase->image) : asset('images/placeholder.png') }}"
                                                    alt="Receipt">
                                                @endif
                                            
                                            </td>
                                            <td>{{ $product->expires_on }}</td>
                                            <!-- <td>{{ $product->quantity }}</td> -->
                                             
                                            <td>
                                                    <span>
                                                        {{ 
                                                            $product->base_unit != null 
                                                                ? ( 
                                                                    $product->base_unit == 'box'
                                                                        ? ($product->quantity * $product->box_unit)
                                                                        : (
                                                                            $product->base_unit == 'pcs'
                                                                                ? ($product->quantity * $product->pcs_unit)
                                                                                : ($product->quantity * $product->kg_unit)
                                                                        )
                                                                )
                                                                : 'Pcs'
                                                        }}{{ $product->base_unit ? $product->base_unit : '' }}
                                                    </span>
                                                    </td>
                                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}}{{ format_number(App\Helpers\CurrencyConverter::convert($product->price)) }}</td>
                                            <td class="text-right">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ format_number(App\Helpers\CurrencyConverter::convert($product->price * $product->quantity ))}}</td>
                                        </tr>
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
                            <h3>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ format_number(App\Helpers\CurrencyConverter::convert($purchase->total()) )}}</h3>
                        </div>
                        <div class="clearfix"></div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="mt-4 mb-1">
                    <div class="text-right d-print-none">
                        @if (\Auth::user()->hasPermissions(get_b(), 'update_purchases') && $purchase->created_at->isToday())
                            <a href="{{ route('user.shop.purchase.edit', $purchase->slug) }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i> Edit</a>
                        @elseif(\App\Business::find(get_b())->isMine())
                            <a href="{{ route('user.shop.purchase.edit', $purchase->slug) }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i> Edit</a>
                        @endif
                        <button onclick="print()" class="btn btn-primary waves-effect waves-light"><i
                                class="mdi mdi-printer mr-1"></i> Print</button>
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
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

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
