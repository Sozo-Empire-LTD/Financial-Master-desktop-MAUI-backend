@extends('layout.vendor')
@section('section')
    <x-bread stitle="Promotions" route="user.shop.promotions.index" :title="$title" />

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="filter">
                        <div class="d-flex justify-content-md-between justify-content-end mb-3">
                            <div class="d-none d-md-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2 mb-2"
                                    title="Filter results" type="button" data-toggle="collapse"
                                    data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>

                            <div class="d-flex align-items-center">
                                <small>page {{ $promotions->currentPage() }} of {{ $promotions->lastPage() }} result</small>
                                <a href="{{ route('user.shop.promotions.create') }}"
                                    class="btn btn-danger waves-effect waves-light mb-2 mx-2"><i
                                        class="mdi mdi-basket mr-1"></i> Add</a>
                                <button type="button" onclick="print()" title="Print promotions" 
                                    class="btn btn-light waves-effect mb-2">@lang('general.Print')</button>
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('user.shop.promotions.index') }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}"
                                    class="form-control m-2">
                                <div class="row">
                                    <div class="col-md-5">
                                        <input type="text" name="q" value="{{ $search['q'] }}"
                                            class="form-control m-3" placeholder="@lang('general.Type here to search')...">
                                    </div>

                                    {{--                                <div class="col-md-5"> --}}
                                    {{--                                    <div class="form-group mx-sm-3 mb-2"> --}}
                                    {{--                                        <div class="input-group" data-date="01/01/2014" data-date-format="mm/dd/yyyy"> --}}
                                    {{--                                            <input type="text" placeholder="From..." value="{{ $search['from'] }}" class="form-control dpd1" name="from"> --}}
                                    {{--                                            <span class="input-group-addon">To</span> --}}
                                    {{--                                            <input type="text" placeholder="To..." value="{{ $search['to'] }}"  class="form-control dpd2" name="to"> --}}
                                    {{--                                        </div> --}}
                                    {{--                                    </div> --}}
                                    {{--                                </div> --}}
                                    <div class="col-md-2 text-right d-flex align-items-start justify-content-end">
                                        <button class="btn btn-danger btn-md m-3" type="submit">@lang('general.Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div id="layout" class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>SN</th>
                                    <th>@lang('general.Name')</th>
                                    <th>Percentage</th>
                                    <th>Amount</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th># Products</th>
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($promotions as $index => $promotion)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        @if (empty($promotion->name))
                                            <td>No Name</td>
                                        @else
                                            <td>{{ $promotion->name }}</td>
                                        @endif
                                        @if (empty($promotion->percentage))
                                            <td>Empty</td>
                                        @else
                                            <td>{{ $promotion->percentage }}%</td>
                                        @endif
                                        @if (empty($promotion->amount))
                                            <td>Empty</td>
                                        @else
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($promotion->amount)) }}</td>
                                        @endif
                                        <td>{{\Carbon\Carbon::parse($promotion->start_date)->format('d/m/Y')}}</td>
                                        <td>{{\Carbon\Carbon::parse($promotion->end_date)->format('d/m/Y')}}</td>
                                        <td>{{ count($promotion->products) }}</td>
                                        <td>
                                        @if (\Auth::user()->hasPermissions(get_b(), 'delete_promotion' && \Auth::user()->isAdmin()))
                                            <button data-toggle="modal" data-target="#modals{{ $promotion->id }}"
                                                class="btn btn-outline-light action-icon text-red">
                                                <span>@lang('general.Delete')</span> <i class="mdi mdi-trash-can"></i></button>
                                         @endif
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
                                                            <p>@lang('general.Are you sure about this ?')</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.promotions.destroy', $promotion->id]]) !!}
                                                            <div class="form-group">
                                                                {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                            </div>
                                                            {!! Form::close() !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="{{ route('user.shop.promotions.show', $promotion->id) }}"
                                                class="btn btn-outline-light action-icon">
                                                <span>View</span> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
                                        </td>

                                    </tr>
                                @endforeach
                                {{--                        <tr> --}}
                                {{--                            <th></th> --}}
                                {{--                            <th>@lang("general.Total")</th> --}}
                                {{--                            <th></th> --}}
                                {{--                            <th></th> --}}
                                {{--                            <th></th> --}}
                                {{--                            --}}{{--                                <th>Payment Status</th> --}}
                                {{--                            <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{App\Helpers\CurrencyConverter::convert($total)}}</th> --}}
                                {{--                            <th style="width: 125px;"></th> --}}
                                {{--                        </tr> --}}
                            </tbody>
                        </table>
                    </div>
                    {{ $promotions->links('vendor.pagination.default') }}
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection

@section('extrascript')
    @if (Session::has('success'))
        sessionStorage.clear();
    @endif
@endsection

@section('script')
    <script>
        function print() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            w.document.write('<div class="clearfix">' +
                '                    <div class="float-left">' +
                '                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">' +
                '                    </div>' +
                '                    <div class="float-right">' +
                '                        <h4 class="m-0 d-print-none">Sales Invoice</h4>' +
                '                    </div>' +
                '                </div>' +
                '' +
                '                <div class="row">' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <p><b>Shop Name: {{ \App\Business::find(get_b())->name }}</b></p>' +
                '                            <p><b>Shop Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                '                            <p><b>Shop Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                '                        </div>' +
                '' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{ route('image.render', \App\Business::find(get_b())->logo) }}" onerror="this.onerror=null; this.src=\'{{ url('/assets/images/avatar.png') }}\'"  height="120">' +
                '                        </div>' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                    </div><!-- end col -->' +
                '                </div>')
            w.document.write('<h2 class="mt-4">{{ $title }}</h2>');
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
