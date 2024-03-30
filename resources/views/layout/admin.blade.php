<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Financial Master | {{$title}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="shortcut icon" href="{{ url('/image/favicon.png') }}">
    <link href="{{ url('/assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ url('/assets')}}/libs/toastr/toastr.min.css">
    <link href="{{ url('/assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="{{ url('/assets') }}/libs/bootstrap-datepicker/bootstrap-datepicker.min.css" />
    <link rel="stylesheet" type="text/css" href="{{ url('/assets') }}/libs/bootstrap-daterangepicker/daterangepicker.css" />
    <link href="{{ url('/assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
    @yield('style')
</head>
    <?php
        if(get_b() == null && \Auth::user()->business()->count()>0){
            Session::put('current_business', \Auth::user()->business()->first()->slug);
        }
    ?>
<body>
    <div id="wrapper">
        <div class="navbar-custom">
            <ul class="list-unstyled topnav-menu float-right mb-0">
                 <li class="dropdown dropdown-mega d-none d-lg-block">
                     <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                         {{(\App\Business::find(get_b()) == null)?'Create Organisation':\App\Business::find(get_b())->name}}
                         <i class="mdi mdi-chevron-down"></i>
                     </a>
                     <div class="dropdown-menu dropdown-megamenu">
                         <div class="row">
                             <div class="col-sm-12">
                                 <div class="row">
                                     <div class="col-md-4">
                                         <h5 class="text-dark mt-0">Organisation</h5>
                                         <ul class="list-unstyled megamenu-list">
                                             @forelse(\Auth::user()->businessT(1) as $shop)
                                                 <li>
                                                      <a href="{{route('set_current', $shop->slug)}}">{{$shop->name}}</a>
                                                  </li>
                                             @empty
                                                 <li>
                                                     <a href="{{route('user.org.create')}}?type=organisation">Create Organisation</a>
                                                 </li>
                                             @endforelse
                                         </ul>
                                     </div>

                                     <div class="col-md-4">
                                         <h5 class="text-dark mt-0">POS</h5>
                                         <ul class="list-unstyled megamenu-list">
                                             @forelse(\Auth::user()->businessT(2) as $shop)
                                                 <li>
                                                     <a href="{{route('set_current', $shop->slug)}}">{{$shop->name}}</a>
                                                 </li>
                                             @empty
                                                 <li>
                                                     <a href="{{route('user.org.create')}}?type=pos">Create POS</a>
                                                 </li>
                                             @endforelse
                                         </ul>
                                     </div>

                                 </div>
                             </div>

                         </div>
                     </div>
                 </li>
                @if(\Auth::user()->invitations->count() > 0)
                    <li class="dropdown notification-list">
                        <a class="nav-link dropdown-toggle  waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="fe-bell noti-icon"></i>
                            <span class="badge badge-danger rounded-circle noti-icon-badge">{{\Auth::user()->invitations->count()}}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-lg">
                            <div class="dropdown-item noti-title">
                                <h5 class="m-0">
                                 <span class="float-right">
                                     <a href="" class="text-dark">
                                         <small>Clear All</small>
                                     </a>
                                 </span>

                                    Notification
                                </h5>
                            </div>

                            <div class="slimscroll noti-scroll">
                                @foreach(\Auth::user()->invitations()->orderBy('created_at','DESC')->paginate(6) as $inv)
                                    <a href="{{route('user.inv.show',$inv->slug)}}" class="dropdown-item notify-item active">
                                        <div class="notify-icon">
                                            <img src="{{route('image.render',$inv->sender->photo)}}" class="img-fluid rounded-circle" alt="" /> </div>
                                        <p class="notify-details">{{$inv->sender->first_name}} {{$inv->sender->last_name}}</p>
                                        <p class="text-muted mb-0 user-msg">
                                            <small>{{$inv->message}}</small>
                                        </p>
                                    </a>
                                @endforeach
                            </div>

                            <!-- All-->
                            <a href="javascript:void(0);" class="dropdown-item text-center text-primary notify-item notify-all">
                                View all
                                <i class="fi-arrow-right"></i>
                            </a>

                        </div>
                    </li>
                @endif
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{route('image.render',\Auth::user()->photo)}}" alt="user-image" class="rounded-circle">
                        <span class="pro-user-name ml-1">
                            {{explode(' ',\Auth::user()->first_name)[0]}}<i class="mdi mdi-chevron-down"></i>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                        <!-- item-->
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome !</h6>
                        </div>

                        <!-- item-->
                        <a href="{{route('profile')}}" class="dropdown-item notify-item">
                            <i class="fe-user"></i>
                            <span>My Account</span>
                        </a>

                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-settings"></i>
                            <span>Settings</span>
                        </a>

                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-lock"></i>
                            <span>Lock Screen</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <!-- item-->
                        <a href="{{route('user.logout')}}" class="dropdown-item notify-item">
                            <i class="fe-log-out"></i>
                            <span>Logout</span>
                        </a>

                    </div>
                </li>

            </ul>
            <div class="logo-box">
                <a href="href="{{ \Auth::user()->isAdmin()?route('admin.dashboard'):route('user.dashboard')}}" class="logo text-center">
                    <span class="logo-lg">
                        <img src="{{ url('/') }}/image/logo-light.png" alt="" height="18">
                        <!-- <span class="logo-lg-text-light">UBold</span> -->
                    </span>
                    <span class="logo-sm">
                        <img src="{{ url('/') }}/image/logo-light.png" alt="" height="24">
                    </span>
                </a>
            </div>
            <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
                @if(!Route::is('user.org.create'))
                <li>
                    <button class="button-menu-mobile waves-effect waves-light">
                        <i class="fe-menu"></i>
                    </button>
                </li>
                @endif

                <li class="dropdown d-none d-lg-block">
                    <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        Create New
                        <i class="mdi mdi-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{route('user.org.create')}}?type=pos" class="dropdown-item">
                            <i class="fe-briefcase mr-1"></i>
                            <span>New POS</span>
                        </a>

                        <a href="{{route('user.org.create')}}?type=organisation" class="dropdown-item">
                            <i class="fe-user mr-1"></i>
                            <span>Organization</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="javascript:void(0);" class="dropdown-item">
                            <i class="fe-headphones mr-1"></i>
                            <span>Help & Support</span>
                        </a>

                    </div>
                </li>

            </ul>
        </div>
        @if(!Route::is('user.org.create'))
            <div class="left-side-menu">
                <div class="slimscroll-menu">
                    <div id="sidebar-menu">
                        <ul class="metismenu" id="side-menu">
                            <li>
                                <a href="{{ \Auth::user()->isAdmin()?route('admin.dashboard'):route('user.dashboard')}}">
                                    <i class="fe-home"></i>
                                   {{-- <span class="badge badge-success badge-pill float-right">4</span> --}}
                                    <span> Dashboards </span>
                                </a>
                            </li>
                            <li>
                                <a href="javascript: void(0);">
                                    <i class="fe-airplay"></i>
                                    <span>Business</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul class="nav-second-level" aria-expanded="false">
                                    <li> <a href="{{route('admin.business.all')}}">Business</a></li>
                                    <li> <a href="{{route('admin.business.pending')}}">Pending Business</a></li>
                                    <li> <a href="{{route('admin.business.deleted')}}">Deleted Business</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{route('admin.users.all')}}">
                                    <i class="fe-users"></i>
                                    <span>Users</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{route('admin.account.index')}}">
                                    <i class="fe-user"></i>
                                    <span>Admin Account</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        @endif
        <div class="content-page {{Route::is('user.org.create')?'mx-5':''}}">
            <div class="content">
                <div class="container-fluid">
                    @yield('section')
                </div>


            </div>
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            &copy;  <script>
                                var CurrentYear = new Date().getFullYear();
                                document.write(CurrentYear)
                            </script>  Sozo Empire Ltd. All Rights Reserved.
                        </div>

                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- END wrapper -->
    @yield('modal')

    <div class="rightbar-overlay"></div>
    <script src="{{ url('/assets') }}/js/vendor.min.js"></script>
    @yield('script')
    <script>
    window.addEventListener('DOMContentLoaded', function() {
      var dateInputs = document.querySelectorAll('input[type="date"]');

      for (var i = 0; i < dateInputs.length; i++) {
        var input = dateInputs[i];
        var currentDate = new Date().toISOString().split('T')[0];
        input.max = currentDate;
      }
    });
  </script>
    <script type="text/javascript" src="{{ url('/assets') }}/libs/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript" src="{{ url('/assets') }}/libs/bootstrap-daterangepicker/date.js"></script>
    <script type="text/javascript" src="{{ url('/assets') }}/libs/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="{{ url('/assets') }}/js/app.min.js"></script>
    <script src="{{ url('/assets') }}/libs/toastr/toastr.min.js"></script>
    <script>
        @if(Session::has('success'))
                    toastr.success('{{Session::get('success')}}');
                @endif
        @if(Session::has('error'))
            toastr.error('{{Session::get('error')}}');
        @endif

         @if(count($errors)>0)
            @foreach ($errors->all() as $e)
                toastr.error('{{$e}}');
            @endforeach
        @endif
        @yield('extrascript')
    </script>

</body>
</html>
