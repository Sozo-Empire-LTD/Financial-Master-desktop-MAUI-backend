@extends('layout.vendor')

@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title"/>
    <form method="post" action="{{route('user.shop.categories.update', $category->slug)}}">
        @csrf
        <input type="hidden" name="_method" value="put">
        <div class="row">
            <div class="col-lg-12">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>
                    <div class="form-group mb-3">
                        <label for="product-name">@lang("general.Category Name") <span class="text-danger">*</span></label>
                        <input type="text" id="product-name"  value="{{old('name', $category->name)}}" name="name" class="form-control" placeholder="e.g : name">
                    </div>
                    <div class="form-group mb-3">
                        <label for="product-category">@lang("general.Parent Category") <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="category_id" id="product-category">
                            <option value="">@lang("general.Select")</option>
                            @foreach(\App\Business::find(get_b())->allCategories->where('type', $category->type)->where('parent', 1) as $parentCategory)
                                <option value="{{ $parentCategory->id }}" 
                                        {{ old('category_id', $category->category_id) == $parentCategory->id ? 'selected' : '' }}>
                                    {{ $parentCategory->name }}
                                </option>
                            @endforeach
                        </select>


                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description"> Description</label>
                        <textarea class="form-control"  name="description" id="product-description" rows="5" placeholder='@lang("general.Please enter description")'>{{old('description', $category->description)}}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                <a href="{{ route('user.shop.categories.index', ['type' => $category->type]) }}" 
                    type="button" 
                    class="btn w-sm btn-light waves-effect">
                        @lang("general.Cancel")
                    </a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                </div>
            </div>
        </div>
    </form>

@endsection
