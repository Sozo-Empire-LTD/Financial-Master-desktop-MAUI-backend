@extends('layout.vendor')
@section('section')
    <x-bread stitle="Roles" route="user.roles" title="Edit Role"/>

    <form action="{{route('user.roles.update', $role->slug)}}" method="post" class="row">
        @csrf
        <div class="col-lg-8">
            <div class="card-box">
                <h4 class="header-title mb-3">Select Permissions</h4>
                <div class="row">
                    <div class="form-group col-sm-12">
                        <div class="custom-control custom-checkbox  ">
                            <input type="checkbox" class="custom-control-input" id="select-all">
                            <label class="custom-control-label font-weight-bold" for="select-all">Check all</label>
                        </div>
                    </div>
                    @foreach(\App\Permission::all() as $perm)
                        <div class="form-group col-sm-2 col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input {{($permissions->contains($perm))?'checked':''}} type="checkbox" class="custom-control-input toggle" value="{{$perm->id}}" name="permissions[]" id="{{$perm->slug}}">
                                <label class="custom-control-label font-weight-normal" for="{{$perm->slug}}">{{$perm->name}}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div> <!-- end card-box-->
        <div class="col-lg-4">
            <div class="card-box mb-2">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="phone-number-1" class="col-form-label">@lang("general.Name")</label>
                                <input type="text" name="name" value="{{old('name', $role->name)}}" required class="form-control"  placeholder="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="example-textarea">Note/Comment</label>
                            <textarea class="form-control"  required name="description" id="example-textarea" rows="5">
                                {{old('description', $role->description)}}
                            </textarea>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12 text-center">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save Role</button>
                    </div>
                </div>
            </div>
        </div>

    </form> <!-- end col -->
@endsection
@section('extrascript')
    $('#select-all').click(function(event) {
    var $that = $(this);
    $(':checkbox').each(function() {
    this.checked = $that.is(':checked');
    });
    });
@endsection
