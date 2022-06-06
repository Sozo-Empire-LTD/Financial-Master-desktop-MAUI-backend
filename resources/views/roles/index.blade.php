@extends('layout.vendor')
@section('section')
    <x-bread stitle="Roles" route="user.roles" :title="$title"/>
    <div class="row">
        <div class="col-lg-12">
            <div class="card-box">
                <div class="row mb-2">

                    <div class="col-sm-12 text-center">
                        <div class="text-sm-right col-sm-12 ">
                            @if(\Auth::user()->hasPermissionTo(get_b(),'create_roles'))
                                <a href="{{route('user.roles.create')}}" class="btn btn-danger waves-effect waves-light" ><i class="mdi mdi-plus-circle mr-1"></i>Add Role</a>
                            @endif
                        </div>
                    </div><!-- end col-->
                </div>

                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th align="start">Roles</th>
                            <th align="right">@lang("general.Action")</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                             <tr>
                                <td>{{$role->name}}</td>
                                <td>
                                    <a href="{{route('user.users.index')}}?role={{$role->slug}}" class="btn-sm btn-primary">Users</a>
                                    <a href="{{route('user.permissions')}}?role={{$role->slug}}" class="btn-sm btn-secondary">Permissions</a>
                                    <a href="{{route('user.roles.edit',$role->slug)}}" class="btn-sm btn-danger">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{$roles->links('vendor.pagination.default') }}
            </div>
        </div>
    </div>
@endsection
