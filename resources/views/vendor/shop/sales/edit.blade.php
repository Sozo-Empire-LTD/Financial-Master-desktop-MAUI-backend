@extends('layout.vendor')
@section('section')
    <x-bread stitle="New Sales" route="user.shop.sales.index" :title="$title" />
    <form method="post" action="{{ route('user.shop.sales.update', $sales->slug) }}">
        <div class="row">
            @csrf
            <input type="hidden" name="_method" value="put" />
            <div class="col-xl-5 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row justify-content-ld-between">
                        <input type="hidden" name="data" id="dataV" readonly>
                        <div class="form-group col-lg-4">
                            <label for="name" class="col-form-label">@lang('general.Client Name')</label>
                            <input id="name" type="text" name="name"
                                value="{{ old('name', $sales->client_name) }}" class="form-control"
                                placeholder="@lang('general.Default Client')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date"
                                value="{{ old('date', $sales->created_at->format('Y-m-d')) }}" id="basic-datepicker"
                                class="form-control" placeholder="m/d/Y">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="sales_total" name="amount"
                                value="{{ old('amount', $sales->amount) }}" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('vendor/shop/transfers/index.Search Item by Name , Category or Description')
                        </p>
                        <div class="col-md-6 form-group">
                            <input onchange="search(this.value)" on onkeypress="search(this.value)" type="text"
                                placeholder="Type to search" class="form-control">
                        </div>
                        <table id="basic-datatable" class="table dt-responsive nowrap">
                            <thead>
                                <tr>
                                    <th>@lang('general.Name')</th>
                                    <th>@lang('general.Price')</th>
                                    <th>@lang('general.Quantity')</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="product_body">

                            </tbody>
                        </table>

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
                                        <th class="first-col">@lang('general.Product Name')</th>
                                        <th class="second-col">@lang('general.Price') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                        <th>@lang('general.Quantity')</th>
                                        <th>@lang('general.Total') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                    </tr>
                                </thead>
                                <tbody id="sales_body">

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
                    <a href="{{ route('user.shop.sales.index') }}" type="button"
                        class="btn w-sm btn-light waves-effect">@lang('general.Cancel')</a>
                    <button id="submit" type="submit"
                        class="btn w-sm btn-success waves-effect waves-light">@lang('general.Check out')</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
@endsection

@section('script')
    <script>
        let cart = [];
        sessionStorage.setItem('cart', JSON.stringify(cart));
        sessionStorage.setItem('items', JSON.stringify(cart));

        @foreach ($sales->salesProduct as $product)
            addToCart('{{ $product->product->id }}',
                '{{ $product->product->name }}',
                '{{ App\Helpers\CurrencyConverter::convert($product->price) }}',
                '',
                '',
                '{{ $product->product->slug }}',
                '{{ $product->product->C_quantity() }}',
                '{{ $product->quantity }}');
        @endforeach
        refresh();

        function addToCart(id, name, price, image, description, slug, max, quantity) {
            if (!hasItemOnCart(id)) {
                var cart = {};
                cart.id = id;
                cart.name = name;
                cart.price = price;
                cart.image = image;
                cart.slug = slug;
                cart.quantity = quantity;
                cart.max = max;
                cart.description = description;
                let items = JSON.parse(sessionStorage.getItem('cart'));
                items.push(cart);
                sessionStorage.setItem('cart', JSON.stringify(items));
                refresh();
            } else {

            }
        }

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

        function refresh() {
            let html = "";
            let total = 0;
            cart = JSON.parse(sessionStorage.getItem('cart'));
            for (let i = 0; i < cart.length; i++) {
                item = cart[i];
                html += "<tr>" +
                    "<td class='first-col'>" + item.name + "</td>" +
                    "<td><input type='number' step='.01' min=0 value='" + item.price + "' onchange=upDatePrice('" + item
                    .id + "',this.value) class='form-control'></td>" +
                    "<td><input  type='number' max=" + item.max + " value='" + item.quantity +
                    "' onchange=upDateQuantity('" + item.id + "',this.value) class='form-control'></td>" +
                    "<td>" + (item.quantity * item.price) + "</td>" +
                    "</tr>"

                total += (item.quantity * item.price);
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
                    html += '<tr>' +
                        '<td><img class="rounded-circle mr-3" src="' + item.image + '" height="32" />' + item.name +
                        '</td>' +
                        '<td>' + item.price + '</td>' +
                        '<td>' + item.quantity + '</td>' +
                        '<td>' +
                        '<span onclick=addToCart("' + item.id + '","' + item.name.replace(/ /g, "&nbsp;") + '","' + item
                        .price + '","","","","' + item.quantity +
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
            if (name != '') {
                $.ajax({
                    type: "GET",
                    url: "{{ route('search.product') }}",
                    dataType: 'JSON',
                    data: {
                        'param': name
                    },
                    success: function(response) {
                        let html = "";
                        items = response.data;
                        sessionStorage.setItem('items', JSON.stringify(items));
                        refresh();
                    },
                    error: function(e) {
                        console.log(e);
                    }
                });
            }
        }
    </script>
@endsection
