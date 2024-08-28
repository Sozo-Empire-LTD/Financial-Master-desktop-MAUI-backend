@extends('layout.vendor')
@section('section')
    <x-bread stitle="Roles" route="user.roles.index" :title="$title" />
    <div class="row">
        <div class="col-lg-12">
            <div class="card-box">
                <div class="row mb-2">
                    <div class="col-sm-12 text-center">
                        <div class="text-sm-right col-sm-12 ">
                            @if (\Auth::user()->hasPermissionTo(get_b(), 'create_roles'))
                                <a href="{{ route('user.roles.create') }}" class="btn btn-danger waves-effect waves-light">
                                    <i class="mdi mdi-plus-circle mr-1"></i>Add Role
                                </a>

                                @php
                                    $allowb = \App\BusinessAllow::where('business_id', get_b())->first();
                                @endphp

                                @if($allowb && $allowb->split_sales === 'YES')
                                    <form action="{{ route('user.roles.splitSales') }}" class="d-inline-block" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary" data-toggle="tooltip" title="Get an Attendant and Cashier">
                                            <i class="mdi mdi-account-group mr-1"></i>Split Sales
                                        </button>
                                    </form>


                                    <form action="{{ route('user.roles.mergeSales') }}" class="d-inline-block" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" data-toggle="tooltip" title="Merge Sales">
                                            <i class="mdi mdi-account-arrow-left mr-1"></i>Merge Sales
                                        </button>
                                    </form>
                                @endif
                            @endif

                            <a href="{{ route('user.sales_report_tect') }}">
                                        <i class="fe-shopping-cart"></i>
                                        <span> @lang('general.Sales Report')</span>
                                    </a>
                        </div>
                    </div><!-- end col-->
                </div>

                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th align="start">Roles</th>
                                <th class="align-items-center justify-content-end">@lang('general.Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                <tr>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        <a href="{{ route('user.users.roleindex') }}?role={{ $role->slug }}" class="btn-sm btn-primary" title="View users">Users</a>
                                        <a href="{{ route('user.permissions', $role->slug) }}" title="View permissions" class="btn-sm btn-secondary">Permissions</a>
                                        <a href="{{ route('user.roles.edit', $role->slug) }}" title="Edit roles" class="btn-sm btn-danger">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $roles->links('vendor.pagination.default') }}
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <!-- Include Bootstrap JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <script>
            $(document).ready(function() {
                console.log('Script is running');
                $('[data-toggle="tooltip"]').tooltip();
            });
        </script>
    @endsection
