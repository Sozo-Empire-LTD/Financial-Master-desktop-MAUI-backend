@extends('layout.vendor')

@section('section')
    <x-bread stitle="Expense" route="user.expenses.index" :title="$title" />

    <form onkeydown="return event.key != 'Enter';" method="put" action="#">
        <div class="row">
            @csrf
            {{-- Form entry --}}
            <div class="col-xl-5 order-xl-1 order-2x" id="form_body">
                <div class="card-box mb-2" id="expenses_form">
                    <div class="form-group">
                        <label for="example-select">Expense Category</label>
                        <select class="form-control" name="expenses_category" id="example-select">
                            <option selected disabled>None</option>
                            @foreach (\App\Business::find(get_b())->x_categories as $expenseCat)
                                <option value="{{ $expenseCat->id }}" id="category">{{ $expenseCat->name }}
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
                            <h4 class="header-title mb-3">@lang('general.Expenses to Register')</h4>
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
                                <tbody id="expenses_body">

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
                    <a href="{{ route('user.expenses.index') }}" type="button"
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
    <!-- Hidden Print Section -->
    <div class="d-none">
        <div id="print" class="table-responsive print-content">
            <div style="font-size: 70px; font-weight: bold; font-family: monospace;">
                =======================================
            </div>
            <table style="font-size: 70px; font-family: monospace;" class="table table-bordered table-centered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>@lang('general.Category')</th>
                        <th>@lang('general.Title')</th>
                        <th>@lang('general.Amount')</th>
                        <th>@lang('general.Date')</th>
                        <th>@lang('general.Note')</th>
                    </tr>
                    <tr>
                        <th colspan="5">--------------------------------------</th>
                    </tr>
                </thead>
                <tbody id="print_body">
                    <!-- Print body content will be inserted here -->
                </tbody>
            </table>
            <div style="font-size: 70px; font-family: monospace; margin-top: 20px;">
                <p><b>@lang('general.Total'): <span id="total_amount"></span></b></p>
            </div>
            <div style="font-size: 70px; font-weight: bold; font-family: monospace;">
                =======================================
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        function renderPrintContent(cart) {
            let printHtml = "";
            let totalAmount = 0;

            for (let i = 0; i < cart.length; i++) {
                let item = cart[i];
                printHtml += "<tr>" +
                    "<td>" + item.category + "</td>" +
                    "<td>" + item.title + "</td>" +
                    "<td>" + item.amount + "</td>" +
                    "<td>" + item.date + "</td>" +
                    "<td>" + item.comment + "</td>" +
                    "</tr>";
                totalAmount += parseFloat(item.amount);
            }

            $("#print_body").html(printHtml);
            $("#total_amount").text(totalAmount.toFixed(2)); // Display the total amount
        }

        function printReceipt() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Your Company. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            w.document.write(printContents);
            w.document.write('<div style="font-size: 60px; font-family: monospace; margin-top: 20px;">');
            w.document.write('</div>');
            w.document.write(copyrightText);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }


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
                let totalAmount = 0; // Initialize the total amount variable

                for (let i = 0; i < cart.length; i++) {
                    let item = cart[i];
                    totalAmount += parseFloat(item.amount); // Add each item's amount to the total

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

                // Add a footer row to display the total amount
                html += "<tr class='font-weight-bold text-right'>" +
                    "<td class='text-center' colspan='3'>@php echo __('general.Total Expense') @endphp</td>" +
                    "<td colspan='1'>" + totalAmount.toFixed(2) + "</td>" + // Display total amount with 2 decimal places
                    "<td colspan='4'></td>" +
                    "</tr>";

                $("#expenses_body").html(html); // Update the table body with the generated rows

                // Show or hide buttons based on the cart length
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
                    url: "{{ route('user.expenses.store') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.redirect_url) {
                          
                            window.location.href = response.redirect_url;
                        }
                        renderPrintContent(cart); // Populate print section with cart items
                        printReceipt();
                    },
                    error: function(e) {
                        console.log(e);
                        alert('An error occurred while saving the expenses. Please try again.');
                    }
                });
            });
        });
    </script>
@endsection
