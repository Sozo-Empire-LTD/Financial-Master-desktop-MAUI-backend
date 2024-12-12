@extends('layout.vendor')



@section('section')
    <x-bread stitle="Income" route="user.income.index" :title="$title" />

   
    <button data-toggle="modal" data-target="#createBudgetSectionModal" class="btn mb-2 btn-primary">
        <span>Create New Budget Section</span>
    </button>
 

    <!-- Modal for Creating Budget Section -->
    <div class="modal fade" id="createBudgetSectionModal" tabindex="-1" role="dialog" aria-labelledby="createBudgetSectionModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createBudgetSectionModalLabel">Create Budget Section</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('budget-sections.store') }}">
                    @csrf
                    <div class="modal-body">
                        <!-- Budget Section Name -->
                        <div class="form-group">
                            <label for="name">Section Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <!-- Budget Section Type (Income or Expense) -->
                        <div class="form-group">
                            <label for="type">Type</label>
                            <select class="form-control" id="type" name="type" required>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>

                        <!-- Budget Section Business ID (automatically assigned) -->
                        <input type="hidden" name="business_id" value="{{ get_b() }}">

                        <!-- Add any other fields necessary -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    

    <form onkeydown="return event.key != 'Enter';" method="put" action="#" enctype="multipart/form-data">
    <div class="row">
        @csrf
        {{-- Form entry --}}
        <div class="col-xl-5 order-xl-1 order-2x" id="form_body">
            <div class="card-box mb-2" id="expenses_form">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="type-select">@lang('general.Select Type')</label>
                        <select class="form-control" id="type-select" name="type" required>
                            <option value="income" selected>Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="parent-category-select">@lang('general.Budget Group')</label>
                        <select class="form-control" name="parent_category" id="parent-category-select" required>
                            @foreach (\App\Business::find(get_b())->i_parent_categories as $incomeParentCat)
                                <option value="{{ $incomeParentCat->id }}">{{ $incomeParentCat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="category-select">@lang('general.Budget Name')</label>
                    <select class="form-control" name="liabilities_category" id="category-select" required>
                        @foreach (\App\Business::find(get_b())->i_norm_categories as $incomeCat)
                            <option value="{{ $incomeCat->id }}">{{ $incomeCat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="budget-section-select">@lang('general.Budget Section')</label>
                    <select class="form-control" name="budget_section" id="budget-section-select" required>
                        @foreach (\App\Business::find(get_b())->i_budgetSections as $incomeCat)
                            <option value="{{ $incomeCat->id }}">{{ $incomeCat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="amount" class="col-form-label">@lang('general.Amount')</label>
                        <input type="number" step="0.01" name="amount" class="form-control" id="amount" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="year" class="col-form-label">@lang('general.Year')</label>
                        <select name="year" id="year" class="form-control" required>
                            @for ($year = \Carbon\Carbon::now()->year; $year >= 1900; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="budget_code">@lang('general.Budget Code')</label>
                    <input type="text" name="budget_code" class="form-control" id="budget_code" required>
                </div>

                <div class="form-group">
                    <label for="textarea">@lang('general.Description')</label>
                    <textarea class="form-control" name="comment" id="textarea" rows="5" required></textarea>
                </div>

                <div class="form-group">
                    <div class="mt-3"></div>
                </div>

                <div class="row">
                    <div class="col-xl-5">
                        <div class="text-start mb-2 mt-3">
                            <span id="add-to-cart" class="btn btn-sm btn-primary waves-effect waves-light">
                                Add to Cart
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div> <!-- end card body -->

        {{-- Cart section --}}
        <div class="col-xl-7 order-xl-2 order-1x">
            <div class="card-box">
                <div class="row">
                    <div class="col-sm-6 align-content-center">
                        <h4 class="header-title mb-3">@lang('general.Budgets to Register')</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="div1">
                        <table class="table mb-0">
                            <thead class="thead-dark">
                                <tr class="trs">
                                    <th class="first-col">@lang('general.SN')</th>
                                    <th class="second-col">@lang('general.Type')</th>
                                    <th>@lang('general.Budget Group')</th>
                                    <th>@lang('general.Name')</th>
                                    <th>@lang('general.Budget Section')</th>
                                    <th>@lang('general.Budget Code')</th>
                                    <th>@lang('general.Budget')({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                    <th>@lang('general.Year')</th>
                                    <th>@lang('general.Description')</th>
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody id="income_body">
                                <!-- Cart items will be displayed here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->

    </div>

    <div class="row">
        <div class="col-12">
            <div class="text-center mb-3">
                <a href="{{ route('user.shop.budgeting.index') }}" type="button" class="btn w-sm btn-light waves-effect">
                    @lang('general.Cancel')
                </a>
                <button id="deleteAll" type="button" class="btn w-sm btn-danger waves-effect waves-light">
                    @lang('general.Clear All')
                </button>
                <button id="submit" type="submit" class="btn w-sm btn-success waves-effect waves-light">
                    @lang('general.Save')
                </button>
            </div>
        </div>
    </div>
</form>


    <!-- Hidden Print Section -->
    <div class="d-none">
        <div id="print" class="table-responsive print-content">
           
            <table style="font-size: 40px; font-family: monospace;" class="table table-bordered table-centered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th class="second-col">@lang('general.Type')</th>
                        <th>@lang('general.Budget Group')</th>
                        <th>@lang('general.Name') </th>
                        <th>@lang('general.Budget Section') </th>
                        <th>@lang('general.Budget Code') </th>
                        <th>@lang('general.Budget')({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                        <th>@lang('general.Year')</th>
                        <th>@lang('general.Description')</th>   
                    </tr>
                   
                </thead>
                <tbody id="print_body">
                    <!-- Print body content will be inserted here -->
                </tbody>
            </table>
            <div style="font-size: 40px; font-family: monospace; margin-top: 20px;">
                <p><b>@lang('general.Total'): <span id="print_total"></span></b></p>
            </div>
            
        </div>
    </div>

@endsection

@section('script')
    <script>
         $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            deleteAllItems();
            

            $('#deleteAll').on('click', function() {
                deleteAllItems();
            });
        });
      

        function deleteAllItems() {
            sessionStorage.setItem('cart', JSON.stringify([]));
            refresh();
        }

        function preparePrintContent(cart) {
            let printBody = "";
            let totalAmount = 0;

            for (let i = 0; i < cart.length; i++) {
                let item = cart[i];
                totalAmount += parseFloat(item.amount);
                printBody += "<tr>" +
                    "<td>" + item.type + "</td>" +
                    "<td>" + item.parent_category + "</td>" +
                    "<td>" + item.category + "</td>" +
                    "<td>" + item.budget_section + "</td>" +
                    "<td>" + item.budget_code + "</td>" +
                    "<td>" + item.amount + "</td>" +
                    "<td>" + item.year + "</td>" +
                    "<td>" + item.comment + "</td>" +
                    "</tr>";
            }

            $("#print_body").html(printBody);
            $("#print_total").text(totalAmount);
        }

        function printReceipt() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear + ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/xeus.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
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

        $(document).ready(function () {
            let cart = [];
            sessionStorage.removeItem("cart");

            renderCart(cart);

            // Add to Cart button click
            $("#add-to-cart").click(function () {
                let parent_category = $("#parent-category-select option:selected").text();
                let parent_category_id = $("#parent-category-select option:selected").val();
                let budget_section = $("#budget-section-select option:selected").text();
                let budget_section_id = $("#budget-section-select option:selected").val();
                let category = $("#category-select option:selected").text();
                let category_id = $("#category-select option:selected").val();
                let type_category = $("#type-select option:selected").text();
                let type_category_id = $("#type-select option:selected").val();
                let title = $("#category-select option:selected").text() || category;
                let title_id = $("#category-select option:selected").val();
                let budget_code = $("#budget_code").val();
                let amount = $("#amount").val();
                let year = $("#year").val();
                let comment = $("#textarea").val();

               
                if (category && amount && year && budget_code &&   !Number.isInteger(parent_category_id)&&
            
                    budget_section_id > 0 &&
                    parent_category_id > 0 &&
                    category_id > 0
                    ) {
                    let id = Date.now();

                    let item = {
                        id: id,
                        type: type_category,
                        type_category_id: type_category_id,
                        category: category,
                        category_id: category_id,
                        parent_category: parent_category,
                        parent_category_id: parent_category_id,
                        budget_code: budget_code,
                        budget_section: budget_section,
                        budget_section_id: budget_section_id,
                    
                        title_id: title_id,
                        amount: amount,
                        year: year,
                        comment: comment || "",
                    };

                    cart.push(item);
                    sessionStorage.setItem("cart", JSON.stringify(cart));
                    renderCart(cart);

                    // Reset fields
                    $("#type-select").val("");
                    $("#category-select").val("");
                    $("#amount").val("");
                    $("#year").val("");
                    $("#textarea").val("");
                } else {
                    alert("Please fill in all required fields before adding to the cart.");
                }
            });

            // Render Cart
            function renderCart(cart) {
                let html = "";
                for (let i = 0; i < cart.length; i++) {
                    let item = cart[i];
                    html +=
                        `<tr>
                            <td>${i + 1}</td>
                            <td>${item.type}</td>
                            <td>${item.parent_category}</td>
                            <td>${item.category}</td>
                            <td>${item.budget_section}</td>
                            <td>${item.budget_code}</td>
                            <td>${item.amount}</td>
                            <td>${item.year}</td>
                            <td>${item.comment}</td>
                            <td>
                                <button class="btn btn-outline-light text-red delete-item" data-index="${i}">
                                    <span>@php echo __('general.Delete') @endphp</span>
                                    <i class="mdi mdi-trash-can"></i>
                                </button>
                            </td>
                        </tr>`;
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

            // Submit Cart
            $(document).on("click", "#submit", function (event) {
                event.preventDefault();
                let formData = new FormData();
                formData.append("_token", $('input[name="_token"]').val());
                formData.append("cart", JSON.stringify(cart));

                

                $.ajax({
                    type: "POST",
                    url: "{{ route('user.shop.budgeting.store') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.redirect_url) {
                            // Redirect to the success page
                            window.location.href = response.redirect_url;
                        } else if (response.error) {
                            // Handle validation errors
                            alert(response.error);
                        } else {
                            // Default fallback if neither redirect nor error is provided
                            alert("Unexpected response. Please try again.");
                        }
                    },
                    error: function (e) {
                        if (e.status === 422) {
                            // Validation errors
                            let errors = e.responseJSON.errors || [e.responseJSON.error];
                            alert("Error: " + errors.join("\n"));
                        } else {
                            // Other errors
                            alert("An unexpected error occurred. Please try again.");
                        }
                    },
                });
            });


            // Remove item event
            $(document).on("click", ".delete-item", function () {
                let index = $(this).data("index");
                cart.splice(index, 1);
                sessionStorage.setItem("cart", JSON.stringify(cart));
                renderCart(cart);
            });
        });
    </script>
   <script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('type-select');
        const parentCategorySelect = document.getElementById('parent-category-select');
        const categorySelect = document.getElementById('category-select');
        const budgetSectionSelect = document.getElementById('budget-section-select');

        typeSelect.addEventListener('change', function () {
            const selectedType = this.value;
            let parentCategories = [];
            let categories = [];
            let budgetSections = [];

            // Fetching data based on the selected type
            if (selectedType === 'income') {
                parentCategories = @json(\App\Business::find(get_b())->i_parent_categories);
                categories = @json(\App\Business::find(get_b())->i_norm_categories);
                budgetSections = @json(\App\Business::find(get_b())->i_budgetSections);
            } else if (selectedType === 'expense') {
                parentCategories = @json(\App\Business::find(get_b())->x_parent_categories);
                categories = @json(\App\Business::find(get_b())->x_norm_categories);
                budgetSections = @json(\App\Business::find(get_b())->x_budgetSections);
            }

            // Clear and populate the parent category dropdown
            parentCategorySelect.innerHTML = '<option selected disabled>None</option>';
            parentCategories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                parentCategorySelect.appendChild(option);
            });

            // Clear and populate the budget section dropdown
            budgetSectionSelect.innerHTML = '<option selected disabled>None</option>';
            budgetSections.forEach(section => {
                const option = document.createElement('option');
                option.value = section.id;
                option.textContent = section.name;
                budgetSectionSelect.appendChild(option);
            });

            // Clear and populate the category dropdown
            categorySelect.innerHTML = '<option selected disabled>None</option>';
            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                categorySelect.appendChild(option);
            });
        });

        // Trigger change on page load to ensure the form is populated correctly based on the default selection
        typeSelect.dispatchEvent(new Event('change'));
    });
</script>

@endsection
