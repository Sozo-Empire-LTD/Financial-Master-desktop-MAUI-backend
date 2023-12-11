@extends('layout.vendor')

@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection

@section('section')
    <x-bread stitle="Members" route="user.users.index" :title="$title" />

    <div class="row">
        <div class="col-xl-12 order-xl-1 order-2">

            <div class="card">
                <div class="card-body">

                    <div class="row mb-2">
                        <div class="col-sm-12 text-center">
                            <div class="text-sm-right col-sm-12 ">
                                @if (\Auth::user()->hasPermissionTo(get_b(), 'create_users'))
                                    <a href="#custom-modal" class="btn btn-danger waves-effect waves-light"
                                        data-animation="fadein" data-plugin="custommodal"title="Invite a new user to a shop"
                                        data-overlaycolor="#38414a"><i class="mdi mdi-plus-circle mr-1"></i>
                                        @lang('general.Invite User') </a>
                                @endif
                            </div>
                        </div><!-- end col-->
                    </div>

                    <table id="datatable-buttons" class="table table-responsive table-striped dt-responsive nowrap">
                        <thead>
                            <tr>
                                <th>SN</th>
                                <th>@lang('general.Name')</th>
                                <th>@lang('general.Phone')</th>
                                <th>@lang('general.Email')</th>
                                <th>@lang('general.Role')</th>
                                <th>@lang('general.Address')</th>
                                <th>@lang('general.Created Date')</th>
                                <th>@lang('general.Status')</th>
                                <th style="width: 85px;">@lang('general.Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach ($users as $k => $user)
                                    <td>
                                        {{ $k + 1 }}
                                    </td>
                                    <td class="table-user">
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
                                    <td>{{ $user->bRole(get_b())->role->name }}</td>
                                    <td>
                                        {{ $user->address }}
                                    </td>
                                    <td>
                                        {{ $user->b(get_b())->created_at->format('d/m/y') }}
                                    </td>
                                    <td>
                                        <x-status :status="$user->b(get_b())->status" />
                                    </td>
                                    <td>
                                        <a href="{{ route('user.view', $user->slug) }}" class="btn btn-sm btn-success">
                                            view</a>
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

    @if (\Auth::user()->hasPermissionTo(get_b(), 'create_users'))
        <div id="custom-modal" class="modal-demo">
            <button type="button" class="close" onclick="Custombox.modal.close();">
                <span>&times;</span><span class="sr-only">@lang('general.Close')</span>
            </button>
            <h4 class="custom-modal-title">Invite User</h4>
            <div class="custom-modal-text text-left">
                <form method="post" action="{{ route('user.inv.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="name">@lang('general.Name')</label>
                        <input type="text" class="form-control" required name="name" id="name"
                            placeholder="Enter full name">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">@lang('general.Email address')</label>
                        <input type="email" class="form-control" value="{{ old('email') }}" required name="email"
                            id="exampleInputEmail1" placeholder="Enter an email address">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">@lang('general.Role')</label>
                        <select class="form-control" name="role" required id="example-select">
                            <option selected disabled>--@lang('general.Select Role')--</option>
                            @foreach (\App\Roles::where('business_id', get_b())->get() as $role)
                                <option {{ old('role') == $role->id ? 'selected' : '' }}
                                    {{ request('role') == $role->slug ? 'selected' : '' }} value="{{ $role->id }}">
                                    {{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="example-textarea"> @lang('general.Message')</label>
                        <textarea class="form-control" name="message" rows="3">{{ old('message') }}</textarea>
                    </div>
                    <div class="text-right">
                        <button type="button" class="btn btn-danger waves-effect waves-light m-l-10"
                            onclick="Custombox.modal.close();">@lang('general.Cancel')</button>
                        <button type="submit" class="btn btn-success waves-effect waves-light">@lang('general.Send Invitation')</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection



@section('script')
    <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
    <script></script>
@endsection
