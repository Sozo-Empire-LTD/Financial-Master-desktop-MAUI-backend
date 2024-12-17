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
                            <label for="phone-number-1" class="col-form-label">@lang('general.Client Name')</label>
                            <input id="customer-name" type="text" oninput="searchCustomer(this.value)" name="name" class="form-control" placeholder="@lang('general.Default Client')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="phone-number-1" class="col-form-label">@lang('general.Client Email')</label>
                            <input id="customer-email" type="email"  name="clientEmail" class="form-control" >
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date" value="{{ old('date') }}" id="basic-datepicker" class="form-control" placeholder="mm-dd-yyyy">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Discount')</label>
                            <input type="number" id="service_discount" name="discount" class="form-control" step=".01" min="0" onchange="applyDiscount()" />
                        </div>

                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="service_total_discounted" name="amount" class="form-control" readonly >
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="payment-status" class="col-form-label">@lang('general.Status')</label>
                            <select id="payment-status" name="paymentStatus" class="form-control" onchange="togglePaymentMethod()">
                                <option value="Paid" selected>Paid</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>

                        <div id="payment-method-group" class="form-group col-lg-4" style="display: none;">
                            <label for="payment-method" class="col-form-label">@lang('general.Payment Method')</label>
                            <select id="payment-method" name="paymentMethod" class="form-control">
                                <option value="Cash" selected>Cash</option>
                                <option value="E-Transfer">E-Transfer</option>
                                <option value="Cheque">Cheque</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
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
                                        <th style="width: 15%;">@lang('general.Duration Unit')</th>
                                        <th style="width: 15%;">@lang('general.Location')</th>
                                        <th class="second-col">@lang('general.Service Price') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                        <!-- <th>@lang('general.Quantity')</th> -->
                                        <!-- <th>@lang('general.Total') ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th> -->
                                        <th style="width: 15%;">@lang('general.Start')</th>
                                        <!-- <th style="width: 15%;">@lang('general.End')</th> -->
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
                <div style="font-size: 40px; font-weight: bold; font-family: monospace; ">
                =========================================================
                </div>
                <table style="font-size: 40px; font-family: monospace; " class="table table-bordered table-centered mb-0">
                    <thead class="thead-light">
                        <tr style="width:80%;">
                            <th>@lang('general.Service Name')</th>
                            <th>@lang('general.Plan')</th>
                            <th>@lang('general.Location')</th>
                            <th>@lang('general.Duration')</th>
                            <th>@lang('general.Start')</th>
                            <th>@lang('general.End')</th>
                            <th>@lang('general.Total')</th>
                        </tr>
                        <tr>
                            <th colspan="7">---------------------------------------------------------</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = 0;
                        @endphp
                        @foreach ($services_item as $k => $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td style="font-size: 40px; font-family: monospace; ">
                                    {{ $item->planname }} {{-- Display the selected service plan --}}
                                </td>
                                <td style="font-size: 40px; font-family: monospace; ">
                                    {{ $item->location }} 
                                </td>
                                <td style="font-size: 40px; font-family: monospace; ">
                                    {{ $item->duration }} 
                                </td>
                                <td style="font-size: 25px; font-family: monospace;">
                                    {{ \Carbon\Carbon::parse($item->startDate)->format('d-m-Y') }}
                                    <br/>
                                    {{ \Carbon\Carbon::parse($item->startDate)->format('H:i') }} 
                                </td>
                                <td style="font-size: 25px; font-family: monospace;">
                                    {{ \Carbon\Carbon::parse($item->endDate)->format('d-m-Y') }}
                                    <br/>
                                    {{ \Carbon\Carbon::parse($item->endDate)->format('H:i') }}
                                </td>


                                <td style="font-size: 40px; font-family: monospace; ">
                                    @php
                                        $total += floatval($item->price);
                                    @endphp
                                    {{ App\Helpers\CurrencyConverter::convert($item->price) }} {{-- Price from the selected plan --}}
                                </td>
                            
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="7">---------------------------------------------------------</td>
                        </tr>
                        <tr>
                        <th  colspan="6">@lang('general.Discount')</th>
                        
                        
                        <th style="font-size: 40px; font-family: monospace; " colspan="2">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ ($service->sale_discount) }}
                        </tr>
                        <tr>
                        <th  colspan="6">@lang('general.Total')</th>
                    
                    
                        <th style="font-size: 40px; font-family: monospace; " colspan="2">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ ($total - $service->sale_discount) }}
                        </th>
                        </tr>
                        <tr>
                            <th style="font-size: 40px; font-family: monospace; " colspan="7">
                                =========================================================
                            </th>
                        </tr>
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
        document.addEventListener("DOMContentLoaded", togglePaymentMethod);
        

        topProducts();
        searchString = '';
        var searchValue = null;
        var $service = {!! json_encode($service) !!};
        var gCustomer = null;
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            deleteAllItems();
            generateSubmissionToken();

          

            $('#deleteAll').on('click', function() {
                deleteAllItems();
            });
        });

        function togglePaymentMethod() {
            const paymentStatus = document.getElementById("payment-status").value;
            const paymentMethodGroup = document.getElementById("payment-method-group");
            
            // Show payment method selection only if "Paid" is selected
            paymentMethodGroup.style.display = paymentStatus === "Paid" ? "block" : "none";
        }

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

        function print() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 40px; text-align: center;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';


            
         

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
                    '<div style="font-size: 50px; font-family: monospace;"  class="row">' +
                    '  <div class="col-md-8" style="text-align: center;>' +
                    '    <div class="mt-3">' +
                    '      <p><b>{{ \App\Business::find(get_b())->name }}</b></p>' +
                    '      <p><b>{{ \App\Business::find(get_b())->address }}</b></p>' +
                    '      <p><b> {{ \App\Business::find(get_b())->phone }}</b></p>' +
                    '      <p><b>{{ \Illuminate\Support\Carbon::now()->toDayDateTimeString() }}</b></p><br/><br/>' +
                    '      <p style="font-size: 50px; font-family: monospace;" ><b><u>Service Receipt</u></b></p>' +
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
                    '  <div style="font-size: 50px; font-family: monospace;" class="col-md-8">' +
                    '    <div class="mt-3">' +
                    '      <p><b>Client: ' + $service.client_name + '</b></p>' +
                    '      <p><b>Email: ' + $service.client_email + '</b></p>' +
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
          
            w.document.write(copyrightText);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }

        function addToCart(id, name, image, description, slug, servicePlans, locationz) {
            console.log('Adding to cart:', id, name, servicePlans);
            
            if (!hasItemOnCart(id)) {
                // Check if servicePlans is not empty
                if (servicePlans.length === 0) {
                    console.warn('No service plans available to add to cart.');
                    return; // Early exit if no plans are available
                }

                // Select the first plan as the default
                const selectedPlan = servicePlans[0];
                const locationArray = locationz.split(',').map(location => location.trim());
                const firstLocation = locationArray.length > 0 ? locationArray[0] : ''; // Set to empty string if no locations

                const cartItem = {
                    id: id,
                    name: name,
                    selectedPlanId: selectedPlan.id, // Store the selected plan ID
                    planDetails: servicePlans, // Store all plan details
                    price: selectedPlan.price,
                    duration: selectedPlan.duration,
                    location: firstLocation,
                    locations : locationz,
                    image: image,
                    slug: slug,
                    quantity: 1,
                };

                // Add the item to the cart
                let items = JSON.parse(sessionStorage.getItem('cart')) || [];
                items.push(cartItem);
                sessionStorage.setItem('cart', JSON.stringify(items));

                 // Split the locationz string into an array
                 // Split and trim whitespace

                // Call updateLocation with the first location from the locationArray
               

                // Optionally call updatePlanDetails if needed
                updatePlanDetails(id, selectedPlan.id); // Uncomment if needed
                refresh(); // Refresh cart view
            } else {
                console.log('Item is already in the cart');
            }
        }


        function handleAddToCart(element) {
            const id = element.getAttribute('data-id');
            const name = element.getAttribute('data-name');
            const image = element.getAttribute('data-image');
            const description = element.getAttribute('data-description');
            const slug = element.getAttribute('data-slug');
            const servicePlans = JSON.parse(element.getAttribute('data-plans'));
            const locationz = JSON.parse(element.getAttribute('data-locations'));

            addToCart(id, name, image, description, slug, servicePlans, locationz);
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

        var userHasPermission = @json(\Auth::user()->hasPermissionTo(get_b(), 'update_sales'));
        function refresh() {

            let html = "";
            let total = 0;
            let sale_discount = parseFloat(document.getElementById('service_discount').value) || 0;
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

            const durationOptions = ['Minutely', 'Hourly', 'Daily', 'Monthly', 'Yearly'];
           

            // Update cart items
            for (let item of cart) {
                // Generate HTML for the row
                const locationsArray = item.locations.split(',').map(location => location.trim());
                html += `<tr data-id="${item.id}">` +
                        `<td class='first-col'>${item.name}</td>` + // Service name
                        
                        `<td class='first-col'>` + 
                            `<select onchange="updatePlanDetails('${item.id}', this.value)" class='form-control'>` +
                                item.planDetails.map(plan => 
                                    `<option value="${plan.id}" ${plan.id === item.selectedPlanId ? 'selected' : ''}>${plan.name}</option>`
                                ).join('') +
                            `</select>` +
                        `</td>`+
                        `<td class='first-col' style='display: none;'>${item.selectedPlanId}</td>` + 
                       `<td class='first-col'>` + 
                            `<select onchange="updateDuration('${item.id}', this.value)" class='form-control'>` +
                                durationOptions.map(duration => 
                                    `<option value="${duration}" ${duration === item.duration ? 'selected' : 'Minutely'}>${duration}</option>`
                                ).join('') +
                            `</select>` +
                        `</td>` +

                                        // Duration value input
                       `<td class='second-col'>` +
                            `<input type='number' value='${item.duration_value || 1}' min='1' onchange='updateDurationValue("${item.id}", this.value)' class='form-control' />` +
                        `</td>` +

                        // `<td class='first-col'>${item.location}</td>` + // Location
                        `<td class='first-col'>` +
                            `<select onchange="updateLocation('${item.id}', this.value)" class='form-control'>` +
                                locationsArray.map((location, index) => 
                                    `<option value="${location}" ${location === item.location ? 'selected' : ''}>${location}</option>`
                                ).join('') +
                            `</select>` +
                        `</td>`+


                        `<td class='second-col'>` + 
                            (userHasPermission ? 
                                `<input type='number' value='${item.price}' onchange='updatePrice("${item.id}", this.value)' class='form-control' />` : 
                                `${item.price}`
                            ) + 
                        `</td>` +
                        `<td class='first-col'>` + // Start Date
                            `<input type='datetime-local' value='${item.startDate}' onchange='updateDate("${item.id}", "start", this.value)' class='form-control' />` +
                        `</td>` +
                        // `<td class='first-col'>` + // End Date
                        //     `<input type='datetime-local' value='${item.endDate}' onchange='updateDate("${item.id}", "end", this.value)' class='form-control' />` +
                        // `</td>` +
                       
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

             // Apply discount
            let totalAfterDiscount = total - sale_discount;
            $('#service_total_discounted').val(totalAfterDiscount >= 0 ? totalAfterDiscount : 0); // Ensure non-negative total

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
                                        data-locations='${JSON.stringify(item.locations)}'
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

        function applyDiscount() {
            refresh(); // Trigger refresh when the discount changes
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

            if (item) {
                const selectedPlan = item.planDetails.find(plan => plan.id == selectedPlanId);

                if (selectedPlan) {
                    // Update the item details with the selected plan's data
                    item.planname = selectedPlan.name;
                    item.price = selectedPlan.price;
                    
                   
                    item.selectedPlanId = selectedPlanId; // Track the selected plan ID
                    
                    // Save the updated cart in session storage
                    sessionStorage.setItem('cart', JSON.stringify(cart));

                    // Optional: Trigger any UI refresh you might need (e.g., refresh cart)
                    refresh(); // This would refresh the cart display

                    // Update the dropdown with the selected value (not always necessary if refresh works)
                    document.querySelector(`select[onchange="updatePlanDetails('${itemId}', this.value)"]`).value = selectedPlanId;
                }
            }
        }

        function updateDuration(itemId, selectedDuration) {
            // Get the cart from sessionStorage
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

            // Find the item in the cart and update its duration
            const item = cart.find(item => item.id === itemId);
            if (item) {
                item.duration = selectedDuration; // Update the duration in the cart object

                // Update the cart in sessionStorage
                sessionStorage.setItem('cart', JSON.stringify(cart));

                // Trigger refresh to re-render the cart with the updated values
                refresh();
            }
        }
        function updateLocation(itemId, selectedLocation) {
            // Get the cart from sessionStorage
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

            // Find the item in the cart and update its location
            const item = cart.find(item => item.id === itemId);
            if (item) {
                item.location = selectedLocation; // Update the location in the cart object

                // Update the cart in sessionStorage
                sessionStorage.setItem('cart', JSON.stringify(cart));

                // Log to confirm the update
                console.log(`Location updated for item ${itemId} to ${selectedLocation}`);

                // Trigger refresh to re-render the cart with the updated values
                refresh(); // Call the refresh function to update the UI
            } else {
                console.warn(`Item with id ${itemId} not found in cart.`);
            }
        }



        function updateDurationValue(itemId, newValue) {
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

            // Find the item in the cart and update its duration_value
            for (let item of cart) {
                if (item.id === itemId) {
                    item.duration_value = parseInt(newValue, 10) || 1; // Default to 1 if invalid
                    break;
                }
            }

            // Save the updated cart back to sessionStorage
            sessionStorage.setItem('cart', JSON.stringify(cart));

            // Refresh the cart to reflect the updated value, if necessary
            refresh();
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

        function updatePrice(itemId, newPrice) {
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
            const item = cart.find(i => i.id == itemId);

            if (item) {
                // Update the item's price
                item.price = newPrice; // Update with the new price

                // Save the updated cart in session storage
                sessionStorage.setItem('cart', JSON.stringify(cart));

                // Refresh the cart display to reflect the updated price
                refresh();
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
                                addToCart(id, name, image, description, slug, servicePlans, locationz);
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
