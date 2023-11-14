@extends('layout.admin')
@section('section')
    <x-bread stitle="Businesses" route="user.dashboard" :title="$title" />

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="filter mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"
                                    title="Filter results" type="button" data-toggle="collapse"
                                    data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="mdi mdi-filter"></i>
                                </button>
                                <div class="dropdown">
                                    <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                    <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                        <a class="dropdown-item"
                                            href="{{ route('admin.business.all', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.business.all', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.business.all', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.business.all', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                    </div>
                                </div>
                            </div>

                            <div class="">
                                <small>page {{ $businesses->currentPage() }} of {{ $businesses->total() }} result</small>
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('admin.business.all') }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="text" name="q" value="{{ $search['q'] }}"
                                            class="form-control form-control-sm" placeholder="@lang('general.Type here to search')...">
                                    </div>
                                    <div
                                        class="col-md-2 text-right d-flex align-items-end justify-content-end mt-3 mt-md-0">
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

                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->
@endsection
