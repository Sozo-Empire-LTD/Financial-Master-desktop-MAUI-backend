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
                            <input id="customer-name" type="text" value="{{ old('name', $sales->client_name) }}" name="name" class="form-control" placeholder="@lang('general.Default Client')">
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="phone-number-1" class="col-form-label">@lang('general.Client Email')</label>
                            <input id="customer-name" type="email"  value="{{ old('name', $sales->client_email) }}"  name="clientEmail" class="form-control" >
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date" value="{{ old('date', $sales->created_at->format('Y-m-d')) }}" id="basic-datepicker" class="form-control" placeholder="mm-dd-yyyy">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="service_total" name="amount" class="form-control" readonly >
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
@endsection

@section('script')
    <script>
       window.onload = function() {
   
            searchAndAdd(); // Pass the service ID and name to the function
 

            $('[data-toggle="tooltip"]').tooltip();
            deleteAllItems();
            generateSubmissionToken();

            $('#deleteAll').on('click', function() {
                deleteAllItems();
            });
        };


        
       
        

        topProducts();
        searchString = '';
        var searchValue = null;
        var $service = {!! json_encode($service) !!};
        var gCustomer = null;
    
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
          
        }
        refresh();

        function clearItems() {
            sessionStorage.setItem('items', JSON.stringify([]));
        }
        function deleteAllItems() {
            sessionStorage.setItem('cart', JSON.stringify([]));
            refresh();
        }
        
        function addToCart(id, name, image, description, slug, servicePlans) {
            console.log('Adding to cart:', id, name, servicePlans);
            
            if (!hasItemOnCart(id)) {
                // Check if servicePlans is not empty
                if (servicePlans.length === 0) {
                    console.warn('No service plans available to add to cart.');
                    return; // Early exit if no plans are available
                }

                // Select the first plan as the default
                const selectedPlan = servicePlans[0];

                const cartItem = {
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
                items.push(cartItem);
                sessionStorage.setItem('cart', JSON.stringify(items));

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

            addToCart(id, name, image, description, slug, servicePlans);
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
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

            // Update cart items
            for (let item of cart) {
                // Generate HTML for the row
                html += `<tr data-id="${item.id}">` +
                        `<td class='first-col'>${item.name}</td>` + // Service name
                        
                        `<td class='first-col'>` + 
                            `<select onchange="updatePlanDetails('${item.id}', this.value)">` +
                                item.planDetails.map(plan => 
                                    `<option value="${plan.id}" ${plan.id === item.selectedPlanId ? 'selected' : ''}>${plan.name}</option>`
                                ).join('') +
                            `</select>` +
                        `</td>`+
                        `<td class='first-col' style='display: none;'>${item.selectedPlanId}</td>` + 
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
              

                if (cart.length == 0 ) {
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
                    item.duration = selectedPlan.duration;
                    item.location = selectedPlan.location;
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

        // Function to search and add items
        function searchAndAdd() {
            

            @foreach($sales->salesService as $sale)
                // Extracting service ID and sale ID for use in AJAX call
                var serviceId = '{{ $sale->service->id }}';
                var saleId = '{{ $sale->id }}';

                if (serviceId != '') {
                    searchString = serviceId; // Use serviceId for searching
                    $.ajax({
                        type: "GET",
                        url: "{{ route('search.servicesa') }}",
                        dataType: 'JSON',
                        data: {
                            'param': serviceId // Pass serviceId as a parameter
                        },
                        success: function(response) {
                            let html = "";
                            items = response.data;

                            if (response.query == searchString) {
                                sessionStorage.setItem('items', JSON.stringify(items));
                                refresha();  // Call function to update UI with items

                                // Log the service plans for testing
                                items.forEach(item => {
                                    console.log('Service:', item.id);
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
            @endforeach
        }




        function refresha() {
            
            let html = "";
            let total = 0;
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];


         
            // Update product search items
          let items = JSON.parse(sessionStorage.getItem('items')) || [];
            let htmlSearch = "";

            // Create a list of Promises
            let promises = items.map(item => {
                    if (!hasItemOnCart(item.id)) {
                    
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
                                        data-plans='${JSON.stringify(item.service_plans)}'>
                                    </span>
                                </td>
                            </tr>`;

                        // Create a dummy element to trigger handleAddToCart
                        let dummyElement = document.createElement('span');
                        dummyElement.setAttribute('data-id', item.id);
                        dummyElement.setAttribute('data-name', item.name.replace(/ /g, "&nbsp;"));
                        dummyElement.setAttribute('data-image', item.image);
                        dummyElement.setAttribute('data-description', item.description);
                        dummyElement.setAttribute('data-slug', item.slug);
                        dummyElement.setAttribute('data-plans', JSON.stringify(item.service_plans));

                        // Automatically add the item to the cart
                        handleAddToCart(dummyElement);
                    }
                });

            
        }

        

    </script>
@endsection
