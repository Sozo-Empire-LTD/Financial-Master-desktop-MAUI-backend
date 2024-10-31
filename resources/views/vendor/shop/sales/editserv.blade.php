@extends('layout.vendor')
@section('section')
    <x-bread stitle="New Sales" route="user.shop.sales.index" :title="$title" />
    <form method="post" action="{{ route('user.shop.sales.updateserv', $sales->slug) }}">
        <div class="row">
            @csrf
            <input type="hidden" name="_method" value="put" />
            <div class="col-xl-4 order-xl-1 order-2x">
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
                            <label for="name" class="col-form-label">@lang('general.Client Email')</label>
                            <input id="name" type="text" name="email"
                                value="{{ old('email', $sales->client_email) }}" class="form-control">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Date')</label>
                            <input type="date" name="date"
                                value="{{ old('date', $sales->created_at->format('Y-m-d')) }}" id="basic-datepicker"
                                class="form-control" placeholder="m/d/Y">
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Discount')</label>
                            <input type="number" id="service_discount" name="discount" value="{{ old('discount', $sales->sale_discount) }}" class="form-control" step=".01" min="0" onchange="applyDiscount()" />
                        </div>
                        <div class="form-group col-lg-4">
                            <label class="col-form-label">@lang('general.Total')</label>
                            <input type="text" id="service_total_discounted" name="amount" class="form-control" readonly >
                        </div>
                    </div>
                    <div class="row mt-6">
                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang('vendor/shop/transfers/index.Search Item by Name , Category or Description')
                        </p>
                        <div class="col-md-6 form-group">
                            <input oninput="search(this.value)" type="text"
                                placeholder="Type to search" class="form-control" id="searchInput">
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
            <div class="col-xl-8 order-xl-2 order-1x">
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
                <a href="javascript:history.back()" type="button" class="btn w-sm btn-light waves-effect">@lang('general.Cancel')</a>

                    <button id="submit" type="submit"
                        class="btn w-sm btn-success waves-effect">@lang('general.Check out')</button>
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
       

        @foreach ($sales->salesService as $product)
            addToCarta(
            '{{ $product->id }}',    
            '{{ $product->service_id }}',              // Product ID (from salesService)
            '{{ $product->service->name }}',   // Service Name
            '{{ $product->service->image }}',  // Service Image
            '{{ $product->service->description }}', // Service Description
            '{{ $product->service->slug }}',
            '{{ $product->service_plan_id }}',
            '{{$product->servicePlan->name}}',
            '{{$product->servicePlan->location}}',
            '{{$product->servicePlan->duration}}',
            '{{$product->servicePlan->price}}',
            '{{$product->start_date}}',
            '{{$product->end_date}}',
            '{{$product->duration_value}}',
            '{{ json_encode($product->service->servicePlans) }}'
             );  
        
       
        @endforeach
         refresh();

         function addToCarta(id, servId, name, image, description, slug, sPId, sPname, sPloc, sPdur, sPprice, startDate, endDate, sPduring, servicePlans) {
            if (!hasItemOnCart(servId)) {
               

                // Check if servicePlans is a string and parse it if necessary
                if (typeof servicePlans === 'string') {
                    servicePlans = JSON.parse(servicePlans.replace(/&quot;/g, '"')); // Decode HTML entities and parse
                }

                const selectedPlan = servicePlans[0];

                var cart = {};
                cart.saleId = id;
                cart.id = servId;
                cart.name = name;
                cart.image = image;
                cart.decription = description;
                cart.slug = slug;
                cart.salePId = sPId;
                cart.salePName = sPname;
                cart.salePLocation = sPloc;
                cart.salePDuration = sPdur;
                cart.salePDuring = sPduring;
                cart.price = sPprice;
                cart.servicePlans = servicePlans; // Ensure this is now an object or array
                cart.startDate = startDate;
                cart.endDate = endDate;

                let items = JSON.parse(sessionStorage.getItem('cart')) || []; // Default to empty array if null
                items.push(cart);
                sessionStorage.setItem('cart', JSON.stringify(items));

                updatePlanDetails(id, selectedPlan.id);
                refresh(); // Refresh the cart and product list
            }
        }

        function addToCart(id, name, image, description, slug, servicePlans) {
                if (!hasItemOnCart(id)) {  // Use the correct ID check
                    
                    // Check if servicePlans is a string and parse it if necessary
                    if (typeof servicePlans === 'string') {
                        servicePlans = JSON.parse(servicePlans.replace(/&quot;/g, '"')); // Decode HTML entities and parse
                    }

                    // Select the first available plan by default
                    const selectedPlan = servicePlans[0];

                    var cart = {};
                    cart.id = id;
                    cart.name = name;
                    cart.image = image;
                    cart.decription = description;
                    cart.slug = slug;
                    cart.salePId = selectedPlan.id;
                    cart.salePLocation = selectedPlan.location;
                    cart.salePDuration = selectedPlan.duration;
                    cart.price = selectedPlan.price;
                    cart.servicePlans = servicePlans; // Store all available plans in the cart object
                    cart.startDate = new Date().toISOString();
                    cart.endDate = new Date().toISOString();

                    let items = JSON.parse(sessionStorage.getItem('cart')) || []; // Default to empty array if null
                    items.push(cart);
                    sessionStorage.setItem('cart', JSON.stringify(items));

                    updatePlanDetails(id, selectedPlan.id);  // Update the plan details in the cart
                    refresh(); // Refresh the cart and product list
                }
    }

    
        refresh();

        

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

        function search(name) {
            clearItems(); // Clear previous search results
            if (name !== '') {
                let searchString = name;
                $.ajax({
                    type: "GET",
                    url: "{{ route('search.services') }}",
                    dataType: 'JSON',
                    data: {
                        'param': searchString
                    },
                    success: function(response) {
                        let items = response.data;
                        sessionStorage.setItem('items', JSON.stringify(items));
                        refresh();  // Call function to update UI with items

                        // Log service plans for testing
                        items.forEach(item => {
                            console.log('Service:', item.name);
                            item.service_plans.forEach(plan => {
                                console.log('Plan:', plan.name, 'Price:', plan.price, 'Duration:', plan.duration);
                            });
                        });
                    },
                    error: function(e) {
                        console.error(e);
                    }
                });
            } else {
                clearItems(); // Clear items if search is empty
                refresh(); // Refresh to show all products
            }
        }

        function refresh() {
            let total = 0;
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
            let sale_discount = parseFloat(document.getElementById('service_discount').value) || 0;
            const durationOptions = ['Minutely', 'Hourly', 'Daily', 'Monthly', 'Yearly'];
            // Update cart items
            let cartHtml = cart.map(item => {
                total += 1 * item.price;
                return `<tr>
                            <td class='first-col'>${item.name}</td>
                            <td class=' col-xl-3'>
                                <select onchange="updatePlanDetails('${item.id}', this.value)" class='form-control '>
                                    ${item.servicePlans.map(plan => 
                                        `<option value="${plan.id}" ${plan.id == item.salePId ? 'selected' : ''}>${plan.name}</option>`
                                    ).join('')}
                                </select>
                            </td>
                            <td class='first-col'> 
                                <select onchange="updateDuration('${item.id}', this.value)" class='form-control'>
                                    ${durationOptions.map(duration => 
                                        `<option value="${duration}" ${duration === item.salePDuration ? 'selected' : ''}>${duration}</option>`
                                    ).join('')}
                                </select>
                            </td>
                            // Duration value input
                            <td class='second-col'>
                                <input type='number' value='${item.salePDuring || 1}' min='1' onchange='updateDurationValue("${item.id}", this.value)' class='form-control' />
                            </td>
                            <td class='first-col'>${item.salePLocation}</td>
                            <td class='second-col'>${item.price}</td>
                            <td class='col-xl-1'><input type='datetime-local' value='${item.startDate}' onchange='updateDate("${item.id}", "start", this.value)' class='form-control' /></td>
                           
                            <td><button onclick=removeItem("${item.id}") type='button' class='btn btn-outline-light action-icon text-red'>
                                <span>@php echo __('general.Delete') @endphp</span> 
                                <i class='mdi mdi-trash-can'></i>
                            </button></td>
                        </tr>`;
            }).join('');

            $('#sales_body').html(cartHtml);
            $('#sales_total').val(total.toFixed(2));
            $('#dataV').val(sessionStorage.getItem('cart'));

            // Apply discount
            let totalAfterDiscount = Math.max(total - sale_discount, 0);
                $('#service_total_discounted').val(totalAfterDiscount);
                // Ensure non-negative total


            // Show or hide submit button
            if (cart.length === 0 || totalQuantity() === 0) {
                $('#submit').addClass('d-none');
            } else {
                $('#submit').removeClass('d-none');
            }

            // Update product search items
            let items = JSON.parse(sessionStorage.getItem('items')) || [];
            let productHtml = items.map(item => {
                if (!hasItemOnCart(item.id)) {
                    let servicePlansString = item.service_plans.map(plan => plan.name).join(", "); // Join names with a comma
                    return `<tr>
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
                return '';
            }).join('');

            $('#product_body').html(productHtml);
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

        function updatePlanDetails(itemId, selectedPlanId) {
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
            const item = cart.find(i => i.id == itemId);

            if (item) {
                const selectedPlan = item.servicePlans.find(plan => plan.id == selectedPlanId);

                if (selectedPlan) {
                    // Update the item details with the selected plan's data
                    item.salePId = selectedPlan.id;
                    item.price = selectedPlan.price;
                 
                    item.salePLocation = selectedPlan.location;

                    // Save the updated cart in session storage
                    sessionStorage.setItem('cart', JSON.stringify(cart));

                    // Refresh the cart display to show updated price, duration, and location
                    refresh();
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
                item.salePDuration = selectedDuration; // Update the duration in the cart object

                // Update the cart in sessionStorage
                sessionStorage.setItem('cart', JSON.stringify(cart));

                // Trigger refresh to re-render the cart with the updated values
                refresh();
            }
        }

        function applyDiscount() {
            refresh(); // Trigger refresh when the discount changes
        }

      


        function updateDurationValue(itemId, newValue) {
            let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

            // Find the item in the cart and update its duration_value
            for (let item of cart) {
                if (item.id === itemId) {
                    item.salePDuring = parseInt(newValue, 10) || 1; // Default to 1 if invalid
                    break;
                }
            }

            // Save the updated cart back to sessionStorage
            sessionStorage.setItem('cart', JSON.stringify(cart));

            // Refresh the cart to reflect the updated value, if necessary
            refresh();
        }

        

        function clearItems() {
            $('#product_body').empty();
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

        function totalQuantity() {
            let items = JSON.parse(sessionStorage.getItem('cart'));
            return items.reduce((total, item) => total + item.quantity, 0);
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
    </script>
@endsection
