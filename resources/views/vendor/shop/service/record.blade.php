@extends('layout.vendor')
@section('section')
    <x-bread stitle="New Service" route="user.shop.services.index" :title="$title" />
    <form onkeydown="return event.key != 'Enter';" method="post" action="{{ route('services.recordserv')  }}">
        <input type="hidden" name="submission_token" id="submission_token">    
        <div class="row">
            @csrf
            <div class="col-xl-5 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row justify-content-ld-between">
                        <input type="hidden" name="data" id="dataV" readonly>
                        <input type="hidden" name="customer" id="dataC" readonly>
                        <div class="form-group col-lg-4">
                            <label for="given" class="col-form-label">@lang('general.Amount Given')</label>
                            <input id="given" value= 0 type="text" oninput="calculateBalance()" class="form-control" placeholder="@lang('general.Amount Given')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="balance" class="col-form-label">@lang('general.Change')</label>
                            <input id="balance"  readonly type="text" class="form-control" placeholder="@lang('general.Balance')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="phone-number-1" class="col-form-label">@lang('general.Client Name')</label>
                            <input id="customer-name" type="text" oninput="searchCustomer(this.value)" name="name" class="form-control" placeholder="@lang('general.Default Client')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date" value="{{ old('date') }}" id="basic-datepicker" class="form-control" placeholder="mm-dd-yyyy">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="service_total" name="amount" class="form-control" readonly oninput="calculateBalance()">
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
                            <input oninput="search(this.value)" type="text" placeholder="@lang('general.Type to search')" class="form-control">
                        </div>

                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('general.Scan Qr Code')
                        </p>
                        <div class="col-md-6 form-group">
                            <input id="qrcode" oninput="searchQr(this.value)" type="text" placeholder="@lang('general.Scan Qr Code or Bar Code')" class="form-control">
                        </div>
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 40%;">@lang('general.Name')</th>
                                        <th>@lang('general.Description')</th>

                                        <th>@lang('general.Select Service')</th>
                                        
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
                            <h4 class="header-title mb-3">@lang('general.Services')</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="div1">
                            <table class=" mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="first-col" style="width: 15%;">@lang('general.Service Name')</th>
                                        <th class="first-col" style="width: 15%;">@lang('general.Service Plan')</th>
                                        <th style="width: 15%;">@lang('general.Duration')</th>
                                        <th style="width: 15%;">@lang('general.Location')</th>
                                        <th class="second-col">@lang('general.Service Price') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                        <!-- <th>@lang('general.Quantity')</th> -->
                                        <!-- <th>@lang('general.Total') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th> -->
                                        <th style="width: 15%;">@lang('general.Start')</th>
                                        <th style="width: 15%;">@lang('general.End')</th>
                                        <th>@lang('general.Action')</th>
                                    </tr>
                                </thead>
                                <tbody id="service_body">
                                    {{-- <script>
                                        console.log('#service_body');
                                    </script> --}}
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
                    <a onclick="clearItems()" href="{{ route('user.shop.services.index') }}" type="button" class="btn w-sm btn-light waves-effect">@lang('general.Cancel')</a>
                    <button id="deleteAll" type="button" class="btn w-sm btn-danger waves-effect waves-light">@lang('general.Clear All')</button>
                    <button id="submit" type="submit" class="btn w-sm btn-success waves-effect waves-light" onclick="disableSubmitButton()">@lang('general.Check out')</button>
                    
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
    @if ($service)
        <div class="d-none">
            <div id="print" class="table-responsive print-content">
                <div style="font-size: 70px; font-weight: bold; font-family: monospace; ">
                    ============================
                </div>
                <table style="font-size: 70px; font-family: monospace; " class="table table-bordered table-centered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>@lang('general.Product')</th>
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
                        @foreach ($services_item as $k => $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td style="font-size: 70px; font-family: monospace; ">{{ $item->quantity }} </td>
                                <td style="font-size: 70px; font-family: monospace; ">
                                    @php
                                        $total += floatval($item->price) ;
                                    @endphp
                                    {{ App\Helpers\CurrencyConverter::convert($item->price) }}
                                </td>
                                <td style="font-size: 70px; font-family: monospace; ">
                                    {{ App\Helpers\CurrencyConverter::convert(floatval($item->price )) }}
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4">----------------------------</td>
                        </tr>
                        <tr>
                            <th>@lang('general.Total')</th>
                            <th></th>
                            <th style="font-size: 70px; font-family: monospace; " colspan="2">{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ $total }}
                            </th>
                        </tr>
                        <tr>
                            <th style="font-size: 70px; font-family: monospace; " colspan="4">
                                ============================</th>
                        </tr>
                        <!-- @if ($service->debt != null)
                            <tr>
                                <th>@lang('general.Amount Payed')</th>
                                <th></th>
                                <th></th>
                                <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ App\Helpers\CurrencyConverter::convert($service->debt->paid) }}</th>
                            </tr>
                        @endif
                        @if ($service->debt != null && $service->debt->company != null)
                            <tr>
                                <th>@lang('general.Insurance')</th>
                                <th></th>
                                <th></th>
                                <th>{{ $service->debt->customer->percentage }}%</th>
                            </tr>
                        @elseif($service->debt != null && $service->debt->company == null)
                            <tr>
                                <th>@lang('general.Debt')</th>
                                <th></th>
                                <th></th>
                                <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} - {{ App\Helpers\CurrencyConverter::convert($total - $sale->debt->paid) }}</th>
                            </tr>
                        @endif -->
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection

@section('script')
    <script>
        $(document).on('change', '.durations-dropdown', function() {
            syncDropdowns($(this).closest('tr').data('id'), this);
        });

        topProducts();
        searchString = '';
        var searchValue = null;
        var $service = {!! json_encode($service) !!};
        var gCustomer = null;
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            deleteAllItems();
            generateSubmissionToken();

            sessionStorage.removeItem('amountGiven');
            sessionStorage.removeItem('balance');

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
                submitButton.innerHTML = 'Processing...'; // Optionally change the button text to indicate processing
                submitButton.closest('form').submit(); // Ensure the form is still submitted
            }
        }
        
        if (sessionStorage.getItem('cart') === null) {
            let cart = [];
            sessionStorage.setItem('cart', JSON.stringify(cart));
            sessionStorage.setItem('items', JSON.stringify(cart));
        }
        let customers = [];
        sessionStorage.setItem('customers', JSON.stringify(customers));
        if ($service != null) {
            sessionStorage.setItem('cart', JSON.stringify([]));
            print();
        }
        refresh();
        refreshCustomers();

        function clearItems() {
            sessionStorage.setItem('items', JSON.stringify([]));
        }

        function calculateBalance() {
            let amountGiven = parseFloat($('#given').val());
            let total = parseFloat($('#service_total').val());
            let balance = amountGiven - total;

            // If balance is NaN, set it to 0
            if (isNaN(balance)) {
                balance = 0;
            }

            $('#balance').val(balance);

            // Store amount given and balance in session storage
            sessionStorage.setItem('amountGiven', amountGiven);
            sessionStorage.setItem('balance', balance);
        }

        function print() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            var amountGiven = sessionStorage.getItem('amountGiven') || 0;
            var balance = sessionStorage.getItem('balance') || 0;

            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/xeus.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            if ($service != null) {
                w.document.write('<div class="clearfix">' +
                    '  <div class="float-left">' +
                    '  </div>' +
                    '  <div class="float-right">' +
                    '  </div>' +
                    '</div>' +
                    '<div style="font-size: 60px; font-family: monospace;"  class="row">' +
                    '  <div class="col-md-8">' +
                    '    <div class="mt-3">' +
                    '      <p><b>{{ \App\Business::find(get_b())->name }}</b></p>' +
                    '      <p><b>Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                    '      <p><b>Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                    '      <p><b>Date: {{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p>' +
                    '    </div>' +
                    '  </div><!-- end col -->' +
                    '  <div class="col-md-4">' +
                    '    <div class="mt-3">' +
                    '    </div>' +
                    '  </div><!-- end col -->' +
                    '  <div class="col-md-4">' +
                    '  </div><!-- end col -->' +
                    '</div>' +
                    '<div class="row">' +
                    '  <div style="font-size: 60px; font-family: monospace;" class="col-md-8">' +
                    '    <div class="mt-3">' +
                    '      <p><b>Client: ' + $service.client_name + '</b></p>' +
                    '      <p><b>Agent: {{ \Illuminate\Support\Facades\Auth::user()->first_name }} {{ \Illuminate\Support\Facades\Auth::user()->last_name }}</b></p>' +
                    '    </div>' +
                    '  </div><!-- end col -->' +
                    '  <div class="col-md-4">' +
                    '    <div class="mt-3">' +
                    '    </div>' +
                    '  </div><!-- end col -->' +
                    '  <div class="col-md-4">' +
                    '  </div><!-- end col -->' +
                    '</div>');
            }
            w.document.write(printContents);
            w.document.write('<div style="font-size: 60px; font-family: monospace; margin-top: 20px;">' +
                '  <p><b>Amount Given: </b>' + amountGiven + '</p>' +
                '  <p><b>Change: </b>' + balance + '</p>' +
                '</div>');
            w.document.write(copyrightText);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }
        function addToCart(id, name, image, description, slug, servicePlans) {
            console.log('Adding to cart:', id, name, servicePlans);
            
            if (!hasItemOnCart(id)) {
                // Select a default plan or allow user selection; this can be adjusted based on your requirement
                const selectedPlan = servicePlans[0]; // Use the first plan as the default

                var cart = {
                    id: id,
                    name: name,
                    selectedPlanId: selectedPlan.id, // Store the selected plan ID
                    planDetails: servicePlans, // Store all plan details
                    price: selectedPlan.price,
                    duration: selectedPlan.duration,
                    location: selectedPlan.location,
                    image: image,
                    slug: slug,
                    quantity: 1,
                };

                // Add the item to the cart
                let items = JSON.parse(sessionStorage.getItem('cart')) || [];
                items.push(cart);
                sessionStorage.setItem('cart', JSON.stringify(items));
                refresh();
            }
        }


        function handleAddToCart(element) {
            const id = element.getAttribute('data-id');
            const name = element.getAttribute('data-name');
            const image = element.getAttribute('data-image');
            const description = element.getAttribute('data-description');
            const slug = element.getAttribute('data-slug');
            const servicePlans = JSON.parse(element.getAttribute('data-plans'));

            addToCart(id, name, image, description, slug, servicePlans);
        }





        function setCustomer(item) {
            let id = item.id;
            let name = item.name;
            let percentage = item.percentage;
            let customer = {};
            customer.id = id;
            customer.name = name;
            customer.percentage = percentage;

            gCustomer = JSON.stringify(customer);
            $('#dataC').val(gCustomer);
            sessionStorage.setItem('customers', JSON.stringify([]));
            $("#customer-name").val(customer.name);
            refresh();
            refreshCustomers();
        }

        // function checkPromo()

        function upDateQuantity(item, input) {
            let items = JSON.parse(sessionStorage.getItem('cart'));
            const index = items.findIndex(x => x.id == item);
            var isStockBorrowAllowed = {!! a_borrow() ? 'true' : 'false' !!};
            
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

        function generateDropdownOptions(items) {
            return items.map(item => `<option value="${item.trim()}">${item.trim()}</option>`).join('');
        }


        function refresh() {

            let html = "";
            let total = 0;
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

            // Update cart items
            for (let item of cart) {
                // Generate HTML for the row
                html += `<tr data-id="${item.id}">` +
                        `<td class='first-col'>${item.name}</td>` + // Service name
                        `<td class='first-col'>` + // Dropdown for plan names
                            `<select onchange="updatePlanDetails('${item.id}', this.value)">` +
                                item.planDetails.map(plan => 
                                    `<option value="${plan.id}" ${plan.id === item.selectedPlanId ? 'selected' : ''}>${plan.name}</option>`
                                ).join('') +
                            `</select>` +
                        `</td>` +
                        `<td class='first-col'>${item.duration}</td>` + // Duration
                        `<td class='first-col'>${item.location}</td>` + // Location
                         `<td class='second-col'>${item.price}</td>` + // Price
                        `<td class='first-col'>` + // Start Date
                            `<input type='datetime-local' value='${item.startDate}' onchange='updateDate("${item.id}", "start", this.value)' class='form-control' />` +
                        `</td>` +
                        `<td class='first-col'>` + // End Date
                            `<input type='datetime-local' value='${item.endDate}' onchange='updateDate("${item.id}", "end", this.value)' class='form-control' />` +
                        `</td>` +
                       
                        `<td><button onclick=removeItem("${item.id}") type='button' class='btn btn-outline-light action-icon text-red'>
                            <span>@php echo __('general.Delete') @endphp</span> 
                            <i class='mdi mdi-trash-can'></i>
                        </button></td>` +
                    `</tr>`;

                    // Add the price to the total
                    total += Number(item.price);
            }


            // Update the total value in the DOM (make sure you have a total field)
            $('#service_total').val(total);

            let customer = JSON.parse(gCustomer);
            if (customer != null && customer.percentage != 'null') {
                total_removed = Math.floor(Number(customer.percentage) / 100 * total);
                payed = total - total_removed;
                $('#total_removed').val(total_removed);
                $('#payed').val(payed);
                $('#totalall').show();
            }

            if ($('#service_body') !== null) {
                $('#service_body').html(html);
                $('#service_total').val(total);
                $('#dataV').val(sessionStorage.getItem('cart'));
                calculateBalance(); // Recalculate balance after refreshing total

                if (cart.length == 0 || totalQuantity() == 0) {
                    $('#deleteAll').addClass('d-none');
                    $('#submit').addClass('d-none');
                } else {
                    $('#deleteAll').removeClass('d-none');
                    $('#submit').removeClass('d-none');
                }
            }
            // Update product search items
            let items = JSON.parse(sessionStorage.getItem('items')) || [];
            let htmlSearch = "";

            // Create a list of Promises
            let promises = items.map(item => {
                if (!hasItemOnCart(item.id)) {
                    return calculateAdjustedQuantity(item).then(adjusted_quantity => {
                        let servicePlansString = item.service_plans.map(plan => plan.name).join(", "); // Join names with a comma

                        htmlSearch += `
                            <tr>
                                <td>${item.name}</td>
                                <td>${servicePlansString}</td>
                                <td>
                                    <span class="btn btn-sm btn-primary rounded-circle"
                                        style="margin-left: 20%"
                                        data-id="${item.id}" 
                                        data-name="${item.name.replace(/ /g, "&nbsp;")}"
                                        data-image="${item.image}"
                                        data-description="${item.description}"
                                        data-slug="${item.slug}"
                                        data-plans='${JSON.stringify(item.service_plans)}'
                                        onclick="handleAddToCart(this)">+</span>
                                </td>
                            </tr>`;
                    });
                }
            });

            // Wait for all Promises to resolve
            Promise.all(promises).then(() => {
                if (items.length == 0) {
                    htmlSearch += "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td> </tr>";
                }
                $('#product_body').html(htmlSearch);
            });
        }




        function calculateAdjustedQuantity(item) {
            return new Promise((resolve, reject) => {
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
                        resolve(adjusted_quantity);
                    },
                    error: function(error) {
                        console.error("Error fetching product unit data:", error);
                        resolve(item.quantity); // Fallback to original quantity if error occurs
                    }
                });
            });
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
                    "</tr>";
            }
            $('#customers').html(html);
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
            } else {
                return price;
            }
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

        function updatePlanDetails(itemId, selectedPlanId) {
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
            const item = cart.find(i => i.id == itemId);
            const selectedPlan = item.planDetails.find(plan => plan.id == selectedPlanId);

            if (item && selectedPlan) {
                // Update the item details with the selected plan's data
                item.planname = selectedPlan.name;
                item.price = selectedPlan.price;
                item.duration = selectedPlan.duration;
                item.location = selectedPlan.location;
                item.selectedPlanId = selectedPlanId; // Track the selected plan ID
                
                sessionStorage.setItem('cart', JSON.stringify(cart)); // Save updated cart
                refresh(); // Refresh the cart display
            }
        }
        function populateFormData() {
            const cartItems = JSON.parse(sessionStorage.getItem('cart')) || [];
            const cartData = cartItems.map(item => ({
                id: item.id,
                selectedPlan: item.selectedPlan, // The ID of the selected plan
                startDate: item.startDate, // Start date from cart
                endDate: item.endDate, // End date from cart
                price: item.price, // Include the price from the selected plan
                location: item.location, // Location from the selected plan
                duration: item.duration, // Duration from the selected plan
            }));

            // Update the hidden input fields
            document.getElementById('dataV').value = JSON.stringify(cartData);
            
            // If you have customer data to set
            const customerData = getCustomerData(); // You need to implement this to retrieve customer data
            document.getElementById('dataC').value = JSON.stringify(customerData);
        }




        function updateDate(itemId, type, value) {
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
            const item = cart.find(i => i.id == itemId);

            if (item) {
                if (type === "start") {
                    item.startDate = value; // Update start date
                } else if (type === "end") {
                    item.endDate = value; // Update end date
                }
                
                sessionStorage.setItem('cart', JSON.stringify(cart)); // Save updated cart
                refresh(); // Refresh the cart display
            }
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
            clearItems();
            if (name != '') {
                searchString = name;
                searchValue = $.ajax({
                    type: "GET",
                    url: "{{ route('search.services') }}",
                    dataType: 'JSON',
                    data: {
                        'param': name
                    },
                    success: function(response) {
                        let html = "";
                        items = response.data;

                        if (response.query == searchString) {
                            sessionStorage.setItem('items', JSON.stringify(items));
                            refresh();  // Call function to update UI with items

                            // Assuming you want to log the service plans in the console for testing
                            items.forEach(item => {
                                console.log('Service:', item.name);
                                item.service_plans.forEach(plan => {
                                    console.log('Plan:', plan.name, 'Price:', plan.price, 'Duration:', plan.duration);
                                });
                            });
                        }
                    },
                    error: function(e) {
                        console.error(e);
                    }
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
            clearItems();
            if (name != '') {
                $.ajax({
                    type: "GET",
                    url: "{{ route('search.services') }}",
                    dataType: 'JSON',
                    data: {
                        'param': name,
                        'type': 'qr'
                    },
                    success: function(response) {
                        let html = "";
                        items = response.data;

                        if (items.length > 0) {
                            sessionStorage.setItem('items', JSON.stringify(items));

                            // Assuming you want to use the first service from the result
                            let service = items[0];
                            let final_price = promos(service); // Process promotions or other price adjustments
                            
                            refresh();  // Call function to update UI with new service data

                            // If you want to use the service plan prices for the cart, find the first plan
                            if (service.service_plans.length > 0) {
                                let selectedPlan = service.service_plans[0];  // Adjust as needed (e.g., choose a specific plan)
                                addToCart(id, name, image, description, slug, servicePlans);
                            } else {
                                console.warn('No service plans available for this service.');
                            }

                            // Clear the QR code input
                            document.getElementById('qrcode').value = '';
                        } else {
                            console.warn('No services found for the given QR code.');
                        }
                    },
                    error: function(e) {
                        console.error('Error fetching service:', e);
                    }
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
