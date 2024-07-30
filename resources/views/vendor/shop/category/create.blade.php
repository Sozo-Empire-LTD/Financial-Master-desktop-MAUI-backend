@extends('layout.vendor')

@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title"/>

    <form method="post" action="{{route('user.shop.categories.store')}}">
        @csrf
        <input type="hidden"name="type" value="{{request('type')}}">
        <div class="card-box">
            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>
            <div class="row">
                <div class="col-lg-12">
                    <div id="categories">

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">

                    <button type="button"id="addCategory" class="btn btn-primary"> @lang("general.Add Category")</button>

                    <a href="{{route('user.shop.categories.index')}}"type="button"class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit"class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('script')
    <script>

       $('#addCategory').on('click', function (){
            addCategory("", "", null); // Initialize parentCategory as null when adding a new category
        });

        let categories = [];
        if(sessionStorage.getItem('categories_{{request('type')}}') === null){
            sessionStorage.setItem('categories_{{request('type')}}',JSON.stringify(categories));
            addCategory("","")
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
                html += "<div class='row'>" + // Add a row for each category
                    "<div class='col-lg-6'>" + // Category entry div
                    "<div id='category" + i + "'>" +
                    "        <div class='d-flex flex-nowrap justify-content-between align-items-center'>" +
                    "            <div class='form-group mr-4 flex-grow-1 mb-3'>" +
                    "                <label for='product-name'>@php echo __('general.Category Name') @endphp <span class='text-danger'>*</span></label>" +
                    "                <div class='input-group'>" +
                    "                   <div class='w-100 input-group-append'>" +
                    "                       <input type='text' id='product-name' value='" + category.name + "' onchange='updateName(" + i + ", this.value)'   name='name[]' class='form-control' placeholder='@php echo __('general.Name') @endphp'>" +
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
                    "                <textarea class='form-control'  name='description[]' id='product-description' onchange='updateDescription(" + i + ", this.value)' rows='5' placeholder='@php echo __('general.Please enter description') @endphp'>" + category.description +
                    "                </textarea>" +
                    "            </div>" +
                    "        </div>" +
                    "    </div>" +
                    "</div>" + // End of Category entry div
                    "<div class='col-lg-6'>" + // Parent Category section div
                    "    <div class='form-group mb-3'>" +
                    "        <label for='parent-category'> Parent Category  <span class='text-danger'>*</span></label>" +
                    "       <select class='form-control' name='parentCategory_" + i + "' id='parent-category" + i + "' onchange='updateParentCategory(" + i + ", this.value)'>"+
                    "            <option value='null'>Select Parent Category</option>";
                                // Loop to add options for parent categories
                                @foreach ($categories as $category_type)
                                html += "<option value='{{ $category_type->id }}' id='category'>{{ $category_type->name }}</option>";
                                @endforeach
                                html += "        </select>" +
                    "    </div>" +
                    "</div>" + // End of Parent Category section div
                    "</div>"; // End of row
            }

            $('#categories').html(html);
        }



        function deleteCategory(id){
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            categories.splice(id, 1);
            sessionStorage.setItem('categories_{{request('type')}}',JSON.stringify(categories));
            refresh();
        }

        function updateName(id, name){
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            category = categories[id];
            category.name = name;
            categories[id] = category;
            sessionStorage.setItem('categories_{{request('type')}}',JSON.stringify(categories));
            refresh();
        }

        function updateDescription(id, description){
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            category = categories[id];
            category.description = description;
            categories[id] = category;
            sessionStorage.setItem('categories_{{request('type')}}',JSON.stringify(categories));
            refresh();
        }
        function updateParentCategory(index, parentCategory) {
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            category = categories[id];
            category.parentCategory = parentCategory;
            categories[id] = category;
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

                // TODO: Add paraent categories before making use of this funtion.
                // Check if any parent category is null

                // if ($('[id^=parent-category]').filter(function() {
                //     return $(this).val() === 'null';
                // }).length >= 0) {
                //     // Prevent form submission
                //     isValid = true;
                //     // Show error message or perform any other action to indicate that parent category is required
                //     alert('Please its advice to select parent category for all entries.');
                // }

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
