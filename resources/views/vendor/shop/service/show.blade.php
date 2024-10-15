@extends('layout.vendor')
@section('section')
    <x-bread stitle="Products" route="user.shop.products.index" :title="$title" />
    <div class="row">
        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-primary">
                            <i class="dripicons-wallet font-24 avatar-title text-primary"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup"></span></h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Quantity Available')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-success">
                            <i class="dripicons-basket font-24 avatar-title text-success"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup"></span></h3>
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
                        <div class="avatar-lg rounded bg-soft-info">
                            <i class="dripicons-store font-24 avatar-title text-info"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup"></span></h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Sales')</p>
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
                <div class="row">
                    <div class="col-xl-4">
                        <div class="d-inline-flex align-items-center flex-nowrap mb-3">
                            <h4 class="">@lang('general.Item Details')</h4>
                            <a href="{{ route('user.shop.products.edit', $item->slug) }}"
                                class="btn btn-md btn-success border-radius-fix mx-2"><span><i
                                        class="fa fa-edit"></i></span>@lang('general.Edit')</a>
               
                        </div>

                        <ul class="nav nav-pills nav-justified">
                            <li class="nav-item">
                                <img src="{{ route('image.render', $item->image ? $item->image : '') }}" alt=""
                                    onerror="this.onerror=null;
                                this.src='{{ url('public/') }}/image/product.png'"
                                    style="max-width: 150px" class="img-fluid mx-auto d-block rounded">
                            </li>
                        </ul>

                        <div class="pl-xl-3 mt-3 mt-xl-0">
                            <h4 class="mb-2">@lang('general.Name') : <span
                                    class="text-muted mr-2"></span></br>
                                <b>{{ $item->name }}</b>
                            </h4>

                            <h4 class="mb-2">@lang('general.Description') : <span
                                    class="text-muted mr-2"></span></br>
                                <b>{{ $item->description }}</b>
                            </h4>
                           
                            <h4 class="mb-2">
                                @lang('general.Prices') : 
                                <span class="text-muted mr-2"></span>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                <ul>
                                    @foreach (json_decode($item->price) as $prize) <!-- Decoding JSON if it's a JSON string -->
                                        <li><b>{{ $prize}}</b></li>
                                    @endforeach
                                </ul>
                            </h4>

                            <h4 class="mb-2">
                                @lang('general.Durations') : 
                                <span class="text-muted mr-2"></span></br>
                                <ul>
                                    @foreach (json_decode($item->durations) as $duration) <!-- Decoding JSON if it's a JSON string -->
                                        <li><b>{{ $duration }}</b></li>
                                    @endforeach
                                </ul>
                            </h4>

                            <h4 class="mb-2">
                                @lang('general.Locations') : 
                                <span class="text-muted mr-2"></span></br>
                                <ul>
                                    @foreach (json_decode($item->locations) as $location) <!-- Decoding JSON if it's a JSON string -->
                                        <li><b>{{ $location }}</b></li>
                                    @endforeach
                                </ul>
                            </h4>


                            @if ($item->signal != null)
                                <h4 class="mb-2">@lang('general.Signal Date') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->signal }}</b> @lang('general.Days')
                                </h4>
                            @endif
                            @if ($item->expires_on != null)
                                <h4 class="mb-2">@lang('general.Signal Date') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->expires_on }}</b>
                                </h4>
                            @endif
                            @if ($item->min != null)
                                <h4 class="mb-2">@lang('general.Minimum Amount') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->min }}</b>
                                </h4>
                            @endif
                            @if ($item->max != null)
                                <h4 class="mb-2">@lang('general.Maximum Amount') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->max }}</b>
                                </h4>
                            @endif


                            @if ($item->code != null)
                                <h4 class="mb-2">@lang('general.Product Code') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->code }}</b>
                                </h4>
                            @endif
                            @if ($item->location != null)
                                <h4 class="mb-2">@lang('general.Product Location') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->location }}</b>
                                </h4>
                            @endif
                           
                            <p class="text-muted mb-4">
                                {{ $item->description }}
                            </p>

                            <h4 class="mb-2">@lang('general.QR Code') : <span class="text-muted mr-2"></span>
                                <b>{{ \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate($item->name) }}</b>
                            </h4>

                        </div>
                    </div> <!-- end col -->
                    <div class="col-xl-8">
                        <div class="d-flex align-items-center justify-content-between flex-nowrap">
                            <h4 class="">@lang('general.Product Type')</h4>
                         
                        </div>
                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-centered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>SN</th>
                                        <th>@lang('general.Name')</th>
                                        <th>@lang('general.Type')</th>
                                        {{--                                        <th>@lang("general.Quantity")</th> --}}
                                        <th>@lang('general.Price')</th>
                                    </tr>
                                </thead>
                               
                            </table>
                        </div>

                    </div> <!-- end col -->
                </div>
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>

    
    

   


@endsection

@section('script')
    <script>
        @if (count($errors) > 0)
            $('#con-close-modal').modal('show');
        @endif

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
