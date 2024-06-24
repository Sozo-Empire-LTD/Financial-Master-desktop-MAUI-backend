@extends('layout.admin')
@section('section')
    <x-bread stitle="Home" route="user.users.index" :title="$title" />

    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-5">
                        <div class="avatar-lg rounded bg-soft-primary">
                            <i class="dripicons-wallet font-24 avatar-title text-primary"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span
                                    data-plugin="counterup">{{ \App\Business::where('status', 'active')->count() }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Active Businesses')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-5">
                        <div class="avatar-lg rounded bg-soft-success">
                            <i class="dripicons-basket font-24 avatar-title text-success"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span
                                    data-plugin="counterup">{{ \App\Business::where('business_type', '2')->where('status', 'active')->count() }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate"> @lang('general.Organisations')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-5">
                        <div class="avatar-lg rounded bg-soft-info">
                            <i class="dripicons-store font-24 avatar-title text-info"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span
                                    data-plugin="counterup">{{ \App\Business::where('business_type', '1')->where('status', 'active')->count() }}</span>
                            </h3>
                            <p class="text-muted mb-1 text-truncate"> @lang('general.Businesses')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-5">
                        <div class="avatar-lg rounded bg-soft-warning">
                            <i class="dripicons-user-group font-24 avatar-title text-warning"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ \App\User::count() }}</span></h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Users')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->
    </div>
    <!-- end row -->


    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">

                <div class="filter mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <div class="d-flex align-items-center">
                            <h4 class="header-title mr-3">@lang('general.New Businesses')</h4>
                            <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"
                                title="Filter results" type="button" data-toggle="collapse" data-target="#collapseFilter"
                                aria-expanded="false" aria-controls="collapseFilter">
                                <i class="mdi mdi-filter"></i>
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false"> {{ $search['limit'] ?: 20 }} <i
                                        class=" ml-2 fa fa-angle-down"></i></button>
                                <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                    <a class="dropdown-item"
                                        href="{{ route('admin.dashboard', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                    <a class="dropdown-item"
                                        href="{{ route('admin.dashboard', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                    <a class="dropdown-item"
                                        href="{{ route('admin.dashboard', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                    <a class="dropdown-item"
                                        href="{{ route('admin.dashboard', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                </div>
                            </div>
                        </div>

                        <div class="">
                            <small>page {{ $businesses->currentPage() }} of {{ $businesses->lastPage() }} result</small>
                        </div>
                    </div>

                    <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                        <form action="{{ route('admin.dashboard') }}">
                            <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                            <div class="row">
                                <div class="col-md-10">
                                    <input type="text" name="q" value="{{ $search['q'] }}"
                                        class="form-control form-control-sm" placeholder="@lang('general.Type here to search')...">
                                </div>
                                <div class="col-md-2 text-right d-flex align-items-end justify-content-end mt-3 mt-md-0">
                                    <button class="btn btn-danger btn-sm" type="submit">@lang('general.Filter')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-centered table-striped" id="products-datatable">
                        <thead>
                            <tr>

                                <th>@lang('general.Business Name')</th>
                                <th>@lang('general.Phone')</th>
                                <th>@lang('general.Email')</th>
                                <th>@lang('general.Location')</th>
                                <th>@lang('general.Created Date')</th>
                                <th>@lang('general.Status')</th>
                                <th style="width: 85px;">@lang('general.Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($businesses as $business)
                                <tr>
                                    <td class="table-user">
                                        <img src="{{ route('image.render', $business->logo) }}" alt="table-user"
                                            class="mr-2 rounded-circle">
                                        <a href="{{ route('admin.business.status', $business->slug) }}"
                                            class="text-body font-weight-semibold">{{ $business->name }}</a>
                                    </td>
                                    <td>
                                        {{ $business->phone }}
                                    </td>
                                    <td>
                                        {{ $business->email }}
                                    </td>
                                    <td>
                                        {{ $business->address }}
                                    </td>
                                    <td>
                                        {{ $business->created_at->format('d/m/y') }}
                                    </td>
                                    <td>
                                        <x-status :status="$business->status" />
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.business.status', $business->slug) }}"
                                            class="action-icon"> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $businesses->links('vendor.pagination.default') }}

            </div> <!-- end card-box-->
        </div> <!-- end col-->
    </div>
    <!-- end row-->
@endsection
