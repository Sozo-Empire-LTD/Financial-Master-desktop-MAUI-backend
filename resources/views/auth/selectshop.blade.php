@extends('layout.header_layout')
@section('style')
    <style>
        .footer {
            bottom: 0;
            padding: 19px 15px 20px;
            position: absolute;
            right: 0;
            color: #98a6ad;
            left: 0px;
            background-color: #eeeff3;
        }
    </style>
@endsection
@section('body')
    <div class="mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <h3 style="margin: 35px 0 !important; color: #fff" class="text-center">Businesses/Organizations</h3>
                    <div style="margin-top: 35px">
                        @foreach (\Auth::user()->business()->get() as $business)
                            <div class="card-box mb-2">
                                <div class="row align-items-center">
                                    <div class="col-sm-4">
                                        <div class="media">
                                            <img class="d-flex align-self-center mr-3 rounded-circle"
                                                src="{{ route('image.render', $business->logo) }}"
                                                onerror="this.onerror=null; this.src='{{ url('/assets') }}/images/avatar.png'"
                                                height="64">
                                            <div class="media-body">
                                                <h4 class="mt-0 mb-2 font-16"><a class="text-dark"
                                                        href="{{ route('set_current', $business->slug) }}">{{ $business->name }}</a>
                                                </h4>
                                                <p class="mb-1"><b>@lang('general.Location'):</b> {{ $business->address }}</p>
                                                <p class="mb-0"><b>@lang('general.Category'):</b> {{ $business->type->name }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <p class="mb-1 mt-3 mt-sm-0"><i class="mdi mdi-email mr-1"></i>
                                            {{ $business->email }}</p>
                                        <p class="mb-0"><i class="mdi mdi-phone-classic mr-1"></i> {{ $business->phone }}
                                        </p>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="text-center mt-3 mt-sm-0">
                                            <x-status :status="$business->status" />
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="text-sm-right">
                                            @if (Auth::user()->hasPermissionTo($business->id, 'update_organisation'))
                                                <a href="javascript:void(0);" class="action-icon"> <i
                                                        class="mdi mdi-square-edit-outline"></i></a>
                                            @endif
                                            <a href="{{ route('set_current', $business->slug) }}" class="action-icon"> <i
                                                    class="mdi mdi-open-in-new"></i></a>
                                        </div>
                                    </div> <!-- end col-->
                                </div> <!-- end row -->
                            </div> <!-- end card-box-->
                        @endforeach
                    </div> <!-- end /.text-center-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    @include('layout.footer')
@endsection
