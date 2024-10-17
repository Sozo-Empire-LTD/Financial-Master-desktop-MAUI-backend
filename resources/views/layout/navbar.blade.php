 <?php
 $user = \Auth::user();
 if (get_b() == null && $user->business()->count() > 0) {
     Session::put('current_business', \Auth::user()->business()->first()->slug);
     Session::put('notifications', $user->unreadNotifications);
 }
 ?>

 <?php
 $unread = $user->unreadNotifications;
 ?>

 <ul class="list-unstyled topnav-menu float-right mb-3">

     <li class="dropdown dropdown-toggle d-lg-block">
         <a class="nav-link dropdown-toggle waves-light" data-toggle="dropdown" href="#" role="button"
             aria-haspopup="false" aria-expanded="false">
             {{ \App\Business::find(get_b()) == null ? 'Create Organisation' : \App\Business::find(get_b())->name }}
             <i class="mdi mdi-chevron-down"></i>
         </a>
         <div class="dropdown-menu dropdown-mega bg-light">
             <div class="row">
                 <div class="col-sm-12">
                     <div class="row justify-content-between">
                         <div class="col-md-4 mr-3 mt-3 mb-3 ml-2">
                             <h5 class="text-dark mt-0">Organisation</h5>
                             <ul class="list-unstyled megamenu-list">
                                 @foreach (\Auth::user()->businessT(1) as $shop)
                                     <li>
                                         <a href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                     </li>
                                 @endforeach
                                 <li>
                                     <a class="text-primary"
                                         href="{{ route('user.org.create') }}?type=organisation">Create
                                         Organisation</a>
                                 </li>
                             </ul>
                         </div>

                         <div class="col-md-4 mr-4 mt-3 mb-3 ml-2">
                             <h5 class="text-dark mt-0">POS</h5>
                             <ul class="list-unstyled megamenu-list w-50">
                                 @foreach (\Auth::user()->businessT(2) as $shop)
                                     <li>
                                         <a href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                     </li>
                                 @endforeach
                                 <li class="text-primary">
                                     <a class="text-primary" href="{{ route('user.org.create') }}?type=pos">Create
                                         POS</a>
                                 </li>
                             </ul>
                         </div>
                         <div class="col-md-3 mr-4 mt-3 mb-3 ml-2"  style="display: none;">
                             <h5 class="text-dark mt-0">Service Business</h5>
                             <ul class="list-unstyled megamenu-list w-50">
                                 @foreach (\Auth::user()->businessT(3) as $shop)
                                     <li>
                                         <a href="{{ route('set_current', $shop->slug) }}">{{ $shop->name }}</a>
                                     </li>
                                 @endforeach
                                 <li class="text-primary">
                                     <a class="text-primary" href="{{ route('user.org.create') }}?type=service">Create
                                         Service Business</a>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>

             </div>
         </div>
     </li>

     @if (\Auth::user()->invitations->count() > 0)
        <li class="dropdown notification-list">
            <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#"
                role="button" aria-haspopup="false" aria-expanded="false">
                <i class="fe-bell noti-icon"></i>
                <span
                    class="badge badge-danger rounded-circle noti-icon-badge">{{ \Auth::user()->invitations->count() + count($unread) }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right dropdown-lg">
                <div class="dropdown-item noti-title">
                    <h5 class="m-0">
                        <span class="float-right">
                        <form method="post" action="{{ route('invitations.delete-all') }}">
                         @csrf
                        <button type="submit" style="background:none;border:none;padding:0;color:red;">
                                <small>Clear All</small>
                            </button>
                            <i class="fi-trash"></i>
                        </form>
                        </span>
                        
                        Notification
                    </h5>
                </div>

                <div class="slimscroll noti-scroll">
                    @foreach (\Auth::user()->invitations()->orderBy('created_at', 'DESC')->paginate(6) as $inv)
                        <a href="{{ route('user.inv.show', $inv->slug) }}" class="dropdown-item notify-item active">
                            <div class="notify-icon">
                                <img src="{{ route('image.render', $inv->sender->photo) }}"
                                    class="img-fluid rounded-circle" alt="" />
                            </div>
                            <p class="notify-details">{{ ucwords($inv->sender->first_name) }}
                                {{ ucwords($inv->sender->last_name) }}</p>
                            <p class="text-muted mb-0 user-msg">
                                <small>{{ $inv->message }}</small>
                            </p>
                        </a>
                    @endforeach
                    @foreach ($unread as $new_notification)
                        <?php
                        $notification = (object) $new_notification->data;
                        ?>
                        <a data-toggle="tooltip" data-placement="left" title="{{ $notification->message_content }}"
                            onclick="markAsRead('{{ $new_notification->id }}')" href="{{ $notification->link }}"
                            class="dropdown-item notify-item active">
                            @if ($notification->notification_type == 'expired')
                                <div class="notify-icon">
                                    <i class="fe-clock text-red"></i>
                                </div>
                            @else
                                <div class="notify-icon">
                                    <i class="mdi mdi-cart-outline text-red"></i>
                                </div>
                            @endif

                            <p class="notify-details">{{ $notification->message_content }}</p>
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
         <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown"
             href="#" role="button" aria-haspopup="false" aria-expanded="false">
             <img src="{{ route('image.render', $user->photo) }}" alt="" class="rounded-circle">
             <span class="pro-user-name ml-1">
                 {{ ucwords(explode(' ', \Auth::user()->first_name)[0]) }}<i class="mdi mdi-chevron-down"></i>
             </span>
         </a>
         <div class="dropdown-menu dropdown-menu-right ">
             <!-- item-->
             <div class="dropdown-header noti-title">
                 <h6 class="text-overflow m-0">Welcome !</h6>
             </div>

             <!-- item-->
             <a href="{{ route('profile') }}" class="dropdown-item notify-item">
                 <i class="fe-user"></i>
                 <span>My Account</span>
             </a>
             @if (\App\Business::find(get_b()) != null)
                 <a href="{{ route('user.org.show', \App\Business::find(get_b())->slug) }}"
                     class="dropdown-item notify-item">
                     <i class="fe-settings"></i>
                     <span>
                         {{ \App\Business::find(get_b()) == null ? '' : \App\Business::find(get_b())->name }}
                         Profile</span>
                 </a>
             @endif
             @if (
                 \App\Business::find(get_b()) &&
                     \App\Business::find(get_b())->isShop() &&
                     \Auth::user()->hasPermissions(get_b(), 'see_purchaseorder'))
                 <form action="{{ route('user.shop.purchase_order.store') }}" method="post"
                     enctype="multipart/form-data">
                     @csrf

                     <button type="submit" class="dropdown-item notify-item">
                         <i class="mdi mdi-format-list-bulleted"></i>
                         <span>Generate Purchase Order</span>
                     </button>
                 </form>
             @endif
             <div class="dropdown-divider"></div>

             <!-- item-->
             <a href="{{ route('user.logout') }}" class="dropdown-item notify-item">
                 <i class="fe-log-out"></i>
                 <span>Logout</span>
             </a>

         </div>
     </li>

 </ul>
 <div class="logo-box">
     <a href="{{ \Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
         class="logo text-center">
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
     @if (!Route::is('user.org.create'))
         <li>
             <button class="button-menu-mobile waves-light">
                 <i class="fe-menu"></i>
             </button>
         </li>
     @endif
     <li class="dropdown d-none d-lg-block">
         <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#"
             role="button" aria-haspopup="false" aria-expanded="false">
             Create New
             <i class="mdi mdi-chevron-down"></i>
         </a>
         <div class="dropdown-menu">
             <a href="{{ route('user.org.create') }}?type=pos" class="dropdown-item">
                 <i class="fe-briefcase mr-1"></i>
                 <span>New POS</span>
             </a>

             <a href="{{ route('user.org.create') }}?type=organisation" class="dropdown-item">
                 <i class="fe-user mr-1"></i>
                 <span>Organization</span>
             </a>

             <a href="{{ route('user.org.create') }}?type=service" class="dropdown-item">
                 <i class="fe-user mr-1"></i>
                 <span>Service Business</span>
             </a>

             <div class="dropdown-divider"></div>

             <a href="javascript:void(0);" class="dropdown-item">
                 <i class="fe-headphones mr-1"></i>
                 <span>Help & Support</span>
             </a>
         </div>
         @if (\Auth::user()->isAdmin())
     <li>
         <a href="javascript:void(0);" class="nav-link waves-effect waves-light" onclick="switchDashboard()">
             Switch Dashboard
         </a>
     </li>
     @endif
     </li>
     <li class="dropdown  float-left notification-list">
         <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown"
             href="#" role="button" aria-haspopup="false" aria-expanded="false">
             <i class="mdi mdi-translate"></i>
         </a>
         <div class="dropdown-menu">
             <!-- item-->
             @php
                 $locale = \Illuminate\Support\Facades\App::getLocale();
             @endphp
             <div class="dropdown-header noti-title">
                 <h6 class="text-overflow m-0">Select Your Language</h6>
             </div>
             <a href="/language/en" class="dropdown-item notify-item">
                 @if ($locale == 'en')
                     <h5>EN</h5>
                 @else
                     <span>EN</span>
                 @endif
             </a>
             <a href="/language/fr" class="dropdown-item notify-item">
                 @if ($locale == 'fr')
                     <h5>FR</h5>
                 @else
                     <span>FR</span>
                 @endif
             </a>
         </div>
     </li>
     <li class="dropdown float-left notification-list">
         <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" role="button"
             data-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
             <i class="mdi mdi-currency-chf"></i>
         </a>
         <div class="dropdown-menu m-2">
             @if (get_b())
                 @php
                     $business = \App\Business::find(get_b());
                 @endphp
                 <form id="updateCurrencyForm" action="{{ route('business.update-currency', $business->id) }}"
                     method="post">
                     @csrf
                     @method('PATCH')
                     <select name="business_currency" class="custom-select bg-dark color-gray" style="color: gray;"
                         onchange="updateCurrency()">
                         <option value="XAF" {{ $business->business_currency === 'XAF' ? 'selected' : '' }}>XAF
                         </option>
                         <option value="NGN" {{ $business->business_currency === 'NGN' ? 'selected' : '' }}>NGN
                         </option>
                         <option value="USD" {{ $business->business_currency === 'USD' ? 'selected' : '' }}>USD
                         </option>
                         <option value="EUR" {{ $business->business_currency === 'EUR' ? 'selected' : '' }}>EUR
                         </option>
                         <!-- Add more currency options as needed -->
                     </select>
                 </form>
             @endif

         </div>
     </li>
 </ul>

 <script>
     window.addEventListener('DOMContentLoaded', function() {
         var dateInputs = document.querySelectorAll('input[type="date"]');

         for (var i = 0; i < dateInputs.length; i++) {
             var input = dateInputs[i];
             var currentDate = new Date().toISOString().split('T')[0];
             input.max = currentDate;
         }
     });


      function updateCurrency() {
            // Use JavaScript to submit the form when the dropdown changes
            document.getElementById('updateCurrencyForm').submit();
        }

        document.addEventListener('DOMContentLoaded', function() {
            var button = document.querySelector('.button-menu-mobile');
            var menuItems = document.querySelectorAll('#side-bar-menu li');

            button.addEventListener('click', function() {
                for (var i = 0; i < menuItems.length; i++) {
                    var spanElement = menuItems[i].querySelector('span');
                    var iconElement = menuItems[i].querySelector('i');

                    if (spanElement.style.display === 'none') {
                        spanElement.style.display = '';
                        iconElement.style.display = '';
                    } else {
                        spanElement.style.display = 'none';
                        iconElement.style.display = 'inline';
                    }
                }
            });
        });
 </script>
