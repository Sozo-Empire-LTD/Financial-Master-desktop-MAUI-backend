@extends('layout.vendor')
@section('section')
    <x-bread stitle="New Sales" route="user.shop.sales.index" :title="$title" />
    <form onkeydown="return event.key != 'Enter';" method="post" action="{{ route('user.shop.transfers.store') }}">
        <input type="hidden" name="submission_token" id="submission_token">    
        <div class="row">
            @csrf
            <div class="col-xl-5 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row justify-content-ld-between">
                        <input type="hidden" name="data" id="dataV" readonly>
                        <div class="form-group col-lg-4">
                            <label for="phone-number-1" class="col-form-label">@lang('general.Select Shop')</label>
                            @php
                                $visitedLoggedBy = [];
                            @endphp

                            <select type="text" required name="name" class="form-control"
                                placeholder="Default Client">
                                <option value="null">@lang('general.Select Option')</option>

                                @foreach (\Auth::user()->business()->get() as $business)
                                    @php
                                        $shop_id = get_b();
                                    @endphp

                                    @if ($business->business_type == 2 && $shop_id == $business->id)
                                        @php
                                            // Get the business_id for the current business
                                            $businessId = $business->id;

                                            // Find the business with the specific business_id
                                            $targetBusiness = \App\Business::find($businessId);

                                            // Check if the target business exists and has a logged_by value
                                            if ($targetBusiness && $targetBusiness->logged_by) {
                                                $loggedBy = $targetBusiness->logged_by;

                                                // Check if the logged_by value has not been visited yet
                                                if (!in_array($loggedBy, $visitedLoggedBy)) {
                                                    $visitedLoggedBy[] = $loggedBy; // Mark it as visited

                                                    // Fetch all businesses with the same logged_by value
                                                    $businessesWithSameLoggedBy = \App\Business::where('logged_by', $loggedBy)
                                                        ->where('business_type', 2)
                                                        ->get();
                                                }
                                            }
                                        @endphp

                                        @foreach ($businessesWithSameLoggedBy as $relatedBusiness)
                                            <option value="{{ $relatedBusiness->id }}">{{ $relatedBusiness->name }}</option>
                                        @endforeach
                                    @endif
                                @endforeach
                            </select>


                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date" id="basic-datepicker" class="form-control"
                                placeholder="mm-dd-yyyy">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="sales_total" name="amount" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('vendor/shop/transfers/index.Search Item by Name , Category or Description')
                        </p>
                        <div class="col-md-6 form-group">
                            <input onchange="search(this.value)" onkeypress="search(this.value)" type="text"
                                placeholder="@lang('general.Type to search')" class="form-control">
                        </div>

                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('general.Scan Qr Code')
                        </p>
                        <div class="col-md-6 form-group">
                            <input id="qrcode" onchange="searchQr(this.value)" onkeypress="searchQr(this.value)"
                                type="text" placeholder="Scan Qr Code or Bar Code" class="form-control">
                        </div>
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 20%;">@lang('general.Name')</th>
                                        <th>@lang('general.Price')</th>
                                        <th>@lang('vendor/shop/transfers/index.Promo Price')</th>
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
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>@lang('general.Product Name')</th>
                                    <th>@lang('general.Price') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                    <th>@lang('general.Quantity')</th>
                                    <th style="width: 20%;">@lang('general.Total') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody id="sales_body">

                            </tbody>
                        </table>
                    </div>

                </div> <!-- end card-box-->
            </div> <!-- end col -->
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a onclick="clearItems()" href="{{ route('user.shop.sales.index') }}" type="button"
                        class="btn w-sm btn-light waves-effect">@lang('general.Cancel')</a>
                        <button id="deleteAll" type="button" class="btn w-sm btn-danger waves-effect waves-light">
                            @lang('general.Clear All')
                        </button>
                    <button id="submit" type="submit"
                        class="btn w-sm btn-success waves-effect waves-light" onclick="disableSubmitButton()">@lang('general.Check out')</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            deleteAllItems();
            generateSubmissionToken();

            $('#deleteAll').on('click', function() {
                deleteAllItems();
            });
        });

        function generateSubmissionToken() {
            const token = '_' + Math.random().toString(36).substr(2, 9);
            document.getElementById('submission_token').value = token;
        }

        function disableSubmitButton() {
            if (!isFormSubmitted) {
                isFormSubmitted = true;
                const submitButton = document.getElementById('submit');
                submitButton.disabled = true;
                submitButton.innerHTML = 'Processing...';
                submitButton.closest('form').submit();
            }
        }

        if (sessionStorage.getItem('cart') === null) {
            let cart = [];
            sessionStorage.setItem('cart', JSON.stringify(cart));
            sessionStorage.setItem('items', JSON.stringify(cart));
        }
        refresh();

        function clearItems() {
            sessionStorage.setItem('items', JSON.stringify([]));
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

        function deleteAllItems() {
            sessionStorage.setItem('cart', JSON.stringify([]));
            refresh();
        }

        function removeItem(id) {
            cart = JSON.parse(sessionStorage.getItem('cart'));
            let item_index = cart.map((product) => {
                return product.id;
            }).indexOf(`${id}`);
            cart.splice(item_index, 1);
            sessionStorage.setItem('cart', JSON.stringify(cart));
            refresh();
        }

        function refresh() {
            let html = "";
            let total = 0;
            cart = JSON.parse(sessionStorage.getItem('cart'));
            for (let i = 0; i < cart.length; i++) {
                item = cart[i];
                html += "<tr>" +
                    "<td>" + item.name + "</td>" +
                    "<td><input type='number' min=0 step='0.01' value='" + item.price + "' onchange=upDatePrice('" + item.id +
                    "',this.value) class='form-control'></td>" +
                    "<td><input  type='number' max=" + item.max + " value='" + item.quantity +
                    "' onchange=upDateQuantity('" + item.id + "',this.value) class='form-control'></td>" +
                    "<td>" + (item.quantity * item.price) + "</td>" +
                    "<td><button onclick=removeItem('" + item.id +
                    "') type='button' class='btn btn-outline-light action-icon text-red'><span>@php echo __('general.Delete') @endphp</span> <i  class='mdi mdi-trash-can'></i></button>" +
                    "</tr>"

                total += (item.quantity * item.price);
            }
            if ($('#sales_body') === null) {} else {
                $('#sales_body').html(html);
                $('#sales_total').val(total);
                $('#dataV').val(sessionStorage.getItem('cart'));
                if (cart.length == 0 || totalQuantity() == 0) {
                    if (!$('#deleteAll').hasClass('d-none')) {
                        $('#deleteAll').addClass('d-none');
                    }
                    if (!$('#submit').hasClass('d-none')) {
                        $('#submit').addClass('d-none');
                    }
                } else {
                    if ($('#deleteAll').hasClass('d-none')) {
                        $('#deleteAll').removeClass('d-none');
                    }
                    if ($('#submit').hasClass('d-none')) {
                        $('#submit').removeClass('d-none');
                    }
                }
            }
            items = JSON.parse(sessionStorage.getItem('items'));
html = "";
let processedItems = 0;  // Counter to track processed items

for (let i = 0; i < items.length; i++) {
    item = items[i];

    if (!hasItemOnCart(item.id) && item.quantity > 0) {

        calculateAdjustedQuantity(item, function(adjusted_quantity) {
            // Use adjusted_quantity instead of item.quantity
            name = item.name;
            console.dir('item.promotions');
            console.dir(item.promotions);
            html += '<tr>' +
                '<td><img class="rounded-circle mr-3" src="' + item.image + '" width="32" height="32" />' + item.name + '</td>' +
                '<td>' + item.price + '</td>' +
                '<td>' + promos(item) + '</td>' +
                '<td>' + adjusted_quantity + '</td>' +  // Adjusted quantity here
                '<td>' +
                '<span onclick=addToCart("' + item.id + '","' + item.name.replace(/ /g, "&nbsp;") + '","' + item.price + '","","","","' + adjusted_quantity + '","' + promos(item) +
                '") class="btn btn-sm btn-primary rounded-circle">+</span>' +
                '</td>' +
                '</tr>';

            processedItems++;  // Increment counter

            // Check if all items have been processed
            if (processedItems === items.length) {
                // Update the HTML once all items are processed
                if (html === "") {
                    html = "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td></tr>";
                }
                $('#product_body').html(html);
            }
        });
    } else {
        processedItems++;  // Increment counter for items that don't meet the condition

        // Check if all items have been processed
        if (processedItems === items.length) {
            // Update the HTML once all items are processed
            if (html === "") {
                html = "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td></tr>";
            }
            $('#product_body').html(html);
        }
    }
}

        }

        function clearItems() {
            sessionStorage.setItem('cart', JSON.stringify([]));
          
        }
        function calculateAdjustedQuantity(item, callback) {
            $.ajax({
                type: "GET",
                url: "/getProductUnit/" + item.id, // Endpoint to fetch product unit data
                dataType: 'JSON',
                success: function(response) {
                    let adjusted_quantity = item.quantity;
                    if (response.unit) {
                        switch (response.unit.base_unit) {
                            case 'box':
                                adjusted_quantity *= response.unit.box_unit;
                                break;
                            case 'kg':
                                adjusted_quantity *= response.unit.kg_unit;
                                break;
                            case 'pcs':
                                adjusted_quantity *= response.unit.pcs_unit;
                                break;
                        }
                    }
                    callback(adjusted_quantity);
                },
                error: function(error) {
                    console.error("Error fetching product unit data:", error);
                    callback(item.quantity); // Fallback to original quantity if error occurs
                }
            });
        }
        function promos(item) {
            if (item.promotions && item.promotions.length > 0) {
                let promo = item.promotions[0];

                // Check if the promotion has an end date and if it has already passed
                if (promo.end_date && new Date(promo.end_date) < new Date()) {
                    // The promotion has ended, so return the original price
                    return item.price;
                }

                // The promotion is still valid, so apply the discount
                return calculator(item.price, promo);
            } else {
                return item.price;
            }
        }

        function calculator(price, promo) {
            if (promo) {
                if (promo.percentage && Number(promo.percentage) > 0) {
                    return price - (Math.ceil(promo.percentage / 100 * price));
                } else {
                    if (price - promo.amount <= 0)
                        return 0;
                    else
                        return price - promo.amount;
                }
            } else
                return price;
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
                searchString = name;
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

                        if (response.query == searchString) {
                            sessionStorage.setItem('items', JSON.stringify(items));
                            refresh();
                        }
                    },
                    error: function(e) {}
                });
            }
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
                        sessionStorage.setItem('customers', JSON.stringify(items));
                        refreshCustomers();
                    },
                    error: function(e) {}
                });
            }
        }

        function searchQr(name) {
           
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
                        sessionStorage.setItem('items', JSON.stringify(items));
                        let final_price = promos(response.data[0]);
                        refresh();
                        addToCart(response.data[0].id, response.data[0].name, promos(response.data[0]), response.data[0].image, '', '', response.data[0].quantity, final_price);
                        document.getElementById('qrcode').value = '';
                    },
                    error: function(e) {}
                });
            }
        }

        function topProducts() {
            clearItems();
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
                    sessionStorage.setItem('items', JSON.stringify(items));
                    refresh();
                },
                error: function(e) {}
            });
        }
    </script>
@endsection
