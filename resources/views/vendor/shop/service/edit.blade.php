@extends('layout.vendor')

@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('section')
    <x-bread stitle="Services" route="user.shop.services.index" :title="$title"/>

    <form action="{{ route('user.shop.services.update', $service->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Include this to use the PUT method for the update -->

        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">General</h5>

                    <div class="form-group mb-3">
                        <label for="service-name">Service Name <span class="text-danger">*</span></label>
                        <input type="text" id="service-name" value="{{ old('name', $service->name) }}" name="name" class="form-control" placeholder="e.g : Web Development">
                    </div>

                    <div class="form-group mb-3">
                        <label for="service-description">Please enter description</label>
                        <textarea class="form-control" name="description" id="service-description" rows="5">{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-category">@lang("general.Categories") <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="category" id="product-category">
                            <option value="">@lang("general.Select")</option>
                            @foreach(\App\Business::find(get_b())->categoriesserv as $category)
                                <option value="{{$category->id}}"  {{($service->category_id== $category->id)?'selected':''}} >{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Service Plans Section -->
                    <div class="form-group mb-3">
                        <label for="service-plans">Service Plans <span class="text-danger">*</span></label>
                        <div id="service-plan-fields">
                            @foreach($servicePlans as $plan)
                                <div class="input-group mb-2">
                                    <input type="text" name="service_plans[{{ $plan->id }}][name]" value="{{ old('service_plans.' . $plan->id . '.name', $plan->name) }}" class="form-control" placeholder="Plan name">
                                    <input type="number" name="service_plans[{{ $plan->id }}][price]" value="{{ old('service_plans.' . $plan->id . '.price', $plan->price) }}" class="form-control ml-2" placeholder="Plan price">
                                    <input type="text" name="service_plans[{{ $plan->id }}][duration]" value="{{ old('service_plans.' . $plan->id . '.duration', $plan->duration) }}" class="form-control ml-2" placeholder="Duration">
                                    <input type="text" name="service_plans[{{ $plan->id }}][location]" value="{{ old('service_plans.' . $plan->id . '.location', $plan->location) }}" class="form-control ml-2" placeholder="Location">
                                    <div class="input-group-append">
                                        <button class="btn btn-danger remove-plan" type="button" data-id="{{ $plan->id }}">-</button>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Add button for more plans -->
                            <div class="input-group mb-2">
                                <input type="text" name="new_service_plans[][name]" class="form-control" placeholder="New Plan name">
                                <input type="number" name="new_service_plans[][price]" class="form-control ml-2" placeholder="New Plan price">
                                <input type="text" name="new_service_plans[][duration]" class="form-control ml-2" placeholder="New Plan duration">
                                <input type="text" name="new_service_plans[][location]" class="form-control ml-2" placeholder="New Plan location">
                                <div class="input-group-append">
                                    <button class="btn btn-success add-plan" type="button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Extras Section -->
                   

                </div>

              
        </div>
        <div class="col-lg-6">
                        <div class="card-box">
                            <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Extras")</h5>

                            <div class="form-group mb-3">
                                <label for="product-description">@lang("general.BarCode")</label>
                                <input class="form-control" value="{{ old('code', $service->code) }}" type="number" name="code" id="min-product" placeholder="@lang("general.BarCode")">
                            </div>

                            <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Product Images")</h5>
                            <div class="mt-3">
                                <input type="file" name="image" class="dropify" data-max-file-size="1M" />
                                <p class="text-muted text-center mt-2 mb-0">@lang("vendor/shop/purchase/index.Max File size"): 1M</p>
                            </div>
                        </div>
                    </div>
            </div>

        <div class="row">
            <div class="col-12 text-center">
                <a href="{{ route('user.shop.services.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-success">Save Changes</button>
            </div>
        </div>
    </form>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle dynamic fields for plans, location, and duration

            document.querySelector('.add-plan').addEventListener('click', function () {
                let planFields = document.getElementById('service-plan-fields');
                let newPlanInput = `
                    <div class="input-group mb-2">
                        <input type="text" name="new_service_plans[][name]" class="form-control" placeholder="New Plan name">
                        <input type="number" name="new_service_plans[][price]" class="form-control ml-2" placeholder="New Plan price">
                        <input type="number" name="new_service_plans[][duration]" class="form-control ml-2" placeholder="New Plan duration">
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-plan" type="button">-</button>
                        </div>
                    </div>`;
                planFields.insertAdjacentHTML('beforeend', newPlanInput);
            });

            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-plan')) {
                    e.target.closest('.input-group').remove();
                }
                if (e.target && e.target.classList.contains('remove-location')) {
                    e.target.closest('.input-group').remove();
                }
                if (e.target && e.target.classList.contains('remove-duration')) {
                    e.target.closest('.input-group').remove();
                }
            });
        });
    </script>
@endsection
