@extends('layout.vendor')

@section('section')
    <x-bread stitle="Income" route="user.income.index" :title="$title" />

    <form onkeydown="return event.key != 'Enter';" method="put" action="#" enctype="multipart/form-data">
        <div class="row">
            @csrf
            {{-- Form entry --}}
            <div class="col-xl-5 order-xl-1 order-2x" id="form_body">
                <div class="card-box mb-2" id="expenses_form">
                    
                    <div class="form-group">
                        <label for="example-select">@lang('general.Income Category')</label>
                        <select class="form-control" name="liabilities_category" id="example-select">
                            <option selected disabled>--Select category--</option>
                            @foreach (\App\Business::find(get_b())->i_categories as $incomeCat)
                                <option value="{{ $incomeCat->id }}" id="category">{{ $incomeCat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="title" class="col-form-label">@lang('general.Title')
                            </label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="">
                        </div>

                        <div class="form-group col-md-6">
                            <label for="amount" class="col-form-label">@lang('general.Amount')</label>
                            <input type="number" step='0.01' name="amount" class="form-control" id="amount"
                                placeholder="">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="date" class="col-form-label">@lang('general.Date')</label>
                            <!--TODO: Set default date to today-->
                            <input type="date" name="date" id="date" class="form-control"
                                placeholder="yyyy-mm-dd">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="textarea">@lang('general.Note')</label>
                        <textarea class="form-control" name="comment" id="textarea" rows="5"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">@lang('general.Image')</label>
                         <div class="mt-3">
                        <input type="file" name="image" id="image" class="dropify" data-max-file-size="1M" />
                    </div>
</div>

                    <div class="row">
                        <div class="col-xl-5">
                            <div class="text-start mb-2 mt-3">
                                <span id="add-to-cart" class="btn btn-sm btn-primary waves-effect waves-light">Add to
                                    Cart</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div> <!-- end card body-->

            {{-- Cart section --}}
            <div class="col-xl-7 order-xl-2 order-1x">
                <div class="card-box">
                    <div class="row">
                        <div class="col-sm-6 align-content-center">
                            <h4 class="header-title mb-3">@lang('general.Income to Register')</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="div1">
                            <table class=" table mb-0">
                                <thead class="thead-dark">
                                    <tr class="trs">
                                        <th class="first-col">@lang('general.SN')</th>
                                        <th class="second-col">@lang('general.Category')</th>
                                        <th>@lang('general.Title')</th>
                                        <th>@lang('general.Amount') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                        <th>@lang('general.Date')</th>
                                        <th>@lang('general.Note')</th>
                                        <th>@lang('general.Image')</th>
                                        <th style="width: 125px;">@lang('general.Action')</th>

                                    </tr>
                                </thead>
                                <tbody id="income_body">

                                </tbody>
                            </table>
                        </div>
                    </div>

                </div> <!-- end card-box-->
            </div> <!-- end col -->

        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">`
                    <a href="{{ route('user.income.index') }}" type="button"
                        class="btn w-sm btn-light waves-effect">@lang('general.Cancel')</a>
                    <button id="deleteAll" type="button" class="btn w-sm btn-danger waves-effect waves-light">
                        @lang('general.Clear All')
                    </button>
                    <button id="submit" type="submit"
                        class="btn w-sm btn-success waves-effect waves-light">@lang('general.Save')</button>
                </div>
            </div> <!-- end col -->
        </div>
    </form>
@endsection

@section('script')
    <script>
       $(document).ready(function() {
           
            let cart = [];
            let imageStore = {};
            renderCart(cart);
            sessionStorage.removeItem("cart");

            $("#add-to-cart").click(function() {
                let category = $("#example-select option:selected").text();
                let category_id = $("#example-select option:selected").val();
                let title = $("#title").val() || category;
                let amount = $("#amount").val();
                let date = $("#date").val();
                let comment = $("#textarea").val();
                let image = $("#image")[0].files[0];

                if (category && amount && date) {
                    let id = Date.now();

                    // Store the image with the unique identifier
                    if (image) {
                        imageStore[id] = image;
                    }

                    let item = {
                        id: id,
                        category: category,
                        category_id: category_id,
                        title: title,
                        amount: amount,
                        date: date,
                        comment: comment || '',
                        image: image ? URL.createObjectURL(image) : null
                    };

                    cart.push(item);
                    sessionStorage.setItem("cart", JSON.stringify(cart));
                    renderCart(cart);

                    $("#example-select").val("");
                    $("#title").val("");
                    $("#amount").val("");
                    $("#date").val("");
                    $("#textarea").val("");
                    $("#image").val("");
                } else {
                    alert("Please fill in all required fields before adding to the cart.");
                }
            });

            $(document).on("click", ".delete-item", function() {
                let index = $(this).data("index");
                let item = cart.splice(index, 1)[0];
                delete imageStore[item.id];
                renderCart(cart);
                sessionStorage.setItem("cart", JSON.stringify(cart));
            });

            $("#deleteAll").click(function() {
                cart = [];
                imageStore = {};
                renderCart(cart);
                sessionStorage.removeItem("cart");
            });

            function renderCart(cart) {
                let html = "";
                for (let i = 0; i < cart.length; i++) {
                    let item = cart[i];
                    html += "<tr>" +
                        "<td>" + (i + 1) + "</td>" +
                        "<td>" + item.category + "</td>" +
                        "<td>" + item.title + "</td>" +
                        "<td>" + item.amount + "</td>" +
                        "<td>" + item.date + "</td>" +
                        "<td>" + item.comment + "</td>" +
                        "<td>" + (item.image ? "<img src='" + item.image + "' alt='No Image' width='50' />" : "No Image") + "</td>" +
                        "<td><button class='btn btn-outline-light text-red delete-item' data-index='" + i +
                        "'><span>@php echo __('general.Delete') @endphp</span> <i class='mdi mdi-trash-can'></i></button></td>" +
                        "</tr>";
                }
                $("#income_body").html(html);

                if (cart.length == 0) {
                    $('#deleteAll').addClass('d-none');
                    $('#submit').addClass('d-none');
                } else {
                    $('#deleteAll').removeClass('d-none');
                    $('#submit').removeClass('d-none');
                }
            }

            console.log(cart);

            $(document).on('click', '#submit', function(event) {
                event.preventDefault();
                let formData = new FormData();
                formData.append('_token', $('input[name="_token"]').val());
                formData.append('cart', JSON.stringify(cart));

                Object.keys(imageStore).forEach((id) => {
                    formData.append('images[' + id + ']', imageStore[id]);
                });

                $.ajax({
                    type: "POST",
                    url: "{{ route('user.shop.income.store') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.redirect_url) {
                          
                            window.location.href = response.redirect_url;
                        }
                    },
                    error: function(e) {
                        console.log(e);
                        alert('An error occurred while saving the incomes. Please try again.');
                    }
                });
            });
        });
    </script>
@endsection
