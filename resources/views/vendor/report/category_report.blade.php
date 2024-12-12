@extends('layout.vendor')
<link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
@section('section')
    <x-bread stitle="Category Report" route="user.dashboard" :title="$title" />
    <div class="repcontainer">
    <link rel="stylesheet" type="text/css" href="{{ url('/css/respo.css') }}">
    <div class="row">
        <div class="col-xl-8 order-xl-1 order-2">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                    <div class="dropdown col-lg-3">
                                        <button class="btn btn-outline-danger" id="resultCount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{ $search['limit'] ?: 20 }} <i class="ml-2 fa fa-angle-down"></i>
                                        </button>
                                        <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                            @foreach ([10, 20, 50, 100] as $limit)
                                                <a class="dropdown-item"
                                                href="{{ route('user.category_report', array_merge($search, ['limit' => $limit])) }}">
                                                    {{ $limit }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                <div class="col-lg-12">
                                    <div class="text-lg-right">
                                    <a href="{{ route('print.category.report', [
                                                    'from' => $search['from'],
                                                    'to' => $search['to'],
                                                    'type' =>  $search['type'],
                                                    'category_type' =>  request('category_type', 'normal'),
                                                    'business' => $business,
                                                    'search'  => $search                                                  
                                                       
                                                ]) }}" 
                                                class="btn  btn-primary">
                                                    Print Report
                                                </a>
                                    </div>
                                </div>
                            </div>
                            <div id="layout" class="table-responsive">
                                <table id="datatable-buttons" class="table mb-5 table-striped dt-responsive nowrap">
                          
                            <thead>
                                <tr class="ptexthead">
                                    <th>SN</th>
                                    <th>@lang('general.Category')</th>
                                    <th class="text-right">@lang('general.Total'){{App\Helpers\CurrencyConverter::getCurrencyCode()}}</th>
                                </tr>

                            </thead>
                            <tbody class="ptext">
                                @php
                                    $total = 0;
                                    $startingIndex = ($categories->currentPage() - 1) * $categories->perPage();
                                @endphp
                                
                                @foreach ($categories as $k => $category)
                                    <tr>
                                         <td>{{ $startingIndex + $k + 1 }}</td>
                                        <td>{{ $category->name }}</td>
                                        <!-- <td class="text-right">
                                            {{ $category->amount($search['type'], $search['from'], $search['to']) }}</td> -->
                                            <td class="text-right">
                                            {{ number_format($category->total_amount, 2, '.', '') }}</td>

                                    </tr>
                                    @php
                                     
                                        $total += $category->total_amount;
                                    @endphp
                                @endforeach
                               
                                <tr>
                                    <th></th>
                                    <th>@lang('general.Page Total')</th>
                                    <th class="text-right">{{ App\Helpers\CurrencyConverter::convert($total) }}</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>@lang('general.Overall Total')</th>
                                    <th class="text-right">{{ App\Helpers\CurrencyConverter::convert( $overall_total_amount) }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div> <!-- end card body-->
                {{ $categories->links('vendor.pagination.default') }}
            </div> <!-- end card -->



        </div> <!-- end col -->

        <div class="col-xl-4 order-xl-2 order-1">
            <div class="card-box">
                <h4 class="header-title mb-3">@lang('general.Filters')</h4>

                <form class="form-row">
                    <div class="row ">
                      
                        <div class="col-lg-12 form-group">
                            <label for="example-select">Select Businesses</label>
                            <select class="selectpicker form-control show-tick border border-4 rounded" 
                                data-style="btn-white text-dark" data-live-search="true" data-width="100%"
                                data-live-search-placeholder="Search" name="business[]" value="[4,1]" id="business" class="mr-0 ml-5">
                                @php
                                    $business_ids = $business;
                                @endphp
                                @foreach (\Auth::user()->business()->get() as $business)
                                    @if ($business->business_type == 2)
                                        <option value="{{ $business->id }}">{{ $business->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                      
                        <div class="form-group m-2">
                                <label for="category-select">Select Category Type</label>
                                <select class="selectpicker form-control show-tick border border-4 rounded"
                                    data-style="btn-white text-dark" data-width="100%" name="type" id="category-select">
                                  
                                    
                                    @if(\App\Business::find(get_b())->isShop())
                                        <option value="product" {{ request('type', 'product') == 'product' ? 'selected' : '' }}>
                                            @lang('vendor/shop/purchase/index.Product Category Report')</option>
                                    @endif

                                    @if(\App\Business::find(get_b())->isServiceShop())
                                        <option value="service" {{ request('type', 'service') == 'service' ? 'selected' : '' }}>
                                            @lang('vendor/shop/purchase/index.Service Category Report')</option>
                                    @endif
                                    <option value="expense" {{ request('type', 'expense') == 'expense' ? 'selected' : '' }}>
                                        @lang('vendor/shop/purchase/index.Expenses Category Report')</option>
                                    <option value="income" {{ request('type', 'income') == 'income' ? 'selected' : '' }}>
                                        @lang('vendor/shop/purchase/index.Income Category Report')</option>
                                    <option value="location" {{ request('type', 'location') == 'location' ? 'selected' : '' }}>
                                        @lang('vendor/shop/purchase/index.Location Category Report')</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-12 mt-2">
                                <label for="category-type-select">Select Category</label>
                                <select class="selectpicker form-control show-tick border border-4 rounded"
                                    data-style="btn-white text-dark" data-width="100%" name="category_type" id="category-type-select">
                                    <option value="normal" {{ request('category_type', 'normal') == 'normal' ? 'selected' : '' }}>
                                        @lang('vendor/shop/purchase/index.Normal Category')</option>
                                    <option value="parent" {{ request('category_type', 'parent') == 'parent' ? 'selected' : '' }}>
                                        @lang('vendor/shop/purchase/index.Parent Category')</option>
                                </select>
                            </div>


                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <div class="input-group">
                                    <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                        class="form-control m-2" data-date-format="dd/mm/yyyy" name="from">
                                    <span
                                        class="d-flex align-items-center justify-content-center input-group-addon m-2">To</span>
                                    <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                        class="form-control m-2 " data-date-format="dd/mm/yyyy" name="to">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12 m-2">
                        <button type="submit" class="btn flexmaxwidth btn-success waves-effect  waves-light">@lang('general.Apply Filter')</button>
                    </div>

                </div> <!-- end row-->
                </form>

            </div> <!-- end card-box-->
        </div> <!-- end col -->
        </div>
    </div>
@endsection

@section('script')
    <script>
        let business_ids = {!! json_encode($business_ids) !!};
        console.log(business_ids);
        $("#business").val(business_ids);


        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div class="d-flex justify-content-center" style="font-size: 15px;">Printed From FinancialMaster &copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved</div>';


            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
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
                '                            <p><b>Printed Date: {{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p>' +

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
            w.document.write('<h2 class="mt-4 mb-4 d-flex justify-content-center">{{ $title }}</h2>');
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
