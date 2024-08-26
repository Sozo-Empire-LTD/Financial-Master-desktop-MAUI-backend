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
            @php
                // Fetch the product unit
                $unit = $product->product->unit;
                
                // Initialize adjusted quantity
                $adjusted_quantity = $product->quantity;
                
                // Apply unit conversion based on base_unit
                switch ($unit->base_unit) {
                    case 'box':
                        $adjusted_quantity *= $unit->box_unit;
                        break;
                    case 'kg':
                        $adjusted_quantity *= $unit->kg_unit;
                        break;
                    case 'pcs':
                        $adjusted_quantity *= $unit->pcs_unit;
                        break;
                }
            @endphp
            
            addToCart('{{ $product->product->id }}',
                '{{ $product->product->name }}',
                '{{ App\Helpers\CurrencyConverter::convert($product->price) }}',
                '',
                '',
                '{{ $product->product->slug }}',
                '{{$product->product->C_quantity()}}',
                '{{ $adjusted_quantity }}');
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
                refresh(); // Refresh the cart and product list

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
            let cart = JSON.parse(sessionStorage.getItem('cart'));
            let items = JSON.parse(sessionStorage.getItem('items'));
            let total = 0;
            let cartHtml = "";
            let productHtml = [];

            // Update the sales body (cart items)
            cart.forEach(item => {
                maxit = item.max + item.quantity;
                cartHtml += `<tr>
                                <td class='first-col'>${item.name}</td>
                                <td><input type='number' step='.01' value='${item.price}' onchange="upDatePrice('${item.id}', this.value)" class='form-control'></td>
                                <td><input type='number' max="${maxit}" value='${item.quantity}' onchange="upDateQuantity('${item.id}', this.value)" class='form-control'></td>
                                <td>${(item.quantity * item.price).toFixed(2)}</td>
                            </tr>`;
                total += item.quantity * item.price;
            });

            $('#sales_body').html(cartHtml);
            $('#sales_total').val(total.toFixed(2));
            $('#dataV').val(sessionStorage.getItem('cart'));

            // Show or hide submit button
            if (cart.length === 0 || totalQuantity() === 0) {
                $('#submit').addClass('d-none');
            } else {
                $('#submit').removeClass('d-none');
            }

            // Update the product body (search results)
            let promises = items.map(item => {
                return new Promise((resolve) => {
                    if (!hasItemOnCart(item.id) && item.quantity > 0) {
                        calculateAdjustedQuantity(item, (adjusted_quantity) => {
                            let rowHtml = `<tr>
                                            <td><img class="rounded-circle mr-3" src="${item.image}" height="32" />${item.name}</td>
                                            <td>${item.price}</td>
                                            <td>${adjusted_quantity}</td>
                                            <td><span onclick="addToCart('${item.id}', '${item.name.replace(/ /g, "&nbsp;")}', '${item.price}', '', '', '', '${adjusted_quantity}')" class="btn btn-sm btn-primary rounded-circle">+</span></td>
                                        </tr>`;
                            resolve(rowHtml);
                        });
                    } else {
                        resolve(null);
                    }
                });
            });

                // Once all promises are resolved, update the DOM
                Promise.all(promises).then((rows) => {
                    productHtml = rows.filter(row => row !== null);
                    if (productHtml.length === 0) {
                        productHtml.push("<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td></tr>");
                    }
                    $('#product_body').html(productHtml.join(''));

                    // Update the product body (search results)
                    let promises = items.map(item => {
                        return new Promise((resolve) => {
                            if (!hasItemOnCart(item.id) && item.quantity > 0) {
                                calculateAdjustedQuantity(item, (adjusted_quantity) => {
                                    let rowHtml = `<tr>
                                                    <td><img class="rounded-circle mr-3" src="${item.image}" height="32" />${item.name}</td>
                                                    <td>${item.price}</td>
                                                    <td>${adjusted_quantity}</td>
                                                    <td><span onclick="addToCart('${item.id}', '${item.name.replace(/ /g, "&nbsp;")}', '${item.price}', '', '', '', '${adjusted_quantity}', 1)" class="btn btn-sm btn-primary rounded-circle">+</span></td>
                                                </tr>`;
                                    resolve(rowHtml);
                                });
                            } else {
                                resolve(null);
                            }
                        });
                    });

                    // Once all promises are resolved, update the DOM
                    Promise.all(promises).then((rows) => {
                        productHtml = rows.filter(row => row !== null);
                        if (productHtml.length === 0) {
                            productHtml.push("<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td></tr>");
                        }
                        $('#product_body').html(productHtml.join(''));
                    });
                });

        }

        function clearItems() {
            sessionStorage.setItem('cart', JSON.stringify([]));
            refresh();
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


        function hasItemOnCart(item_id) {
            let items = JSON.parse(sessionStorage.getItem('cart'));
            return items.some(item => item.id == item_id);  // Use some() for a more concise check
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
    if (name !== '') {
        $.ajax({
            type: "GET",
            url: "{{ route('search.product') }}",
            dataType: 'JSON',
            data: { 'param': name },
            success: function(response) {
                sessionStorage.setItem('items', JSON.stringify(response.data));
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
