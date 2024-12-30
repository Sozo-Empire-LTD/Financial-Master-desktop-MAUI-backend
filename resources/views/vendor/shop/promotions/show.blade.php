@extends('layout.vendor')
@section('section')
    <x-bread stitle="Promotions" route="user.shop.promotions.index" :title="$title" />

    <div id="layout" class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="clearfix">
                    <div class="float-left">
                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">
                    </div>
                    <div class="float-right">
                        <h4 class="m-0 d-print-none">Promotion Invoice</h4>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <p><b>Shop Name: {{ $promotion->business->name }}</b></p>
                        <p><b>Shop Address: {{ $promotion->business->address }}</b></p>
                        <p><b>Shop Phone: {{ $promotion->business->phone }}</b></p>
                        <p><b>@lang('general.Client Name'): {{ $promotion->supplier }}</b></p>
                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3">
                            <img class="d-flex align-self-center mr-3 rounded-circle"
                                src="{{ route('image.render', $promotion->business->logo) }}"
                                onerror="this.onerror=null; this.src='{{ url('/assets') }}/images/avatar.png'"
                                height="150">
                        </div>
                    </div><!-- end col -->
                    <div class="col-md-4">
                        <div class="mt-3 float-right">
                            <p class="m-b-10"><strong>Created Date : </strong> {{ $promotion->created_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>Updated Date : </strong> {{ $promotion->updated_at->format('d/m/Y') }}
                            <p class="m-b-10"><strong>Promotion Time : </strong> {{ $promotion->created_at->format('H:i') }}
                            <p class="m-b-10"><strong>Promotion Id : </strong> <span
                                    class="float-center">{{ $promotion->id }}</span></p>
                            <p class="m-b-10"><strong>@lang('general.Promotion Name'). : </strong> <span
                                    class="float-center">{{ $promotion->name }}</span></p>
                            <p class="m-b-10">
                                <a href="{{ route('user.shop.promotions.edit', $promotion->id) }}"
                                    class="btn btn-danger">Edit</a>
                            </p>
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
                                        <th style="width: 10%">Promotion</th>
                                        <th style="width: 10%">Actual Price</th>
                                        <th style="width: 10%">Final Price</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th style="width: 10%" class="text-right">@lang('general.Action')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($promotion->products as $index => $product)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $product->name }}</td>
                                            @if (!empty($promotion->percentage))
                                                <td>{{ $promotion->percentage }}%</td>
                                            @else
                                                <td>{{ format_number($promotion->amount) }}</td>
                                            @endif
                                            <td>{{ format_number($product->price)}}</td>
                                            @if (!empty($promotion->percentage))
                                                <td>{{ format_number($product->price - ceil(($product->price * $promotion->percentage) / 100)) }}
                                                </td>
                                            @else
                                                @if ($product->price - $promotion->amount <= 0)
                                                    <td>0</td>
                                                @else
                                                    <td>{{ format_number($product->price - $promotion->amount) }}</td>
                                                @endif
                                            @endif
                                            <td>{{\Carbon\Carbon::parse($promotion->start_date)->format('d/m/Y')}}</td>
                                            <td>{{\Carbon\Carbon::parse($promotion->end_date)->format('d/m/Y')}}</td>
                                            <td>
                                                <button data-toggle="modal" data-target="#modals{{ $promotion->id }}"
                                                    class="btn btn-outline-light action-icon text-red">
                                                    <span>@lang('general.Delete')</span> <i
                                                        class="mdi mdi-trash-can"></i></button>
                                                <div class="modal fade" id="modals{{ $promotion->id }}" role="dialog">
                                                    <div class="modal-dialog">

                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header d-flex justify-content-between">
                                                                <h4 class="modal-title">@lang('general.Confirm action')</h4>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Are you sure about this {{ $product->pivot->id }} ?</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                {!! Form::open([
                                                                    'method' => 'DELETE',
                                                                    'url' => '/pos/stock/vendor/promotion_product/' . $product->id . '/' . $promotion->id,
                                                                ]) !!}
                                                                <div class="form-group">
                                                                    {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                                </div>
                                                                {!! Form::close() !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive -->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->


                <!-- end row -->

                <div class="mt-4 mb-1">
                    <div class="text-right d-print-none">
                        @if (\Auth::user()->hasPermissions(get_b(), 'update_purchases') && $promotion->created_at->isToday())
                            <a href="{{route('user.shop.promotionProductsShow', $promotion->id) }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i> Add
                                Products</a>
                        @elseif(\App\Business::find(get_b())->isMine())
                            <a href="{{route('user.shop.promotionProductsShow', $promotion->id)  }}"
                                class="btn btn-success waves-effect waves-light"><i class="fa fa-edit mr-1"></i> Add
                                Products</a>
                        @endif
                        {{--                        <button onclick="print()" class="btn btn-primary waves-effect waves-light"><i class="mdi mdi-printer mr-1"></i> Print</button> --}}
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
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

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
