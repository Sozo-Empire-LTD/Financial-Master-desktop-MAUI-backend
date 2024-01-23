@extends('layout.vendor')
@section('section')
    <x-bread stitle="New purchase" route="user.shop.purchase.index" :title="$title"/>
    <form onsubmit="return submitUpdate(event)">
        <div class="row" >
            <div class="col-xl-6 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row mt-4">
                        <p class="col-md-6 text-muted font-13 mb-4">
                            @lang("vendor/create_purchase_order.Search Item by Name , Category or Description")
                        </p>
                        <div class="col-md-6 form-group">
                            <input  onchange="search(this.value)" on onkeypress="search(this.value)" type="text" placeholder="Type to search"  class="form-control">
                        </div>
                        <div class="table-responsive">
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

                                </tbody>
                            </table>
                        </div>


                    </div> <!-- end card body-->
                </div>
            </div>
            <div class="col-xl-6 order-xl-2 order-1x">
                <div class="card-box">
                    <div class="row">
                        <div class="col-sm-6 align-content-center">
                            <h4 class="header-title mb-3">@lang("vendor/create_purchase_order.Products in Your Purchase Order")</h4>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-dark">
                            <tr>
                                <th>@lang("general.Name")</th>
                                <th>@lang("general.Price")</th>
                                <th>@lang("general.Quantity")</th>
                                <th>@lang("general.Total") ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                <th style="width: 125px;">@lang("general.Action")</th>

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
                    <button id="submit" type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Update")</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
@endsection

@section('script')
    <script>
        let cart = {!! json_encode(\Illuminate\Support\Facades\Session::get('purchase_order')) !!};
        sessionStorage.setItem('purchase_order',JSON.stringify(cart));
        sessionStorage.setItem('items',JSON.stringify(cart));
        console.log(cart)
        refresh();

        function addToCart(id, name, price,image,description,slug,max, sum_price) {
            if(!hasItemOnCart(id)){
                var cart = {};
                cart.id = Number(id);
                cart.name = name;
                cart.price = price;
                cart.image = image;
                cart.slug = slug;
                cart.quantity = 1;
                cart.max = max;
                if(sum_price){
                    cart.sum_price = sum_price;
                }
                else
                    cart.sum_price= 0
                cart.description = description;
                let items = JSON.parse(sessionStorage.getItem('purchase_order'));
                items.push(cart);
                sessionStorage.setItem('purchase_order',JSON.stringify(items));
                refresh();
            }else{

            }
        }

        function upDateQuantity(item, input){
            let items = JSON.parse(sessionStorage.getItem('purchase_order'));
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
            sessionStorage.setItem('purchase_order',JSON.stringify(items));
            refresh();
        }

        function upDatePrice(item, input){
            let items = JSON.parse(sessionStorage.getItem('purchase_order'));
            const index = items.findIndex(x => x.id == item);
            if(input == 0){
            }else{
                if (index !== undefined){
                    items[index].price = input;
                }
            }
            sessionStorage.setItem('purchase_order',JSON.stringify(items));
            refresh();
        }

        function submitUpdate() {
            event.preventDefault();

            let final = JSON.parse(sessionStorage.getItem('purchase_order'))
            final.forEach((product) => {
                if(isNaN(product.sum_price)){
                    product.sum_price = product.quantity * product.price
                }
            })
             final = JSON.stringify(final);
            $.ajax({
                type: "PUT",
                url: "/pos/purchase_order/"+{!! json_encode(\Illuminate\Support\Facades\Session::get('purchase_order_id')) !!},
                dataType: 'JSON',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'value':final
                },
                success: function (response) {
                    window.location.replace('/pos/stock/vendor/purchase_order');

                },
                error: function(e){
                    window.location.replace('/pos/stock/vendor/purchase_order');
                    console.log(e);
                    console.log('e');
                }
            });

        }

        function removeItem(id) {
            id = Number(id);
            let purchase = JSON.parse(sessionStorage.getItem('purchase_order'));
            let item_index = purchase.map((product) => {return product.id}).indexOf(id);
            purchase.splice(item_index, 1)
            sessionStorage.setItem('purchase_order',JSON.stringify(purchase));
            refresh();

        }

        function refresh(){
            let html = "";
            let total = 0;
            cart = JSON.parse(sessionStorage.getItem('purchase_order'));
            for (let i = 0; i < cart.length; i++) {
                item = cart[i];
                html += "<tr>" +
                    "<td>"+item.name.replace(/ /g,"&nbsp;")+"</td>" +
                    "<td><input  type='number' min=0 step='0.01' value='"+item.price+"' onchange=upDatePrice('"+item.id+"',this.value) class='form-control'></td>" +
                    "<td><input  type='number' min=1 value='"+item.quantity+"' onchange=upDateQuantity('"+item.id+"',this.value) class='form-control'></td>" +
                    "<td>"+( item.quantity * item.price)+"</td>" +
                    "<td><button onclick=removeItem('"+item.id +"') type='button' class='btn btn-outline-light action-icon text-red'><span>@php echo __('general.Delete') @endphp</span> <i  class='mdi mdi-trash-can'></i></button>"+

                    "</tr>"

                total += ( item.quantity * item.price);
            }

            $('#purchase_body').html(html);
            $('#purchase_total').val(total);
            $('#dataV').val(sessionStorage.getItem('purchase_order'));
            if(cart.length == 0 || totalQuantity() == 0){
                if(!$('#submit').hasClass('d-none')){
                    $('#submit').addClass('d-none')
                }
            }else{
                if($('#submit').hasClass('d-none')){
                    $('#submit').removeClass('d-none')
                }
            }

            items = JSON.parse(sessionStorage.getItem('items'));
            html = "";
            for (let i = 0; i < items.length; i++) {
                item = items[i];

                if(!hasItemOnCart(item.id)){
                    html += '<tr>' +
                        '<td>'+item.name+'</td>' +
                        '<td>'+item.price+'</td>' +
                        '<td>'+item.quantity+'</td>' +
                        '<td>' +
                        '<span onclick=addToCart("'+item.id+'","'+item.name.replace(/ /g,"&nbsp;")+'","'+item.price+'","'+item.image+'","","","'+item.quantity+'","'+item.sum_price+'") class="btn btn-sm btn-primary rounded-circle">+</span>' +
                        '</td>' +
                        '</tr>'
                }
            }

            if(items.length == 0){
                html += "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td> </tr>"
            }
            $('#product_body').html(html);
        }

        function hasItemOnCart(item_id){
            let items = JSON.parse(sessionStorage.getItem('purchase_order'));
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
            let items = JSON.parse(sessionStorage.getItem('purchase_order'));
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
                        console.log(items)
                        console.log('kings')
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
