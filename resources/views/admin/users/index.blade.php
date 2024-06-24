@extends('layout.admin')

@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection

@section('section')
    <x-bread stitle="Admin" route="admin.users.all" :title="$title" />

    <div class="row">
        <div class="col-xl-12 order-xl-1 order-2">

            <div class="card">
                <div class="card-body">
                    <div class="filter mb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="d-flex mb-2">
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
                                            href="{{ route('admin.users.all', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.users.all', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.users.all', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.users.all', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                    </div>
                                </div>
                            </div>

                            <div class="">
                                <small>page {{ $users->currentPage() }} of {{ $users->lastPage() }} result</small>
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('admin.users.all') }}">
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

                    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                        <thead>
                            <tr>
                                <th>@lang('general.Name')</th>
                                <th>@lang('general.Phone')</th>
                                <th>@lang('general.Email')</th>
                                <th>@lang('general.Location')</th>
                                <th>@lang('general.Created Date')</th>
                                <th style="width: 85px;">@lang('general.Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach ($users as $user)
                                    <td class="table-user">
                                        <img src="{{ route('image.render', $user->photo) }}" alt="table-user"
                                            class="mr-2 rounded-circle">
                                        <a href="javascript:void(0);"
                                            class="text-body font-weight-semibold">{{ ucwords($user->first_name) }}
                                            {{ ucwords($user->last_name) }}</a>
                                    </td>
                                    <td>
                                        {{ $user->phone }}
                                    </td>
                                    <td>
                                        {{ $user->email }}
                                    </td>
                                    <td>
                                        {{ $user->address }}
                                    </td>
                                    <td>
                                        {{ $user->created_at->format('d/m/y') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.users.status', $user->slug) }}" class="action-icon"> <i
                                                class="mdi mdi-arrow-right"></i></a>
                                    </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $users->links('vendor.pagination.default') }}
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div> <!-- end col -->
    <!-- end row -->
@endsection
