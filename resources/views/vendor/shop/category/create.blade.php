@extends('layout.vendor')

@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title"/>

    <form method="post" action="{{route('user.shop.categories.store')}}">
        @csrf
        <input type="hidden"name="type" value="{{request('type')}}">
        <div class="card-box">
            <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>
            <div class="row">
                <div class="col-lg-6">

                    <div id="categories">

                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button"id="addCategory" class="btn btn-primary"> @lang("general.Add Category")</button>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="">
                        <label for="category_id">@lang("general.Parent Category")</label>
                        <select class="form-control select2" name="category_id" id="category_id" required>
                            <option value="null">Select Parent Category</option>
                            @foreach (\App\InventoryCategory::where('type', $cat_type)->get() as $category_type)
                                <option value="{{ $category_type->id }}" id="category">{{ $category_type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <span id="parentCategoryError" class="text-danger"></span>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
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
            addCategory("","");
        });

        let categories = [];
        if(sessionStorage.getItem('categories_{{request('type')}}') === null){
            sessionStorage.setItem('categories_{{request('type')}}',JSON.stringify(categories));
            addCategory("","")
        }

        refresh();

        function addCategory(name, description){
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            var category = {};
            category.name = name;
            category.description = description;
            categories.push(category);
            sessionStorage.setItem('categories_{{request('type')}}',JSON.stringify(categories));
            refresh();
        }

        function refresh(){
            let html = "";
            categories = JSON.parse(sessionStorage.getItem('categories_{{request('type')}}'));
            for (let i = 0; i < categories.length; i++) {
                category = categories[i];
                html += "<div id='category"+i+"'>"+
                    "        <div class='d-flex flex-nowrap justify-content-between align-items-center'>"+
                    "            <div class='form-group mr-4 flex-grow-1 mb-3'>"+
                    "                <label for='product-name'>@php echo __('general.Category Name') @endphp <span class='text-danger'>*</span></label>"+
                    "                <div class='input-group'>" +
                    "                   <div class='w-100 input-group-append'>" +
                    "                       <input type='text' id='product-name' value='"+category.name+"' onchange='updateName("+i+", this.value)'   name='name[]' class='form-control' placeholder='@php echo __('general.Name') @endphp'>" +
                    "                        <button onclick='deleteCategory("+i+")' class='btn btn-dark waves-effect waves-light' type='button'> @php echo __('general.Delete') @endphp</button>" +
                    "                    </div>" +
                    "               </div>"+
                    "            </div>"+
                    "            <button class='btn btn-default' type='button' data-toggle='collapse' data-target='#collapse"+i+"' aria-expanded='false' aria-controls='collapseExample'>"+
                    "                <i class='fa text-primary fa-plus-circle'></i></button>"+
                    "        </div>"+
                    "        <div class='collapse' id='collapse"+i+"'>"+
                    "            <div class='form-group mb-3'>"+
                    "                <label for='product-description'> Description</label>"+
                    "                <textarea class='form-control'  name='description[]' id='product-description' onchange='updateDescription("+i+", this.value)' rows='5' placeholder='@php echo __('general.Please enter description') @endphp'>"+
                                        category.description+
                    "                </textarea>"+
                    "            </div>"+
                    "        </div>"+
                    "    </div>"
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

        // Form submission validation
        $('form').submit(function() {
            if ($('#category_id').val() === 'null') {
                $('#parentCategoryError').text('Please select a parent category');
                return false; // Prevent form submission
            }
        });
    </script>
@endsection
