@extends('layout.vendor')
@section('section')
    <x-bread stitle="New purchase" route="user.shop.purchase.index" :title="$title"/>
    <form method="post" action="{{route('user.shop.purchase.update', $purchase->slug)}}">
        <div class="row" >

            @csrf
            <input type="hidden" name="_method" value="put"/>
            <div class="col-xl-5 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row justify-content-ld-between">
                        <input type="hidden" name="data" id="dataV" readonly>
                        <div class="form-group col-lg-4">
                            <label for="phone-number-1" class="col-form-label">@lang("general.Client Name")</label>
                            <input type="text" name="name" value="{{old('name', $purchase->supplier)}}" class="form-control" placeholder="Default Client">
                        </div>
                        <div class="form-group col-lg-4">
                            <label  class="col-form-label">@lang("general.Date")</label>
                            <input type="date" name="date" value="{{old('date', $purchase->created_at->format('Y-m-d'))}}" id="basic-datepicker" class="form-control" placeholder="m/d/Y">
                        </div>
                        <div class="form-group col-lg-4">
                            <label  class="col-form-label">@lang("general.Total")</label>
                            <input type="text" id="purchase_total" name="amount" value="{{old('amount', $purchase->amount)}}"  class="form-control" readonly>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <p class="col-md-6 text-muted font-13 mb-4">@lang("vendor/shop/transfers/index.Search Item by Name , Category or Description")
                        </p>
                        <div class="col-md-6 form-group">
                            <input  onchange="search(this.value)" on onkeypress="search(this.value)" type="text" placeholder="Type to search"  class="form-control">
                        </div>
                        <table id="basic-datatable" class="table dt-responsive nowrap">
                            <thead>
                            <tr>
                                <th>@lang("general.Name")</th>
                                <th>@lang("general.Price")</th>
                                <th>@lang("general.Quantity")</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody id="product_body">
                                @foreach($purchase->purchaseProduct as $product)
                                    <tr>
                                        <td>{{$product->product->name}}</td>
                                        <td>
                                            <input type="number" min="0" value="{{App\Helpers\CurrencyConverter::convert($product->price)}}" onchange="upDatePrice('1',this.value)" class="form-control">
                                        </td>
                                        <td>
                                            <input type="number" min="1" value="{{$product->quantity}}" onchange="upDateQuantity('1',this.value)" class="form-control">
                                        </td>
                                        <td>{{App\Helpers\CurrencyConverter::convert($product->price * $product->quantity)}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div> <!-- end card body-->
                </div>
            </div>
            <div class="col-xl-7 order-xl-2 order-1x">
                <div class="card-box">
                    <div class="row">
                        <div class="col-sm-6 align-content-center">
                            <h4 class="header-title mb-3">@lang("vendor/shop/purchase.index.Products to purchase")</h4>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-dark">
                            <tr>
                                <th >@lang("general.Name")</th>
                                <th>@lang("general.Price")</th>
                                <th>@lang("general.Quantity")</th>
                                <th >@lang("general.Total") ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                <th >@lang("general.Date")</th>
                                <th ></th>
                               

                            </tr>
                            </thead>
                            <tbody id="purchase_body">

                            </tbody>
                        </table>
                    </div>


                </div> <!-- end card-box-->
            </div> <!-- end col -->
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a href="{{route('user.shop.purchase.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button id="submit" type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
@endsection

@section('script')
    <script>

        let cart = [];
        sessionStorage.setItem('purchase',JSON.stringify(cart));
        sessionStorage.setItem('items',JSON.stringify(cart));



        @foreach($purchase->purchaseProduct as $product)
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
                '{{ $adjusted_quantity }}',
                 '{{$product->expires_on}}');
        @endforeach
        refresh();

        function addToCart(id, name, price,image,description,slug,max,quantity,expires_on) {
            if(!hasItemOnCart(id)){
                var cart = {};
                cart.id = id;
                cart.name = name;
                cart.price = price;
                cart.image = image;
                cart.slug = slug;
                cart.quantity = quantity;
                cart.expires_on = expires_on;
                cart.max = max;
                cart.description = description;
                console.dir( cart);
                let items = JSON.parse(sessionStorage.getItem('purchase'));
                items.push(cart);
                sessionStorage.setItem('purchase',JSON.stringify(items));
                // updateExpires(id, expires_on);

                refresh();
            }else{

            }
        }

        function upDateQuantity(item, input){
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            const index = items.findIndex(x => x.id == item);
            if(input <= 0){
                if (index !== undefined){
                    items.splice(index, 1);
                }
            }else{
                if (index !== undefined){
                    items[index].quantity = input;
                }
            }
            sessionStorage.setItem('purchase',JSON.stringify(items));
            refresh();
        }

        function upDatePrice(item, input){
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            const index = items.findIndex(x => x.id == item);
            if(input == 0){
            }else{
                if (index !== undefined){
                    items[index].price = input;
                }
            }
            sessionStorage.setItem('purchase',JSON.stringify(items));
            refresh();
        }
        function updateExpires(item, input){
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            const index = items.findIndex(x => x.id == item);
            if(input <= 0){
                if (index !== undefined){
                    items.splice(index, 1);
                }
            }else{
                if (index !== undefined){
                    items[index].expires_on = input;
                }
            }
            sessionStorage.setItem('purchase',JSON.stringify(items));
            refresh();
        }


        function removeItem(id) {
            let purchase = JSON.parse(sessionStorage.getItem('purchase'));
            let item_index = cart.map((product) => {return product.id}).indexOf(`${id}`);
            purchase.splice(item_index, 1)
            sessionStorage.setItem('purchase',JSON.stringify(purchase));
            refresh();

        }

        function refresh() {
            let cart = JSON.parse(sessionStorage.getItem('purchase')) || [];
            let items = JSON.parse(sessionStorage.getItem('items')) || [];
            let total = 0;
            let cartHtml = "";
            let productHtml = [];

            // Update the cart body
            cart.forEach(item => {
                cartHtml += `<tr>
                                <td>${item.name}</td>
                                <td><input type='number' step='.01' min='0' value='${item.price}' onchange="upDatePrice('${item.id}', this.value)" class='form-control'></td>
                                <td><input type='number' min='1' value='${item.quantity}' onchange="upDateQuantity('${item.id}', this.value)" class='form-control'></td>
                                <td>${(item.quantity * item.price).toFixed(2)}</td>
                                <td><input type='date' value='${item.expires_on}' onchange="updateExpires('${item.id}', this.value)" class='form-control' name='expires_on'></td>
                                <td><button onclick="removeItem('${item.id}')" type='button' class='btn btn-outline-light action-icon text-red'>
                                    <span>@php echo __('general.Delete') @endphp</span> 
                                    <i class='mdi mdi-trash-can'></i></button>
                                </td>
                            </tr>`;
                total += item.quantity * item.price;
            });

            $('#purchase_body').html(cartHtml);
            $('#purchase_total').val(total.toFixed(2));
            $('#dataV').val(JSON.stringify(cart));

            // Show or hide submit button
            if (cart.length === 0 || total === 0) {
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

        function hasItemOnCart(item_id){
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            let exist = false;
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                if(item.id == item_id){
                    exist = true;
                }
            }
            return exist;
        }
        function totalQuantity(){
            let total = 0;
            let items = JSON.parse(sessionStorage.getItem('purchase'));
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                total += item.quantity;
            }
            return total;
        }
        function search(name) {
            if(name!=''){
                $.ajax({
                    type: "GET",
                    url: "{{route('search.product')}}",
                    dataType: 'JSON',
                    data: {
                        'param':name
                    },
                    success: function (response) {
                        let html = "";
                        items = response.data;
                        sessionStorage.setItem('items',JSON.stringify(items));
                        refresh();
                    },
                    error: function(e){
                        console.log(e);
                    }
                });
            }
        }
    </script>
@endsection
