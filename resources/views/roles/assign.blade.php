@extends('layout.vendor')
@section('section')
    <x-bread stitle="Roles" route="user.roles" title="Edit Role"/>

    <form class="new-added-form" method="post" action="{{route('user.roles.assign.post', $user->slug)}}">
        @csrf
        <div class="row">
            <div class="col-12 form-group">
                <label>Select User</label>
                <select name="user_id" class="select2 form-control" required>
                    @if($user != null)
                        <option {{($user->slug == request('user'))?'selected':''}} value="{{$user->id}}"> {{$user->first_name}} {{$user->last_name}}</option>
                    @else
                        <option value="">Please Select User</option>
                        @foreach(\App\Business::find(get_b())->members as $user)
                            @if(!$user->hasRole(get_b(), 'admin'))
                                <option {{($user->slug == request('user'))?'selected':''}} value="{{$user->id}}"> {{$user->first_name}} {{$user->last_name}}</option>
                            @endif
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-12 form-group">
                <label>Select Role</label>
                <select name="role_id" class="select2 form-control" required>
                    <option>Please Select Role</option>
                    @foreach(\App\Business::find(get_b())->roles as $role)
                        @if($role->slug != 'admin')
                            <option {{$user->hasRole(get_b(), $role->slug)?'selected':''}} value="{{$role->id}}">{{$role->name}}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-12 form-group mg-t-8">
                <button class="btn btn-md btn-danger border-radius-fix mt-2">@lang("general.Save")</button>
            </div>
        </div>
    </form>
@endsection
