@extends('layout.vendor')
@section('section')
    <x-bread stitle="Assign Products " route="user.shop.promotions.index" :title="$title"/>
    <form method="post" action="/pos/stock/vendor/promotion_update/{{$promotion->id}}">
        <input type="hidden" name="data" id="dataV" readonly>
        <input type="hidden" name="promotion_id" value="{{ $promotion->id }}" readonly>
        <div class="row" >
            @csrf
            <div class="col-xl-5 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row mt-4">
                        <p class="col-md-6 text-muted font-13 mb-4">@lang("vendor/shop/transfers/index.Search Item by Name , Category or Description")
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
            <div class="col-xl-7 order-xl-2 order-1x">
                <div class="card-box">
                    <div class="row">
                        <div class="col-sm-6 align-content-center">
                            <h4 class="header-title mb-3">Products to Assign</h4>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-dark">
                            <tr>
                                <th >@lang("general.Name")</th>
                                <th>Actual</th>
                                <th>Promotion</th>
                                <th>Final Price</th>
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
                    <a onclick="clearSession()" href="{{route('user.shop.promotions.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button onclick="clearSession()" id="submit" type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
@endsection

@section('script')

    <script>
        let promo = @json($promotion);

        let cart = [];
        console.dir(sessionStorage.getItem('promotion_product'));

        if(sessionStorage.getItem('promotion_product') === null || sessionStorage.getItem('promotion_product') === '[]'){
            console.dir(promo.products);
            console.dir(sessionStorage.getItem('promotion_product'));
            if(promo.products && promo.products.length === 0){
                sessionStorage.setItem('promotion_product',JSON.stringify(cart));
            }
            sessionStorage.setItem('promotion_product',JSON.stringify(promo.products));
        }
        sessionStorage.setItem('items',JSON.stringify(cart));
        refresh();

        function clearSession(){
            sessionStorage.setItem('promotion_product',JSON.stringify([]));
        }

        function addToCart(id, name, price,image,description,slug,max) {
            if(!hasItemOnCart(id)){
                var cart = {};
                cart.id = id;
                cart.name = name;
                cart.price = price;
                cart.image = image;
                cart.slug = slug;
                cart.quantity = 1;
                cart.expires_on = null;
                cart.max = max;
                cart.description = description;
                let items = JSON.parse(sessionStorage.getItem('promotion_product'));
                items.push(cart);
                sessionStorage.setItem('promotion_product',JSON.stringify(items));
                refresh();
            }else{

            }
        }

        function upDateQuantity(item, input){
            let items = JSON.parse(sessionStorage.getItem('promotion_product'));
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
            sessionStorage.setItem('promotion_product',JSON.stringify(items));
            refresh();
        }


        function updateExpires(item, input){
            let items = JSON.parse(sessionStorage.getItem('promotion_product'));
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
            sessionStorage.setItem('promotion_product',JSON.stringify(items));
            refresh();
        }

        function upDatePrice(item, input){
            let items = JSON.parse(sessionStorage.getItem('promotion_product'));
            const index = items.findIndex(x => x.id == item);
            if(input == 0){
            }else{
                if (index !== undefined){
                    items[index].price = input;
                }
            }
            sessionStorage.setItem('promotion_product',JSON.stringify(items));
            refresh();
        }


        function removeItem(id) {
            let promotion_product = JSON.parse(sessionStorage.getItem('promotion_product'));
            let item_index = cart.map((product) => {return product.id}).indexOf(`${id}`);
            promotion_product.splice(item_index, 1)
            sessionStorage.setItem('promotion_product',JSON.stringify(promotion_product));
            refresh();

        }
        function calculator(price){
            console.dir(promo)
            if(promo.percentage && Number(promo.percentage) > 0){

                return price - (Math.ceil(promo.percentage/100 * price))
            }
            else{
                if(price-promo.amount <= 0)
                    return 0
                else
                    return price - promo.amount
            }
            // refresh()
        }

        function refresh(){
            let html = "";
            let total = 0;
            cart = JSON.parse(sessionStorage.getItem('promotion_product'));
            for (let i = 0; i < cart.length; i++) {
                item = cart[i];
                html += "<tr>" +
                    "<td>"+item.name.replace(/ /g,"&nbsp;")+"</td>" +
                    "<td>"+item.price+"</td>" +
                    "<td>"+(promo.percentage?promo.percentage+ "%":promo.amount)+"</td>" +
                    "<td>"+calculator(item.price)+"</td>"+

                    "<td><button onclick=removeItem('"+item.id +"') type='button' class='btn btn-outline-light action-icon text-red'><span>@php echo __('general.Delete') @endphp</span> <i  class='mdi mdi-trash-can'></i></button>"+

                    "</tr>"

                total += ( item.quantity * item.price);
            }

            $('#purchase_body').html(html);
            $('#purchase_total').val(total);
            $('#dataV').val(sessionStorage.getItem('promotion_product'));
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
                        '<td><img class="rounded-circle mr-3" src="'+item.image+'" height="32" />'+item.name+'</td>' +
                        '<td>'+item.price+'</td>' +
                        '<td>'+item.quantity+'</td>' +
                        '<td>' +
                        '<span onclick=addToCart("'+item.id+'","'+item.name.replace(/ /g,"&nbsp;")+'","'+item.price+'","","","","'+item.quantity+'") class="btn btn-sm btn-primary rounded-circle">+</span>' +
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
            let items = JSON.parse(sessionStorage.getItem('promotion_product'));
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
            let items = JSON.parse(sessionStorage.getItem('promotion_product'));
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
                    url: "{{route('search.product_promotion')}}",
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
