@extends('layout.vendor')
@section('section')
    <x-bread stitle="Roles" route="user.roles" :title="$title" />
    <div class="row">
        <div class="col-lg-12">
            <div class="card-box">
                <div class="row mb-2">

                    <div class="col-sm-12 text-center">
                        <div class="text-sm-right col-sm-12 ">
                            @if (\Auth::user()->hasPermissionTo(get_b(), 'create_roles'))
                                <a href="{{ route('user.roles.create') }}" class="btn btn-danger waves-effect waves-light"><i
                                        class="mdi mdi-plus-circle mr-1"></i>Add Role</a>
                                {{-- @if ($roles === ['Cashier', 'Attendant']) --}}
                                    <a href="" class="btn btn-primary waves-effect waves-light" data-toggle="modal"
                                        data-target="#splitSalesModal" data-toggle="tooltip"
                                        title="Get an Attendant and Cashier">
                                        <i class="mdi mdi-account-group mr-1"></i>Split Sales</a>
                                {{-- @endif --}}
                            @endif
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
                                        <a href="{{ route('user.users.index') }}?role={{ $role->slug }}"
                                            class="btn-sm btn-primary">Users</a>
                                        <a href="{{ route('user.permissions') }}?role={{ $role->slug }}"
                                            class="btn-sm btn-secondary">Permissions</a>
                                        <a href="{{ route('user.roles.edit', $role->slug) }}"
                                            class="btn-sm btn-danger">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $roles->links('vendor.pagination.default') }}
            </div>
        </div>



        <!-- Split Sales Modal -->

        <div class="modal fade" id="splitSalesModal" tabindex="-1" role="dialog" aria-labelledby="splitSalesModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="splitSalesModalLabel">Split Sales</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="splitSalesForm" action="{{ route('user.splitSales') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="cashierEmail">Cashier's Email:</label>
                                <input type="email" class="form-control" name="cashierEmail" required>
                            </div>
                            <div class="form-group">
                                <label for="attendantEmail">Attendant's Email:</label>
                                <input type="email" class="form-control" name="attendantEmail" required>
                            </div>
                            <button type="submit" class="btn btn-primary" id="splitSalesButton">Split</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </form>
                    </div>

                </div>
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
