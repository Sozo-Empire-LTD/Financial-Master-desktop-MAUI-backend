@extends('layout.vendor')
@section('section')
    <x-bread stitle="@lang('general.New Defects')" route="user.shop.defects.index" :title="$title"/>
    <form method="post" action="{{route('user.shop.defects.store')}}">
         <input type="hidden" name="submission_token" id="submission_token">
        <div class="row" >
            @csrf
            <div class="col-xl-6 order-xl-1 order-2x">
                <div class="card-box mb-2">
                    <div class="row justify-content-ld-between">
                            <input type="hidden" name="data" id="dataV" readonly>
                            <div class="form-group col-lg-4">
                                <label for="phone-number-1" class="col-form-label">@lang("general.Registered By")</label>
                                <input type="text" name="name" readonly class="form-control" value="{{\Auth::user()->fullname()}}">
                            </div>
                            <div class="form-group col-lg-4">
                                <label  class="col-form-label">@lang("general.Date")</label>
                                <input type="date" name="date" id="basic-datepicker" class="form-control" placeholder="mm-dd-yyyy">
                            </div>
                            <div class="form-group col-lg-4">
                                <label  class="col-form-label">@lang("general.Total")</label>
                                <input type="text" id="sales_total" name="amount"  class="form-control" readonly>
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

                            </tbody>
                        </table>

                    </div> <!-- end card body-->
                </div>
            </div>
            <div class="col-xl-6 order-xl-2 order-1x">
                <div class="card-box">
                    <div class="row">
                        <div class="col-sm-6 align-content-center">
                            <h4 class="header-title mb-3">@lang("general.Defected Product")</h4>
                        </div>
                    </div>
                   <div class="table-responsive">
                       <div class="table-wrapper">
                           <table class="table mb-0">
                               <thead class="thead-dark">
                               <tr>
                                   <th class='first-col' style="width: 20%;">@lang("general.Product Name")</th>
                                   <th>@lang("general.Price") ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                   <th>@lang("general.Quantity")</th>
                                   <th style="width: 20%;">@lang("general.Total") ({{App\Helpers\CurrencyConverter::getCurrencyCode()}})</th>
                                   <th style="width: 20%;">@lang("general.Action")</th>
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
                    <a href="{{route('user.shop.defects.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button id="deleteAll" type="button" class="btn w-sm btn-danger waves-effect waves-light">
                            @lang('general.Clear All')
                        </button>
                    <button id="submit" type="submit" class="btn w-sm btn-success waves-effect waves-light" onclick="disableSubmitButton()">@lang("general.Save")</button>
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

        if(sessionStorage.getItem('defect') === null){
            let defect = [];
            sessionStorage.setItem('defect',JSON.stringify(defect));
            sessionStorage.setItem('items',JSON.stringify(defect));
        }
        refresh();
        function removeItem(id) {
            let defect = JSON.parse(sessionStorage.getItem('defect'));
            let item_index = defect.map((product) => {return product.id}).indexOf(`${id}`);
            defect.splice(item_index, 1)
            sessionStorage.setItem('defect',JSON.stringify(defect));
            refresh();

        }
        function deleteAllItems() {
            sessionStorage.setItem('defect', JSON.stringify([]));
            refresh();
        }
        function addTodefect(id, name, price,image,description,slug,max) {
            if(!hasItemOndefect(id)){
                var defect = {};
                defect.id = id;
                defect.name = name;
                defect.price = price;
                defect.image = image;
                defect.slug = slug;
                defect.quantity = 1;
                defect.max = max;
                defect.description = description;
                let items = JSON.parse(sessionStorage.getItem('defect'));
                items.push(defect);
                sessionStorage.setItem('defect',JSON.stringify(items));
                refresh();
            }else{

            }
        }

        function upDateQuantity(item, input){
            let items = JSON.parse(sessionStorage.getItem('defect'));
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
            sessionStorage.setItem('defect',JSON.stringify(items));
            refresh();
        }

        function refresh(){
            let html = "";
            let total = 0;
            defect = JSON.parse(sessionStorage.getItem('defect'));
            for (let i = 0; i < defect.length; i++) {
                item = defect[i];
                html += "<tr>" +
                    "<td class='first-col'>"+item.name+"</td>" +
                    "<td><input readonly type='number' step='.01' min=0 value='"+item.price+"' onchange=upDatePrice('"+item.id+"',this.value) class='form-control'></td>" +
                    "<td><input  type='number' max="+item.max+" value='"+item.quantity+"' onchange=upDateQuantity('"+item.id+"',this.value) class='form-control'></td>" +
                    "<td>"+( item.quantity * item.price)+"</td>" +
                    "<td><button onclick=removeItem('"+item.id +"') type='button' class='btn btn-outline-light action-icon text-red'><span>@php echo __('general.Delete') @endphp</span> <i  class='mdi mdi-trash-can'></i></button>"+
                    "</tr>"

                total += ( item.quantity * item.price);
            }
            if(  $('#sales_body') === null){
            }else{
                $('#sales_body').html(html);
                $('#sales_total').val(total);
                $('#dataV').val(sessionStorage.getItem('defect'));
                if (defect.length == 0 || totalQuantity() == 0) {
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

            // Create an array of promises to handle the async operations
            let promises = items.map(item => {
                if (!hasItemOndefect(item.id) && item.quantity > 0) {
                    // Calculate the adjusted quantity for each item
                    return calculateAdjustedQuantity(item).then(adjusted_quantity => {
                        // Build the HTML once the adjusted quantity is calculated
                        html += '<tr>' +
                            '<td><img class="rounded-circle mr-3" src="' + item.image + '" height="32" />' + item.name + '</td>' +
                            '<td>' + item.price + '</td>' +
                            '<td>' + adjusted_quantity + '</td>' +
                            '<td>' +
                            '<span onclick=addTodefect("' + item.id + '","' + item.name.replace(/ /g, "&nbsp;") + '","' + item.price + '","","","","' + adjusted_quantity + '") class="btn btn-sm btn-primary rounded-circle">+</span>' +
                            '</td>' +
                            '</tr>';
                    });
                }
            });

            // Once all promises are resolved, update the HTML content
            Promise.all(promises).then(() => {
                if (html === "") {
                    html += "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td></tr>";
                }
                $('#product_body').html(html);
            });

            if(items.length == 0){
                html += "<tr><td colspan='4' align='center'>@php echo __('vendor/create_purchase_order.No Results found') @endphp</td> </tr>"
            }
            $('#product_body').html(html);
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

        function hasItemOndefect(item_id){
            let items = JSON.parse(sessionStorage.getItem('defect'));
            let exist = false;
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                if(item.id == item_id){
                    exist = true;
                }
            }
            return exist;
        }
        function upDatePrice(item, input){
            let items = JSON.parse(sessionStorage.getItem('defect'));
            const index = items.findIndex(x => x.id == item);
            if(input == 0){
            }else{
                if (index !== undefined){
                    items[index].price = input;
                }
            }
            sessionStorage.setItem('defect',JSON.stringify(items));
            refresh();
        }
        function totalQuantity(){
            let total = 0;
            let items = JSON.parse(sessionStorage.getItem('defect'));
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
