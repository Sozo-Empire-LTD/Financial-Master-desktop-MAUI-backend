@extends('layout.vendor')
@section('section')
    <x-bread stitle="Home" route="admin.business.all" title="Businesses" />
    <div class="row">
        <div class="col-xl-6">
            <div class="card-box">
                <div class="media mb-3">
                    <img class="d-flex mr-3 rounded-circle avatar-lg" src="{{ route('image.render', $org->logo) }}"
                        alt=" image">
                    <div class="media-body">
                        <h4 class="mt-0 mb-1">{{ $org->name }}</h4>
                        <p class="text-muted"><i class="mdi mdi-office-building"></i> {{ $org->short_name }}</p>
                        <x-status :status="$org->status" />

                        @if ($org->logged_by == \Auth::user()->id)
                            <a href="{{ route('user.org.edit', $org->slug) }}"
                                class="btn btn-md btn-success border-radius-fix mt-2">@lang('vendor/show.Edit Organisation Profile')</a>
                        @endif
                    </div>
                </div>

                <h5 class="mb-3 mt-4 text-uppercase bg-light p-2"><i class="mdi mdi-home mr-1"></i>@lang('vendor/show.Business Info')</h5>
                <div class="">
                    <h4 class="font-13 text-muted text-uppercase">@lang('vendor/show.About Organisation') :</h4>
                    <p class="mb-3">
                        {{ $org->about }}
                    </p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Organisation Type') :</h4>
                    <p class="mb-3">{{ $org->type->name }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Address') :</h4>
                    <p class="mb-3">{{ $org->address }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Phone') :</h4>
                    <p class="mb-3">{{ $org->phone }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Added') :</h4>
                    <p class="mb-3"> {{ $org->created_at->format('l d, M, Y') }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Updated') :</h4>
                    <p class="mb-3"> {{ $org->updated_at->format('l d, M, Y') }}</p>

                </div>
            </div> <!-- end card-box-->
        </div>
        <div class="col-xl-6">
            <div class="card-box">
                <div class="media mb-3">
                    <img class="d-flex mr-3 rounded-circle avatar-lg" src="{{ route('image.render', $org->owner->photo) }}"
                        alt="Generic placeholder image">
                    <div class="media-body">
                        <h4 class="mt-0 mb-1">{{ $org->owner->first_name }} {{ $org->owner->last_name }}</h4>
                        <p class="text-muted">@lang('vendor/show.Business Admin')</p>
                    </div>
                </div>

                <h5 class="mb-3 mt-4 text-uppercase bg-light p-2"><i
                        class="mdi mdi-account-circle mr-1"></i>@lang('vendor/show.Business Admin Info')</h5>
                <div class="">

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Gender') :</h4>
                    <p class="mb-3"> {{ $org->owner->gender }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Email') :</h4>
                    <p class="mb-3"> {{ $org->owner->email }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Phone') :</h4>
                    <p class="mb-3"> {{ $org->owner->phone }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('vendor/show.Address') :</h4>
                    <p class="mb-3"> {{ $org->owner->address }}</p>
                </div>

                <!-- settings.blade.php -->
                <div class="media mb-3">
                    <div class="media-body">
                        <a href="{{ route('report.preferences') }}" title="Edit roles" class="btn-sm btn-secondary">Report
                            Settings</a>
                    </div>
                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection
