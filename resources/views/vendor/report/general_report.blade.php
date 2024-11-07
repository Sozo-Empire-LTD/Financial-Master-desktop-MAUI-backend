@extends('layout.vendor')
@section('section')
    <x-bread stitle="Report" route="user.dashboard" :title="$title" />
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-lg-9">
                            <form action="" class="d-flex justify-content-start flex-sm-nowrap m-2 ">
                                <div class="form-group mx-sm-4 mb-2">
                                    <select class="selectpicker show-tick border border-4 m-2 rounded" multiple
                                        data-style="btn-white text-dark" data-live-search="true" date-width='100px'
                                        data-live-search-placeholder="Search" name="business[]" value="[4,1]"
                                        id="business">
                                        @php
                                            $business_ids = $business;
                                        @endphp
                                        @foreach (\Auth::user()->business()->get() as $business)
                                            @if ($business->business_type == 2)
                                                <option value="{{ $business->id }}">{{ $business->name }}</option>
                                            {{-- @elseif ($business->business_type == 2)
                                                <option value="{{ $business->id }}">{{ $business->name }}</option> --}}
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group m-2">
                                    <button
                                        class="btn btn-success waves-effect h-75 text-nowrap waves-light btn-sm">@lang('general.Get')</button>

                                </div>
                            </form>
                        </div>
                        <div class="col-lg-3">
                            <div class="text-lg-right">
                                <button type="button" onclick="print()" title="Print general reports"
                                    class="btn m-2 btn-light waves-effect mb-2">@lang('general.Print')</button>
                            </div>
                        </div>
                    </div>
                    <div id="layout">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>@lang('general.Name')</th>
                                        <th align="right">Amount ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @php
                                        $total = 0;
                                    @endphp

                                    @foreach ($results as $k => $result)
                                        @php

                                            if ($result->id == 1) {
                                                $total += $result->amount($business_a);
                                            }elseif ($result->id == 8) {
                                                $total += $result->amount($business_a);
                                            }elseif ($result->id == 2) {
                                                $total -= $result->amount($business_a);
                                            } elseif ($result->id == 3) {
                                                $total -= $result->amount($business_a);
                                            } elseif ($result->id == 4) {
                                                $total += $result->amount($business_a);
                                            } elseif ($result->id == 5) {
                                                $total -= $result->amount($business_a);
                                            }
                                        @endphp



                                        @if ($result->amount($business_a) > 0)
                                            <tr>
                                                <td>{{ $k + 1 }}</td>
                                                <td>@lang('general.Total') {{ $result->name }}</td>
                                                <td class="pull-right">
                                                    <b>{{ App\Helpers\CurrencyConverter::convert($result->amount($business_a)) }}</b>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    <tr>
                                        <td colspan="2">@lang('general.Total')</td>
                                        <td class="pull-right"><b>{{ App\Helpers\CurrencyConverter::convert($total) }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div> <!-- end card body-->
            </div> <!-- end card -->



        </div> <!-- end col -->
    </div>
@endsection

@section('script')
    <script>
        let business_ids = {!! json_encode($business_ids) !!};
        console.log(business_ids);
        $("#business").val(business_ids);

        function print() {
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

            var printContents = $('#layout').html();
            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('<div><img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35"></div>')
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
                '                            <p><b>Printed Date: {{ \Carbon\Carbon::now()->format('d M Y') }}</b></p>' +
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
