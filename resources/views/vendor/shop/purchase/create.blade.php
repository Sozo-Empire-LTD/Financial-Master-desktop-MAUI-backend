@extends('layout.vendor')
@section('section')
    <x-bread stitle="New purchase" route="user.shop.purchase.index" :title="$title" />
    <form onkeydown="return event.key != 'Enter';" method="post" action="{{ route('user.shop.purchase.store') }}" enctype="multipart/form-data">
        <input type="hidden" name="submission_token" id="submission_token">    
        <div class="row">
            @csrf
            <div class="col-xl-5 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row justify-content-lg-between">
                        <input type="hidden" name="data" id="dataV" readonly>
                        <div class="form-group col-lg-4">
                            <label for="phone-number-1" class="col-form-label">@lang('general.Client Name')</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                                placeholder="Default Client">
                        </div>
                        
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date" value="{{ old('date') }}" id="basic-datepicker"
                                class="form-control" placeholder="yyyy-mm-dd">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="purchase_total" name="amount" value="{{ old('amount') }}"
                                class="form-control" readonly>
                        </div>
                        <div class="form-group col-lg-8">
                           
      
                            <input type="file" name="image_receipt" id="image_receipt" class="form-control dropify" data-max-file-size="1M" />

               
                        </div>
                    </div>
                   
                    <div class="row mt-4">
                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('general.Search Item by Name , Category or Description')
                        </p>
                        <div class="col-md-6 form-group">
                            <input onchange="search(this.value)" on onkeypress="search(this.value)" type="text"
                                placeholder="Type to search" class="form-control">
                        </div>
                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('general.Scan Qr Code')
                        </p>
                        <div class="col-md-6 form-group">
                            <input id="qrcode" onchange="searchQr(this.value)" on onkeypress="searchQr(this.value)"
                                type="text" placeholder="Scan Qr Code or Bar Code" class="form-control">
                        </div>
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>@lang('general.Name')</th>
                                        <th>@lang('general.Cost Price')</th>
                                        <th>@lang('general.Sale Price')</th>
                                        <th>@lang('general.Quantity')</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="product_body">
                                    <script>
                                        console.log('#product_body');
                                    </script>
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
                            <h4 class="header-title mb-3">@lang('general.Products to purchase')</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="div1">
                            <table class=" table mb-0">
                                <thead class="thead-dark">
                                    <tr class="trs">
                                        <th class="first-col">@lang('general.Name')</th>
                                        <th class="second-col">@lang('general.Cost Price')</th>
                                        <th class="third-col">@lang('general.Sale Price')</th>
                                        <th>@lang('general.Quantity')</th>
                                        <th>@lang('general.Total') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                        <th>@lang('general.Expires On')</th>
                                        <th style="width: 125px;">@lang('general.Action')</th>

                                    </tr>
                                </thead>
                                <tbody id="purchase_body">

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
                    <a href="{{ route('user.shop.purchase.index') }}" type="button"
                        class="btn w-sm btn-light waves-effect">@lang('general.Cancel')</a>
                    <button id="deleteAll" type="button" class="btn w-sm btn-danger waves-effect waves-light">
                        @lang('general.Clear All')
                    </button>
                    <button id="submit" type="submit"
                        class="btn w-sm btn-success waves-effect waves-light" onclick="disableSubmitButton()">@lang('general.Save')</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
@endsection

@section('script')
    <script>
         searchString = '';
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            deleteAllItems();
            generateSubmissionToken();

            $('#deleteAll').on('click', function() {
                deleteAllItems();
            });
        });
        let cart = [];
        if (sessionStorage.getItem('purchase') === null) {
            sessionStorage.setItem('purchase', JSON.stringify(cart));
        }
        sessionStorage.setItem('items', JSON.stringify(cart));
        refresh();

        function generateSubmissionToken() {
            const token = '_' + Math.random().toString(36).substr(2, 9);
            document.getElementById('submission_token').value = token;
        }

        function disableSubmitButton() {
            if (!isFormSubmitted) {
                isFormSubmitted = true;
                const submitButton = document.getElementById('submit');
               
                submitButton.innerHTML = 'Processing...'; // Optionally change the button text to indicate processing
                submitButton.closest('form').submit(); // Ensure the form is still submitted
            }
        }

        function addToCart(id, name, cost_price, sale_price, image, description, slug, max) {
            if (!hasItemOnCart(id)) {
                var cart = {};
                cart.id = id;
                cart.name = name;
                cart.cost_price = cost_price;
                cart.sale_price = sale_price;
                cart.image = image;
                cart.slug = slug;
                cart.quantity = 1;
                cart.expires_on = null;
                cart.max = max;
                cart.description = description;
                let items = JSON.parse(sessionStorage.getItem('purchase'));
                items.push(cart);
                sessionStorage.setItem('purchase', JSON.stringify(items));
                refresh();
            } else {

            }
        }
        console.log(cart);

        function deleteAllItems() {
            sessionStorage.setItem('purchase', JSON.stringify([]));
            refresh();
        }


        function upDateQuantity(item, input) {
            let items = JSON.parse(sessionStorage.getItem('purchase'));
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
            sessionStorage.setItem('purchase', JSON.stringify(items));
            refresh();
        }


        function upDateQuantityPrice(item, input) {
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            const index = items.findIndex(x => x.id == item);
            console.dir(items)
            if (input <= 0) {
                if (index !== undefined) {
                    items.splice(index, 1);
                }
            } else {
                if (index !== undefined) {
                    items[index].cost_price = input / items[index].quantity;
                }
            }
            sessionStorage.setItem('purchase', JSON.stringify(items));
            refresh();
        }


        function updateExpires(item, input) {
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            const index = items.findIndex(x => x.id == item);
            if (input <= 0) {
                if (index !== undefined) {
                    items.splice(index, 1);
                }
            } else {
                if (index !== undefined) {
                    items[index].expires_on = input;
                }
            }
            sessionStorage.setItem('purchase', JSON.stringify(items));
            refresh();
        }

        function upDatePrice(item, input) {
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            const index = items.findIndex(x => x.id == item);
            if (input == 0) {} else {
                if (index !== undefined) {
                    items[index].cost_price = input;
                }
            }
            sessionStorage.setItem('purchase', JSON.stringify(items));
            refresh();
        }

        function upDateSalePrice(item, input) {
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            const index = items.findIndex(x => x.id == item);
            if (input == 0) {} else {
                if (index !== undefined) {
                    items[index].sale_price = input;
                }
            }
            sessionStorage.setItem('purchase', JSON.stringify(items));
            refresh();
        }

        function removeItem(id) {
            let purchase = JSON.parse(sessionStorage.getItem('purchase'));
            let item_index = cart.map((product) => {
                return product.id
            }).indexOf(`${id}`);
            purchase.splice(item_index, 1)
            sessionStorage.setItem('purchase', JSON.stringify(purchase));
            refresh();

        }

        function refresh() {
            let html = "";
            let total = 0;
            cart = JSON.parse(sessionStorage.getItem('purchase'));
            for (let i = 0; i < cart.length; i++) {
                item = cart[i];
                html += "<tr>" +
                    "<td class='first-col'>" + item.name.replace(/ /g, "&nbsp;") + "</td>" +
                    "<td><input  type='number'  step='.01' min=0 value='" + item.cost_price + "' onchange=upDatePrice('" + item
                    .id + "',this.value) class='form-control second-col'></td>" +
                    @if (\Auth::user()->hasPermissions(get_b(), 'update_sales'))
                        "<td class='third-col'><input type='number' step='.01' min=0 value='" + item.sale_price +
                            "' onchange=upDateSalePrice('" + item.id + "',this.value) class='form-control'></td>" +
                    @else
                        "<td class='third-col'><input type='number' disabled='disabled' step='.01' min=0 value='" + item
                            .sale_price +
                            "' onchange=upDateSalePrice('" + item.id + "',this.value) class='form-control'></td>" +
                    @endif
                "<td><input  type='number' value='" + item.quantity + "' onchange=upDateQuantity('" + item.id +
                    "',this.value) class='form-control'></td>" +
                    "<td><input  type='number'  step='.01' min=1 value='" + item.quantity * item.cost_price +
                    "' onchange=upDateQuantityPrice('" + item.id + "',this.value) class='form-control'></td>" +

                    // "<td>"+( item.quantity * item.price)+"</td>" +
                    "<td><input onchange=updateExpires('" + item.id + "',this.value) type='date' value='" + item
                    .expires_on + "' placeholder='Expires On 01/01/2014' class='form-control' name='expires_on' ></td>" +

                    "<td ><button onclick=removeItem('" + item.id +
                    "') class='btn btn-outline-light text-red'><span>@php echo __('general.Delete') @endphp</span> <i  class='mdi mdi-trash-can'></i></button></td>" +

                    "</tr>"

                total += (item.quantity * item.cost_price);
            }

            $('#purchase_body').html(html);
            $('#purchase_total').val(total);
            $('#dataV').val(sessionStorage.getItem('purchase'));

            if ($('#purchase_body') === null) {} else {
                $('#purchase_body').html(html);
                $('#purchase_total').val(total);
                $('#dataV').val(sessionStorage.getItem('purchase'));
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
            let htmlSearch = "";
                items = JSON.parse(sessionStorage.getItem('items'));
                items.forEach((item, index) => {
                    if (!hasItemOnCart(item.id)) {
                        calculateAdjustedQuantity(item, function(adjusted_quantity) {
                            htmlSearch += '<tr>' +
                                '<td><img class="rounded-circle mr-3" src="' + item.image + '" height="32" />' + item.name + '</td>' +
                                '<td>' + item.cost_price + '</td>' +
                                '<td>' + item.sale_price + '</td>' +
                                '<td>' + adjusted_quantity + '</td>' +
                                '<td>' +
                                '<span onclick=addToCart("' + item.id + '","' + item.name.replace(/ /g, "&nbsp;") + '","' + item.cost_price + '","' + item.sale_price + '","","","","' + item.quantity + '") class="btn btn-sm btn-primary rounded-circle">+</span>' +
                                '</td>' +
                                '</tr>';

                            if (index === items.length - 1 && items.length === 0) {
                                htmlSearch += "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td></tr>";
                            }
                            $('#product_body').html(htmlSearch);
                        });
                    }
                });
                
            if (items.length == 0) {
                html += "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td> </tr>"
            }
            $('#product_body').html(html);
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
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            let exist = false;
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                if (item.id == item_id) {
                    exist = true;
                }
            }
            return exist;
        }

        function totalQuantity() {
            let total = 0;
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                total += item.quantity;
            }
            return total;
        }

        function search(name) {
            if (name != '') {
                searchString = name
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
                        // console.log(response.data);
                        if (response.query == searchString) {
                            sessionStorage.setItem('items', JSON.stringify(items));
                            refresh();
                        }
                    },
                    error: function(e) {
                        console.log(e);
                    }
                });
            }
        }

        $(document).on('click', '#submit', function() {
            // Retrieve the form data
            let formData = {
                '_token': $('input[name="_token"]').val(),
                'cart': cart.sale_price
            };

            $.ajax({
                type: "POST",
                url: "#",
                dataType: 'JSON',
                data: formData,
                success: function(response) {
                    // Handle the response from the controller
                    console.log(response);
                },
                error: function(e) {
                    console.log(e);
                }
            });

        });

        function searchQr(name) {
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
                        // console.log(response.data[0]);
                        // console.log('response.data');
                        sessionStorage.setItem('items', JSON.stringify(items));
                        refresh();
                        addToCart(response.data[0].id, response.data[0].name, response.data[0].cost_price, response.data[0].sale_price, response.data[0].image, '', '', response.data[0].quantity)
                        document.getElementById('qrcode').value = ''
                    },
                    error: function(e) {
                        console.log(e);
                    }
                });
            }
        }
    </script>
@endsection
