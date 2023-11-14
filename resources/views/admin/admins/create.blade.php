@extends('layout.admin')
@section('section')
    <x-bread stitle="Admin" route="admin.account.index" :title="$title"/>

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
                <div class="px-4">
                    <h4 class="page-title my-2">@lang('general.Enter Admin Details')</h4>
                    <form method="post" action="{{route('admin.account.store')}}">
                        @csrf
                       <div class="row">
                           <div class="form-group col-sm-6">
                               <label for="firstname"> @lang('general.First Name')</label>
                               <input class="form-control" type="text" value="{{old('first_name')}}" name="first_name" placeholder="Enter your first name" required>
                           </div>
                           <div class="form-group col-sm-6">
                               <label for="lastname"> @lang('general.Last Name')</label>
                               <input class="form-control" type="text" value="{{old('last_name')}}" name="last_name" placeholder="Enter your last name" required>
                            </div>
                           <div class="form-group col-sm-6">
                               <label>@lang('general.Phone') (+23767....)</label>
                               <input class="form-control" type="number" value="{{old('phone')}}" name="phone" required placeholder="Enter your phone">
                           </div>
                           <div class="form-group col-sm-6">
                               <label>@lang('general.Email address')</label>
                               <input class="form-control" type="email" value="{{old('email')}}" name="email" required placeholder="Enter your email">
                           </div>
                           <div class="form-group col-sm-6">
                               <label for="password">@lang('general.Password')</label>
                               <input class="form-control" type="password" required id="password" name="password" placeholder="Enter your password">
                           </div>
                           <div class="form-group col-sm-6">
                               <label for="password">@lang('general.Confirm Password')</label>
                               <input class="form-control" type="password" required id="password" name="password_confirmation" placeholder="Enter your password">
                           </div>
                       </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="checkbox-signup">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="text-center mb-3">
                                    <a href="{{route('admin.account.index')}}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Save")</button>
                                </div>
                            </div> <!-- end col -->
                        </div>
                    </form>
                </div>
            </div> <!-- end card-box-->
        </div>
    </div>


@endsection
