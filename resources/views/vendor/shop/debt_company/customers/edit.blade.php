@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="Customers" route="user.shop.customers.index" :title="$title"/>

    <form action="{{route('user.shop.customers.update', $item->id)}}" method="POST"  enctype="multipart/form-data">
        @csrf
        <input name="_method" value="put" type="hidden"/>
        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>

                    <div class="form-group mb-3">
                        <label for="customer-name">@lang("general.Customer Name") <span class="text-danger">*</span></label>
                        <input type="text" id="customer-name" value="{{old('name')?old('name'):$item->name}}" name="name" class="form-control" placeholder="@lang("general.Customer Name")">
                    </div>
                    <div class="form-group mb-3">
                        <label for="customer-percentage">@lang("general.Percentage") <span class="text-danger">*</span></label>
                        <input type="number" id="customer-percentage" min="1" max="100" value="{{old('percentage')?old('percentage'):$item->percentage}}" name="percentage" class="form-control" placeholder="@lang("general.Percentage")">
                    </div>

                </div> <!-- end card-box -->
            </div> <!-- end col -->

            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Extras")</h5>


                    <div class="form-group mb-3">
                        <label for="company-name">@lang("general.Companies")</label>
                        <select class="form-control select2" name="company" id="company-name">
                            <option>@lang("general.Select")</option>
                            @foreach($companies->orderBy('name')->get() as $company)
                                <option value="{{$company->id}}" {{($item->company_id== $company->id)?'selected':''}}>{{$company->name}}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a href="{{route('user.shop.products.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>

@endsection

@section('script')
    <script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
    <script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
    <script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
@endsection
