@extends('layout.vendor')

@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title"/>
    <div class="card-box">
        <button type="button" id="createParentCategoryBtn" class="btn btn-primary" data-toggle="modal" data-target="#createParentCategoryModal"> 
            @lang("general.Create Parent Category")
        </button>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="createParentCategoryModal" tabindex="-1" role="dialog" aria-labelledby="createParentCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createParentCategoryModalLabel">Create Parent Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="parentCategoryForm">
                        <div class="form-group">
                            <label for="category-name">Category Name</label>
                            <input type="text" class="form-control" id="category-name" name="category_name" required>
                        </div>
                        <div class="form-group">
                            <label for="category-description">Description</label>
                            <textarea class="form-control" id="category-description" name="category_description" rows="3"></textarea>
                        </div>

                        <input type="hidden" id="category-type" name="category_type" value="{{ $cattype }}">
                        </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveParentCategoryBtn">Save</button>
                </div>
            </div>
        </div>
    </div>

    <form method="post" action="{{route('user.shop.categories.store')}}">
        @csrf
        <input type="hidden" name="type" value="{{request('type')}}">
        <div class="card-box">
            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>
            <div class="row">
                <div class="col-lg-12">
                    <div id="categories"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <button type="button" id="addCategory" class="btn btn-primary">@lang("general.Add Category")</button>
                    <a href="{{route('user.shop.categories.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('script')
    <script>
       $('#saveParentCategoryBtn').on('click', function() {
        const categoryName = $('#category-name').val();
        const categoryDescription = $('#category-description').val();
        const categoryType = $('#category-type').val();
        
        $.ajax({
            url: "{{ route('categories.storeparent') }}",
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                categories: [ // Send categories as an array
                    {
                        name: categoryName,
                        description: categoryDescription,
                        parent: null,// Or set to appropriate parent ID
                        type: categoryType,
                    }
                ]
            },
            success: function(response) {
                $('#createParentCategoryModal').modal('hide');
                alert('Parent category created successfully!');
                // Refresh categories or update the UI accordingly
            },
            error: function(xhr) {
                console.error(xhr.responseText); // Log response for debugging
                if (xhr.status === 422) {
                    // If there are validation errors
                    const errors = JSON.parse(xhr.responseText).errors;
                    let errorMsg = 'Validation Errors:\n';
                    for (const key in errors) {
                        errorMsg += `${errors[key].join(', ')}\n`;
                    }
                    alert(errorMsg);
                } else {
                    alert('An error occurred while creating the parent category.');
                }
            }
        });
    });


        $('#addCategory').on('click', function (){
            addCategory("", "", null); // Initialize parentCategory as null when adding a new category
        });

        let categories = [];
        if (sessionStorage.getItem('categories_{{request('type')}}') === null) {
            sessionStorage.setItem('categories_{{request('type')}}', JSON.stringify(categories));
            addCategory("", "")
        }

        refresh();

        function addCategory(name, description, parentCategory) {
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            var category = {};
            category.name = name;
            category.description = description;
            category.parentCategory = parentCategory; // Assign the provided parentCategory value
            categories.push(category);
            sessionStorage.setItem('categories_{{request('type')}}', JSON.stringify(categories));
            refresh();
        }

        function refresh() {
            let html = "";
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            for (let i = 0; i < categories.length; i++) {
                category = categories[i];
                html += "<div class='row'>" + 
                    "<div class='col-lg-6'>" + 
                    "<div id='category" + i + "'>" +
                    "        <div class='d-flex flex-nowrap justify-content-between align-items-center'>" +
                    "            <div class='form-group mr-4 flex-grow-1 mb-3'>" +
                    "                <label for='product-name'>@php echo __('general.Category Name') @endphp <span class='text-danger'>*</span></label>" +
                    "                <div class='input-group'>" +
                    "                   <div class='w-100 input-group-append'>" +
                    "                       <input type='text' id='product-name' value='" + category.name + "' onchange='updateName(" + i + ", this.value)' name='name[]' class='form-control' placeholder='@php echo __('general.Name') @endphp'>" +
                    "                        <button onclick='deleteCategory(" + i + ")' class='btn btn-dark waves-effect waves-light' type='button'> @php echo __('general.Delete') @endphp</button>" +
                    "                    </div>" +
                    "               </div>" +
                    "            </div>" +
                    "            <button class='btn btn-default' type='button' data-toggle='collapse' data-target='#collapse" + i + "' aria-expanded='false' aria-controls='collapseExample'>" +
                    "                <i class='fa text-primary fa-plus-circle'></i></button>" +
                    "        </div>" +
                    "        <div class='collapse' id='collapse" + i + "'>" +
                    "            <div class='form-group mb-3'>" +
                    "                <label for='product-description'> Description</label>" +
                    "                <textarea class='form-control' name='description[]' id='product-description' onchange='updateDescription(" + i + ", this.value)' rows='5' placeholder='@php echo __('general.Please enter description') @endphp'>" + category.description +
                    "                </textarea>" +
                    "            </div>" +
                    "        </div>" +
                    "    </div>" +
                    "</div>" + 
                    "<div class='col-lg-6'>" + 
                    "    <div class='form-group mb-3'>" +
                    "        <label for='parent-category'> Parent Category  <span class='text-danger'>*</span></label>" +
                            "            <select class='form-control' name='parentCategory_" + i + "' id='parent-category" + i + "' onchange='updateParentCategory(" + i + ", this.value)'>"+
                    "            <option value='null'>Select Parent Category</option>";
                    
                    @foreach ($categories->where('parent', 1) as $category_type)
                        html += "<option value='{{ $category_type->id }}' " + 
                                (category.parentCategory == {{ $category_type->id }} ? "selected" : "") + 
                                ">{{ $category_type->name }}</option>";
                    @endforeach

                    html += "        </select>" +
                    "    </div>" +

                    "</div>" + 
                    "</div>";
            }

            $('#categories').html(html);
        }

        function deleteCategory(id) {
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            categories.splice(id, 1);
            sessionStorage.setItem('categories_{{request('type')}}', JSON.stringify(categories));
            refresh();
        }

        function updateName(id, name) {
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            category = categories[id];
            category.name = name;
            categories[id] = category;
            sessionStorage.setItem('categories_{{request('type')}}', JSON.stringify(categories));
            refresh();
        }

        function updateDescription(id, description) {
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            category = categories[id];
            category.description = description;
            categories[id] = category;
            sessionStorage.setItem('categories_{{request('type')}}', JSON.stringify(categories));
            refresh();
        }
        
        function updateParentCategory(index, parentCategory) {
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            category = categories[index]; // Fix: use the correct index variable
            category.parentCategory = parentCategory;
            categories[index] = category; // Fix: use the correct index variable
            sessionStorage.setItem('categories_{{request('type')}}', JSON.stringify(categories));
            refresh();
        }

        $(document).on('change', '[id^=parent-category]', function() {
            var categoryId = $(this).val(); // Get the selected parent category value
            var index = $(this).attr('id').replace('parent-category', ''); // Get the index of the category
            updateParentCategory(index, categoryId); // Call the updateParentCategory function
        });

        $(document).ready(function() {
            // Add event listener to the form submission
            $('form').submit(function(event) {
                let isValid = true;

                // Check if any name field is empty
                $('[name^=name]').each(function() {
                    if ($(this).val().trim() === '') {
                        // Prevent form submission
                        isValid = false;
                        // Show error message or perform any other action to indicate that name is required
                        alert('Please enter a name for all entries.');
                        return false; // Exit the loop early
                    }
                });

                if (!isValid) {
                    // Prevent form submission
                    event.preventDefault();
                } else {
                    // Clear sessionStorage if all parent categories and names are provided
                    sessionStorage.removeItem('categories_{{request('type')}}');
                }
            });
        });
    </script>
@endsection
