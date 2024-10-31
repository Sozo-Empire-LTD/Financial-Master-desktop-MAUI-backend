@extends('layout.admin')
@section('section')
    <x-bread stitle="Admin" route="admin.users.all" :title="$title" />

    <div class="row">
        <div class="col-xl-4">
            <div class="card-box">
                <div class="media mb-3">
                    <img class="d-flex mr-3 rounded-circle avatar-lg" src="{{ route('image.render', $user->photo) }}"
                        alt="Generic placeholder image">
                    <div class="media-body">
                        <h4 class="mt-0 mb-1">{{ ucwords($user->first_name) }} {{ ucwords($user->last_name) }}</h4>
                        <p class="text-muted">User</p>
                    </div>
                </div>

                <h5 class="mb-3 mt-4 text-uppercase bg-light p-2"><i class="mdi mdi-account-circle mr-1"></i> Personal
                    Information</h5>
                <div class="">
                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Gender') :</h4>
                    <p class="mb-3"> {{ $user->gender }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Email') :</h4>
                    <p class="mb-3"> {{ $user->email }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Phone') :</h4>
                    <p class="mb-3"> {{ $user->phone }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Address') :</h4>
                    <p class="mb-3"> {{ $user->address }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Status') :</h4>
                    <p class="mb-3"> {{ $user->status }}</p>
                </div>

                <div class="">
                    <img class="d-flex" style="height:auto; width:100%; margin:10px;" 
                        src="{{ $user->id_front ? route('image.render', $user->id_front) : asset('images/placeholder.png') }}"
                        alt="Front of ID Card">
                </div>
                <div class="">
                    <img class="d-flex" style="height:auto; width:100%; margin:10px;" 
                        src="{{ $user->id_back ? route('image.render', $user->id_back) : asset('images/placeholder.png') }}"
                        alt="Back of ID Card">
                </div>
                <div class="">
                    <img class="d-flex" style="height:auto; width:100%; margin:10px;" 
                        src="{{ $user->verify_photo ? route('image.render', $user->verify_photo) : asset('images/placeholder.png') }}"
                        alt="Verification Photo">
                </div>


                <div style="display:flex; width:100%; ">
                <form  method="POST" action="{{ route('admin.users.verifyuse', $user->id) }}">
                    @csrf
                    @method('PATCH')
                    <button  type="submit" class="btn m-2 btn-success">Verify</button>
                </form>
                @if($user->status != "suspended")
                <form method="POST" action="{{ route('admin.users.verifyause', $user->id) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn m-2 btn-danger">Suspend</button>
                </form>
                @else
                <form method="POST" action="{{ route('admin.users.verifyausea', $user->id) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn m-2 btn-success">Restore</button>
                </form>

                @endif

                </div>
              



            </div> <!-- end card-box-->
        </div>
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="page-title">@lang('general.Businesses')</h4>
                    <div class="table-responsive">
                        <table class="table table-centered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>@lang('general.Organisation')</th>
                                    <th>@lang('general.Phone')</th>
                                    <th>@lang('general.Email')</th>
                                    <th>@lang('general.Address')</th>
                                    <th>@lang('general.Created Date')</th>
                                    <th style="width: 82px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($businesses as $business)
                                    <tr>
                                        <td class="table-user">
                                            <img src="{{ route('image.render', $business->logo) }}" alt="table-user"
                                                class="mr-2 rounded-circle">
                                            <a href="javascript:void(0);"
                                                class="text-body font-weight-semibold">{{ $business->name }}</a>
                                        </td>
                                        <td>
                                            {{ $business->phone }}<br> {{ $business->phone2 }}
                                        </td>
                                        <td>
                                            {{ $business->email }}
                                        </td>
                                        <td>
                                            {{ $business->addresss }}
                                        </td>
                                        <td>
                                            {{ $business->created_at->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="action-icon"> <i
                                                    class="mdi mdi-eye"></i></a>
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
