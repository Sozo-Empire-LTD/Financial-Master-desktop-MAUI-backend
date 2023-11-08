@extends('layout.vendor')
@section('section')
    <x-bread stitle="New Sales" route="user.shop.sales.index" :title="$title" />
    <form onkeydown="return event.key != 'Enter';" method="post" action="{{ route('user.shop.sales.store') }}">
        <div class="row">
            @csrf
            <div class="col-xl-5 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row justify-content-ld-between">
                        <input type="hidden" name="data" id="dataV" readonly>
                        <input type="hidden" name="customer" id="dataC" readonly>
                        <div class="form-group col-lg-4">
                            <label for="given" class="col-form-label">@lang('general.Amount Given')</label>
                            <input id="given" type="text" onchange="changeBalance(this.value)" on
                                onkeypress="changeBalance(this.value)" class="form-control" placeholder="@lang('general.Amount Given')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="balance" class="col-form-label">@lang('general.Balance')</label>
                            <input id="balance" readonly type="text" class="form-control"
                                placeholder="@lang('general.Balance')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="phone-number-1" class="col-form-label">@lang('general.Client Name')</label>
                            <input id="customer-name" type="text" onchange="searchCustomer(this.value)" on
                                onkeypress="searchCustomer(this.value)" name="name" class="form-control"
                                placeholder="@lang('general.Default Client')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date" value="{{ old('date') }}" id="basic-datepicker"
                                class="form-control" placeholder="mm-dd-yyyy">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="sales_total" name="amount" class="form-control" readonly>
                        </div>
                        <div id="totalall" style="display:none;" class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Deduction')</label>
                            <input type="text" id="total_removed" name="total_removed" class="form-control" readonly>
                        </div>
                        <div id="payed-value" style="display:none;" class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Amount Payed')</label>
                            <input type="text" id="payed" name="payed" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <table class="table dt-responsive nowrap">
                            <thead>
                                <tr>
                                    <th style="width: 20%;">@lang('general.Name')</th>
                                    <th>@lang('general.Percentage')</th>
                                    {{--                                <th>Promo Price</th> --}}
                                    <th>@lang('general.Company')</th>
                                    <th>@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody id="customers">

                            </tbody>
                        </table>
                    </div>
                    <div class="row mt-4">
                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('vendor/shop/transfers/index.Search Item by Name , Category or Description')
                        </p>
                        <div class="col-md-6 form-group">
                            <input onchange="search(this.value)" on onkeypress="search(this.value)" type="text"
                                placeholder="@lang('general.Type to search')" class="form-control">
                        </div>

                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('general.Scan Qr Code')
                        </p>
                        <div class="col-md-6 form-group">
                            <input id="qrcode" onchange="searchQr(this.value)" on onkeypress="searchQr(this.value)"
                                type="text" placeholder="@lang('general.Scan Qr Code or Bar Code')" class="form-control">
                        </div>
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 40%;">@lang('general.Name')</th>
                                        <th>@lang('general.Price')</th>
                                        {{--                                <th>Promo Price</th> --}}
                                        <th>@lang('general.Quantity')</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="product_body">

                                </tbody>
                            </table>
                        </div>

                    </div> <!-- end card body-->
                </div>
            </div>
            <div class="col-xl-7 order-xl-2 order-1x">
                <div class="card-box">
                    <div class="row">
                        <div class="col-sm-6 align-content-center">
                            <h4 class="header-title mb-3">@lang('general.Sales Product')</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="div1">
                            <table class=" mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="first-col" style="width: 30%;">@lang('general.Product Name')</th>
                                        <th class="second-col">@lang('general.Price') (XAF)</th>
                                        <th>@lang('general.Quantity')</th>
                                        <th>@lang('general.Total') (XAF)</th>
                                        <th>@lang('general.Action')</th>
                                    </tr>
                                </thead>
                                <tbody id="sales_body">
                                    <<<<<<< HEAD {{-- <script>
                                        console.log('#sales_body');
                                    </script> --}}=======<script>
                                        console.log('#sales_body');
                                    </script>
                                    >>>>>>> b8a0ad7 (Fixed dashboard start date)
                                </tbody>
                            </table>
                        </div>
                    </div>


                </div> <!-- end card-box-->
            </div> <!-- end col -->
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a onclick="clearItems()" href="{{ route('user.shop.sales.index') }}" type="button"
                        class="btn w-sm btn-light waves-effect">@lang('general.Cancel')</a>
                    <button id="submit" type="submit"
                        class="btn w-sm btn-success waves-effect waves-light">@lang('general.Check out')</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
    @if ($sale)
        <div class="d-none">
            <div id="print" class="table-responsive print-content">
                <div style="font-size: 70px; font-weight: bold; font-family: monospace; ">
                    ============================
                </div>
                <table style="font-size: 70px; font-family: monospace; " class="table table-bordered table-centered mb-0">
                    <thead class="thead-light">
                        <tr>
                            {{--                <th>SN</th> --}}
                            {{--                        <th>@lang("general.Client Name")</th> --}}
                            <th>@lang('general.Product')</th>
                            {{--                <th>@lang("general.Actual Date")</th> --}}
                            <th>#</th>
                            <th>@lang('general.Price')</th>
                            <th>@lang('general.Total')</th>
                        </tr>
                        <tr>
                            <th colspan="4"> ----------------------------</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = 0;
                        @endphp
                        @foreach ($sales_item as $k => $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td style="font-size: 70px; font-family: monospace; ">{{ $item->quantity }} </td>
                                {{--                    <td> --}}
                                {{--                        {{$item->created_at->format('d/m/Y')}} --}}
                                {{--                    </td> --}}

                                <td style="font-size: 70px; font-family: monospace; ">
                                    @php
                                        $total += $item->price * $item->quantity;
                                    @endphp
                                    {{ $item->price }}
                                </td>
                                <td style="font-size: 70px; font-family: monospace; ">
                                    {{ $item->price * $item->quantity }}
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4">----------------------------</td>
                        </tr>
                        <tr>
                            <th>@lang('general.Total')</th>
                            <th></th>
                            <th style="font-size: 70px; font-family: monospace; " colspan="2">XAF {{ $total }}
                            </th>
                        </tr>
                        <tr>
                            <th style="font-size: 70px; font-family: monospace; " colspan="4">
                                ============================</th>
                        </tr>
                        @if ($sale->debt != null)
                            <tr>
                                <th>@lang('general.Amount Payed')</th>
                                <th></th>
                                <th></th>
                                <th>XAF {{ $sale->debt->paid }}</th>
                            </tr>
                        @endif
                        @if ($sale->debt != null && $sale->debt->company != null)
                            <tr>
                                <th>@lang('general.Insurance')</th>
                                <th></th>
                                <th></th>
                                <th>{{ $sale->debt->customer->percentage }}%</th>
                            </tr>
                        @elseif($sale->debt != null && $sale->debt->company == null)
                            <tr>
                                <th>@lang('general.Debt')</th>
                                <th></th>
                                <th></th>
                                <th>XAF -{{ $total - $sale->debt->paid }}</th>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <div style="font-size: 50px; font-family: monospace; " class="row">
                    <div class="col-md-12">
                        &copy;
                        <script>
                            let CurrentYear = new Date().getFullYear();
                            document.write(CurrentYear)
                        </script> Sozo Empire Ltd. All Rights Reserved.
                    </div>

                </div>
            </div>
        </div>
    @endif

@endsection

@section('script')
    <script>
        topProducts();
        searchString = '';
        var searchValue = null
        var $sale = {!! json_encode($sale) !!};
        var gCustomer = null;
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
        if (sessionStorage.getItem('cart') === null) {
            let cart = [];
            sessionStorage.setItem('cart', JSON.stringify(cart));
            sessionStorage.setItem('items', JSON.stringify(cart));
        }
        let customers = [];
        sessionStorage.setItem('customers', JSON.stringify(customers));
        if ($sale != null) {
            sessionStorage.setItem('cart', JSON.stringify([]));
            print()
        }
        refresh();
        refreshCustomers();
        console.log($sale)

        function clearItems() {
            sessionStorage.setItem('items', JSON.stringify([]));

        }

        function print() {
            var printContents = $('#print').html();



            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/xeus.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            if ($sale != null) {

                w.document.write('<div class="clearfix">' +
                    '                    <div class="float-left">' +
                    {{--                '                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">' + --}} '                    </div>' +
                    '                    <div class="float-right">' +
                    // '                        <h4 class="m-0 d-print-none">Sales Invoice</h4>' +
                    '                    </div>' +
                    '                </div>' +
                    '' +
                    '                <div style="font-size: 60px; font-family: monospace;"  class="row">' +
                    '                    <div class="col-md-8">' +
                    '                        <div class="mt-3">' +
                    '                            <p><b>{{ \App\Business::find(get_b())->name }}</b></p>' +
                    '                            <p><b>Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                    '                            <p><b>Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                    '                            <p><b>Date: {{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p>' +
                    '                        </div>' +
                    '' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('/assets/images/avatar.png') }}\'"  height="120">' + --}} '                        </div>' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                    </div><!-- end col -->' +
                    '                   </div>' +
                    '                     <div class="row">' +
                    '                    <div style="font-size: 60px; font-family: monospace;" class="col-md-8">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <p><b>Shop Name: {{\App\Business::find(get_b())->name}}</b></p>' + --}} {{-- '                            <p><b>Shop Address: {{\App\Business::find(get_b())->address}}</b></p>' + --}} {{-- '                            <p><b>Shop Phone: {{\App\Business::find(get_b())->phone}}</b></p>' + --}} '                            <p><b>Client: ' +
                    $sale.client_name + '</b></p>' +
                    '                            <p><b>Agent: {{ \Illuminate\Support\Facades\Auth::user()->first_name }} {{ \Illuminate\Support\Facades\Auth::user()->last_name }}</b></p>' +
                    '                        </div>' +
                    '' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                        <div class="mt-3">' +
                    {{-- '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{route('image.render',\App\Business::find(get_b())->logo)}}" onerror="this.onerror=null; this.src=\'{{url('/assets/images/avatar.png') }}\'"  height="120">' + --}} '                        </div>' +
                    '                    </div><!-- end col -->' +
                    '                    <div class="col-md-4">' +
                    '                    </div><!-- end col -->' +
                    '                </div>')
                {{--            w.document.write('<h2 class="mt-4">{{$title}}</h2>'); --}}
            }
            w.document.write(printContents);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }

        function addToCart(id, name, price, image, description, slug, max, promotion) {
            if (!hasItemOnCart(id)) {
                var cart = {};
                cart.id = id;
                cart.name = name;
                cart.price = promotion;
                cart.image = image;
                cart.slug = slug;
                cart.quantity = 1;
                cart.max = max;
                cart.description = description;
                let items = JSON.parse(sessionStorage.getItem('cart'));
                items.push(cart);
                sessionStorage.setItem('cart', JSON.stringify(items));
                refresh();
            } else {

            }
        }

        function setCustomer(item) {
            let id = item.id
            let name = item.name
            let percentage = item.percentage
            let customer = {};
            customer.id = id;
            customer.name = name
            customer.percentage = percentage

            gCustomer = JSON.stringify(customer);
            $('#dataC').val(gCustomer);
            sessionStorage.setItem('customers', JSON.stringify([]));
            $("#customer-name").val(customer.name)
            refresh()
            refreshCustomers()

        }

        // function checkPromo()

        function upDateQuantity(item, input) {
            let items = JSON.parse(sessionStorage.getItem('cart'));
            const index = items.findIndex(x => x.id == item);
            if (input <= 0) {
                if (index !== undefined) {
                    items.splice(index, 1);
                }
            } else {
                if (index !== undefined) {
                    items[index].quantity = input;
                }
            }
            sessionStorage.setItem('cart', JSON.stringify(items));
            refresh();
        }

        function removeItem(id) {
            cart = JSON.parse(sessionStorage.getItem('cart'));
            let item_index = cart.map((product) => {
                return product.id
            }).indexOf(`${id}`);
            cart.splice(item_index, 1)
            sessionStorage.setItem('cart', JSON.stringify(cart));
            refresh();

        }

        function refresh() {
            let html = "";
            let total = 0;
            let total_removed = 0;
            let payed = total;
            cart = JSON.parse(sessionStorage.getItem('cart'));
            for (let i = 0; i < cart.length; i++) {
                item = cart[i];
                html += "<tr>" +
                    "<td class='first-col'>" + item.name + "</td>" +
                    @if (\Auth::user()->hasPermissions(get_b(), 'change_sales_price'))
                        "<td class='second-col'><input type='number' step='.01' min=0 value='" + item.price +
                            "' onchange=upDatePrice('" + item.id + "',this.value) class='form-control'></td>" +
                    @else
                        "<td class='second-col'><input type='number' disabled='disabled' step='.01' min=0 value='" + item
                            .price + "' onchange=upDatePrice('" + item.id + "',this.value) class='form-control'></td>" +
                    @endif

                // "<td class='second-col'><input type='number' step='.01' min=0 value='"+item.price+"' onchange=upDatePrice('"+item.id+"',this.value) class='form-control'></td>" +
                "<td><input  type='number' max=" + item.max + " value='" + item.quantity + "' onchange=upDateQuantity('" +
                    item.id + "',this.value) class='form-control'></td>" +
                    "<td>" + (item.quantity * item.price) + "</td>" +
                    "<td><button onclick=removeItem('" + item.id +
                    "') type='button' class='btn btn-outline-light action-icon text-red'><span>@php echo __('general.Delete') @endphp</span> <i  class='mdi mdi-trash-can'></i></button>" +
                    "</tr>"

                total += (item.quantity * item.price);
            }
            let customer = JSON.parse(gCustomer)
            if (customer != null && customer.percentage != 'null') {
                total_removed = Math.floor(Number(customer.percentage) / 100 * total)
                payed = total - total_removed;
                $('#total_removed').val(total_removed);
                $('#payed').val(payed);
                $('#totalall').show();
            }

            if ($('#sales_body') === null) {} else {
                $('#sales_body').html(html);
                $('#sales_total').val(total);
                $('#dataV').val(sessionStorage.getItem('cart'));
                if (cart.length == 0 || totalQuantity() == 0) {
                    if (!$('#submit').hasClass('d-none')) {
                        $('#submit').addClass('d-none')
                    }
                } else {
                    if ($('#submit').hasClass('d-none')) {
                        $('#submit').removeClass('d-none')
                    }
                }
            }
            items = JSON.parse(sessionStorage.getItem('items'));
            html = "";
            for (let i = 0; i < items.length; i++) {
                item = items[i];

                if (!hasItemOnCart(item.id) && item.quantity > 0) {
                    name = item.name;
                    html += '<tr>' +
                        '<td><img class="rounded-circle mr-3" src="' + item.image + '" width="32" height="32" />' + item
                        .name + '</td>' +
                        '<td>' + item.price + '</td>' +
                        // '<td>'+promos(item)+'</td>' +
                        '<td>' + item.quantity + '</td>' +
                        '<td>' +
                        '<span onclick=addToCart("' + item.id + '","' + item.name.replace(/ /g, "&nbsp;") + '","' + item
                        .price + '","","","","' + item.quantity + '","' + promos(item) +
                        '") class="btn btn-sm btn-primary rounded-circle">+</span>' +
                        '</td>' +
                        '</tr>'
                }

            }

            if (items.length == 0) {
                html += "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td> </tr>"
            }
            $('#product_body').html(html);
        }

        function refreshCustomers() {
            let html = "";
            let total = 0;
            let customers = JSON.parse(sessionStorage.getItem('customers'));
            for (let i = 0; i < customers.length; i++) {
                item = customers[i];
                html += "<tr>" +
                    "<td class='first-col'>" + item.name + "</td>" +
                    "<td class='first-col'>" + item.percentage + "</td>" +
                    "<td class='first-col'>" + item.company + "</td>" +
                    '<td>' +
                    '<span onclick=setCustomer(item) class="btn btn-sm btn-primary rounded-circle"><i class="mdi mdi-check"></i></span>' +
                    '</td>' +
                    "</tr>"
            }
            $('#customers').html(html);
        }

        function promos(item) {
            if (item.promotions && item.promotions.length > 0) {
                let promo = item.promotions[0];
                return calculator(item.price, promo)
            } else {
                return item.price;
            }
        }

        function calculator(price, promo) {
            if (promo) {
                if (promo.percentage && Number(promo.percentage) > 0) {

                    return price - (Math.ceil(promo.percentage / 100 * price))
                } else {
                    if (price - promo.amount <= 0)
                        return 0
                    else
                        return price - promo.amount
                }
            } else
                return price
            // refresh()
        }

        function hasItemOnCart(item_id) {
            let items = JSON.parse(sessionStorage.getItem('cart'));
            let exist = false;
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                if (item.id == item_id) {
                    exist = true;
                }
            }
            return exist;
        }

        function upDatePrice(item, input) {
            let items = JSON.parse(sessionStorage.getItem('cart'));
            const index = items.findIndex(x => x.id == item);
            if (input == 0) {} else {
                if (index !== undefined) {
                    items[index].price = input;
                }
            }
            sessionStorage.setItem('cart', JSON.stringify(items));
            refresh();
        }

        function totalQuantity() {
            let total = 0;
            let items = JSON.parse(sessionStorage.getItem('cart'));
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                total += item.quantity;
            }
            return total;
        }

        function search(name) {
            <<
            << << < HEAD
                <<
                << << < HEAD

            clearItems()
            if (name != '') {

                searchString = name
                searchValue = $.ajax({
                            ===
                            === = <<
                            << << < HEAD <<
                            << << < HEAD
                            if (name != '') {

                                searchString = name
                                searchValue = $.ajax({
                                            ===
                                            === = ===
                                            === =
                                            clearItems() >>>
                                            >>> > 49e90 e1(Auto Printing(#26))
                if (name != '') {
                                                    $.ajax({
                                                                >>>
                                                                >>> > cd9542f(Fixed dashboard start date) >>>
                                                                >>> > 6 f6ff43(Auto Printing(#26))
                        type: "GET",
                        url: "{{ route('search.saleproduct') }}",
                        dataType: 'JSON',
                        data: {
                            'param': name
                        },
                        success: function(response) {
                            let html = ""; items = response.data;

                                                                        if (response.query == searchString) {
                                                                            sessionStorage.setItem('items', JSON.stringify(
                                                                                items));
                                                                            refresh();
                                                                        }
                                                                    },
                                                                    error: function(e) {}
                                                                });
                                                        } ===
                                                        === =

                                                        searchString = name
                                                    searchValue = $.ajax({
                                                        clearItems()
                                                        if (name != '') {
                                                            searchString = name
                                                            searchValue = $.ajax({
                                                                type: "GET",
                                                                url: "{{ route('search.saleproduct') }}",
                                                                dataType: 'JSON',
                                                                data: {
                                                                    'param': name
                                                                },
                                                                success: function(response) {
                                                                    let html = "";
                                                                    items = response.data;
                                                                    if (response.query ==
                                                                        searchString) {
                                                                        sessionStorage.setItem('items',
                                                                            JSON.stringify(items));
                                                                        refresh();
                                                                    }
                                                                },
                                                                error: function(e) {}
                                                            });
                                                        }
                                                    }); >>>
                                                    >>> > 278547 d(Release v1(#37))
            }

            function changeBalance(amount) {
                let sales_total = $('#sales_total').val();
                                                                let balance = amount - sales_total; $('#balance').val(
                                                                    balance)
                                                            }

                                                            function searchCustomer(name) {
                                                                if (name != '') {
                                                                    $('#payed-value').show();

                                                                    $.ajax({
                                                                        type: "GET",
                                                                        url: "{{ route('search.customers') }}",
                                                                        dataType: 'JSON',
                                                                        data: {
                                                                            'param': name
                                                                        },
                                                                        success: function(response) {
                                                                            let html = "";
                                                                            items = response.data;
                                                                            sessionStorage.setItem('customers',
                                                                                JSON.stringify(items));
                                                                            refreshCustomers();
                                                                        },
                                                                        error: function(e) {}
                                                                    });
                                                                }
                                                            }

                                                            function searchQr(name) {
                                                                <<
                                                                << << < HEAD

                                                                    ===
                                                                    === = >>>
                                                                    >>> > 6 f6ff43(Auto Printing(#26))
                clearItems()
                if (name != '') {
                                                                            $.ajax({
                                                                                type: "GET",
                                                                                url: "{{ route('search.saleproduct') }}",
                                                                                dataType: 'JSON',
                                                                                data: {
                                                                                    'param': name,
                                                                                    'type': 'qr'
                                                                                },
                                                                                success: function(response) {
                                                                                    let html = "";
                                                                                    items = response.data;
                                                                                    sessionStorage.setItem(
                                                                                        'items', JSON
                                                                                        .stringify(items));
                                                                                    let final_price = promos(
                                                                                        response.data[0]);
                                                                                    refresh();
                                                                                    addToCart(response.data[0]
                                                                                        .id, response.data[
                                                                                            0].name, promos(
                                                                                            response
                                                                                            .data[0]),
                                                                                        response
                                                                                        .data[0].image, '',
                                                                                        '', response.data[0]
                                                                                        .quantity,
                                                                                        final_price);
                                                                                    document.getElementById(
                                                                                        'qrcode').value = ''
                                                                                },
                                                                                error: function(e) {}
                                                                            });
                                                                        }
                                                                    }

                                                                function topProducts() {
                                                                    clearItems()
                                                                    $.ajax({
                                                                        type: "GET",
                                                                        url: "{{ route('top.product') }}",
                                                                        dataType: 'JSON',
                                                                        data: {
                                                                            'param': name
                                                                        },
                                                                        success: function(response) {
                                                                            let html = "";
                                                                            items = response.data;
                                                                            sessionStorage.setItem('items', JSON
                                                                                .stringify(items));
                                                                            refresh();
                                                                        },
                                                                        error: function(e) {}
                                                                    });
                                                                }
    </script>
@endsection
