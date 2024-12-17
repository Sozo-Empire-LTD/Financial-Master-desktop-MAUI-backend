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
                        <input type="hidden" name="deleted_plan_ids" id="deleted-plan-ids" value="">

                        @foreach($servicePlans as $plan)
                                <input type="hidden" name="plan_ids[]" value="{{ $plan->id }}">
                                <div class="input-group mb-2">
                                    <input type="text" name="plan_names[]" value="{{ old('plan_names.' . $plan->id, $plan->name) }}" class="form-control" placeholder="Plan name">
                                    <input type="number" name="plan_prices[]" value="{{ old('plan_prices.' . $plan->id, $plan->price) }}" class="form-control ml-2" placeholder="Plan price">
                                    <select name="plan_durations[]" class="form-control ml-2">
                                        <option value="Minutely" {{ old('plan_durations.' . $plan->id, $plan->duration) == 'Minutely' ? 'selected' : '' }}>Minutely</option>
                                        <option value="Hourly" {{ old('plan_durations.' . $plan->id, $plan->duration) == 'Hourly' ? 'selected' : '' }}>Hourly</option>
                                        <option value="Daily" {{ old('plan_durations.' . $plan->id, $plan->duration) == 'Daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="Monthly" {{ old('plan_durations.' . $plan->id, $plan->duration) == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                        <option value="Yearly" {{ old('plan_durations.' . $plan->id, $plan->duration) == 'Yearly' ? 'selected' : '' }}>Yearly</option>
                                    </select>
                                    <!-- <input type="text" name="plan_locations[]" value="{{ old('plan_locations.' . $plan->id, $plan->location) }}" class="form-control ml-2" placeholder="Location"> -->
                                    <div class="input-group-append">
                                       <!-- Updated remove button -->
                                        <button class="btn btn-danger remove-plan" type="button" data-id="{{ $plan->id }}">-</button>

                                    </div>
                                </div>
                            @endforeach

                        </div>
                        <!-- Add button for more plans -->
                        <div class="input-group-append">
                            <button type="button" class="btn btn-success add-plan">+ Add Another Plan</button>
                        </div>
                    </div>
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

                   <!-- Locations Section -->
                    <div class="form-group mb-3">
                        <label for="locations">Locations <span class="text-danger">*</span></label>
                        <select class="selectpicker show-tick border border-4 mt-2 rounded" multiple
                            data-style="btn-white text-dark" data-live-search="true"
                            name="locations[]" id="locations" data-width="100%"
                            data-live-search-placeholder="Search Locations">

                            @php
                                // Get the array of selected location IDs from the service
                                $selectedLocations = !empty($service->locations) ? explode(',', $service->locations) : [];

                                // Fetch all location categories for the dropdown
                                $allLocations = \App\Category::where('business_id', get_b())
                                                ->where('type', 'location')
                                                ->where('parent', 0)
                                                ->get();
                            @endphp

                            @foreach ($allLocations as $location)
                                <option value="{{ $location->id }}" 
                                    @if(in_array($location->id, $selectedLocations)) selected @endif>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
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
            // Handle adding more service plan fields
            document.querySelector('.add-plan').addEventListener('click', function () {
                const servicePlanFields = document.getElementById('service-plan-fields');
                const newPlanGroup = `
                    <div class="input-group mb-2">
                        <input type="text" name="new_plan_names[]" class="form-control" placeholder="Service Plan Name" required>
                        <input type="number" name="new_plan_prices[]" class="form-control ml-2" placeholder="Service Plan Price" required>
                        <select name="new_plan_durations[]" class="form-control ml-2" required>
                            <option value="">Select Duration</option>
                            <option value="Minutely">Minutely</option>
                            <option value="Hourly">Hourly</option>
                            <option value="Daily">Daily</option>
                            <option value="Monthly">Monthly</option>
                            <option value="Yearly">Yearly</option>
                        </select>
                      
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-plan" type="button">-</button>
                        </div>
                    </div>`;
                servicePlanFields.insertAdjacentHTML('beforeend', newPlanGroup);
            });

           // Handle removing service plan fields
        document.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('remove-plan')) {
                const planId = e.target.getAttribute('data-id');

                // Check if there's a hidden input to track deleted plans
                let deletedPlanInput = document.getElementById('deleted-plan-ids');
                if (!deletedPlanInput) {
                    deletedPlanInput = document.createElement('input');
                    deletedPlanInput.type = 'hidden';
                    deletedPlanInput.name = 'deleted_plan_ids';
                    deletedPlanInput.id = 'deleted-plan-ids';
                    document.querySelector('form').appendChild(deletedPlanInput);
                }

                // Add the plan ID to the deleted plan array
                if (planId) {
                    console.log('Deleted Plan ID:', planId);
                    // Append the ID and ensure there are no trailing commas
                    const currentValue = deletedPlanInput.value.split(',').filter(Boolean); // Remove empty values
                    if (!currentValue.includes(planId)) {
                        currentValue.push(planId);
                    }
                    deletedPlanInput.value = currentValue.join(','); // Update the input value
                }

                e.target.closest('.input-group').remove(); // Remove the plan input group
            }
        });


            // Handle adding more location fields
            document.querySelector('.add-location').addEventListener('click', function () {
                const locationFields = document.getElementById('location-fields');
                const newLocationGroup = `
                    <div class="input-group mb-2">
                        <input type="text" name="locations[]" class="form-control" placeholder="Location" required>
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-location" type="button">-</button>
                        </div>
                    </div>`;
                locationFields.insertAdjacentHTML('beforeend', newLocationGroup);
            });

            // Handle removing location fields
            document.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-location')) {
                    e.target.closest('.input-group').remove();
                }
            });

        });

        function disableSubmitButton() {
            const submitButton = document.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = 'Processing...';
            submitButton.form.submit();
        }
    </script>

    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
@endsection
