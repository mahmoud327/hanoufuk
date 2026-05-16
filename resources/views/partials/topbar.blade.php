<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box text-center">
                <a href="{{ route('home') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="logo-sm-dark" height="50">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="logo-dark" height="50">
                    </span>
                </a>

                <a href="{{ route('home') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="logo-sm-light" height="50">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="logo-light" height="50">
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn">
                <i class="ri-menu-2-line align-middle"></i>
            </button>

            <!-- App Search -->
            {{-- <form class="app-search d-none d-lg-block">
                <div class="position-relative">
                    <input type="text" class="form-control" placeholder="Search...">
                    <span class="ri-search-line"></span>
                </div>
            </form> --}}
        </div>

        <div class="d-flex">

            <div class="dropdown d-inline-block d-lg-none ms-2">
                <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-search-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ri-search-line"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                    aria-labelledby="page-header-search-dropdown">

                    <form class="p-3">
                        <div class="mb-3 m-0">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search ...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit"><i
                                            class="ri-search-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- <div class="dropdown d-none d-sm-inline-block">
                <button type="button" class="btn header-item waves-effect"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="" src="{{ asset('assets/images/flags/us.jpg') }}" alt="Header Language" height="16">
                </button>
                <div class="dropdown-menu dropdown-menu-end">

                    <!-- item -->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <img src="{{ asset('assets/images/flags/spain.jpg') }}" alt="user-image" class="me-1" height="12"> <span class="align-middle">Spanish</span>
                    </a>

                    <!-- item -->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <img src="{{ asset('assets/images/flags/germany.jpg') }}" alt="user-image" class="me-1" height="12"> <span class="align-middle">German</span>
                    </a>

                    <!-- item -->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <img src="{{ asset('assets/images/flags/italy.jpg') }}" alt="user-image" class="me-1" height="12"> <span class="align-middle">Italian</span>
                    </a>

                    <!-- item -->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <img src="{{ asset('assets/images/flags/russia.jpg') }}" alt="user-image" class="me-1" height="12"> <span class="align-middle">Russian</span>
                    </a>
                </div>
            </div> --}}

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    {{-- <img src="{{ asset('assets/images/flags/' . app()->getLocale() . '.jpg') }}" alt="{{ app()->getLocale() }}" class="me-1" height="12"> --}}

                    <span class="align-middle">{{ LaravelLocalization::getCurrentLocaleNative() }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                            class="dropdown-item notify-item">
                            {{-- <img src="{{ asset('assets/images/flags/' . $localeCode . '.jpg') }}" alt="{{ $properties['native'] }}" class="me-1" height="12"> --}}
                            <span class="align-middle">{{ $properties['native'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>


            {{-- <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ri-apps-2-line"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end border">
                    <div class="px-lg-2">
                        <div class="row g-0">
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="{{ asset('assets/images/brands/github.png') }}" alt="Github">
                                    <span>GitHub</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="{{ asset('assets/images/brands/bitbucket.png') }}" alt="bitbucket">
                                    <span>Bitbucket</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="{{ asset('assets/images/brands/dribbble.png') }}" alt="dribbble">
                                    <span>Dribbble</span>
                                </a>
                            </div>
                        </div>

                        <div class="row g-0">
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="{{ asset('assets/images/brands/dropbox.png') }}" alt="dropbox">
                                    <span>Dropbox</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="{{ asset('assets/images/brands/mail_chimp.png') }}" alt="mail_chimp">
                                    <span>Mail Chimp</span>
                                </a>
                            </div>
                            <div class="col">
                                <a class="dropdown-icon-item" href="#">
                                    <img src="{{ asset('assets/images/brands/slack.png') }}" alt="slack">
                                    <span>Slack</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                    <i class="ri-fullscreen-line"></i>
                </button>
            </div>

            @php
                $notifications = auth()->user()->unreadNotifications;
                $unreadCount = $notifications->count();
            @endphp

            <!--<div class="dropdown d-inline-block">-->
            <!--    <button type="button" class="btn header-item noti-icon waves-effect"-->
            <!--        id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-expanded="false">-->
            <!--        <i class="ri-notification-3-line"></i>-->
            <!--        <span class="noti-dot" id="notification-dot"-->
            <!--            style=" background-color: red; color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; display: {{ $unreadCount > 0 ? 'block' : 'none' }};">-->
            <!--            {{ $unreadCount }}-->
            <!--        </span>-->
            <!--    </button>-->


            <!--    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"-->
            <!--        aria-labelledby="page-header-notifications-dropdown">-->
            <!--        <div class="p-3">-->
            <!--            <div class="row align-items-center">-->
            <!--                <div class="col">-->
            <!--                    <h6 class="m-0">Notifications</h6>-->
            <!--                </div>-->
            <!--                <div class="dropdown-header d-flex justify-content-between align-items-center">-->
            <!--                    <span>الإشعارات</span>-->

            <!--                </div>-->

            <!--            </div>-->
            <!--        </div>-->
            <!--        <div data-simplebar style="max-height: 230px;" id="notifications-list">-->
            <!--            @foreach ($notifications as $notification)-->
            <!--                @if (isset($notification->data['order_id']))-->
            <!--                    {{-- إشعار طلب --}}-->
            <!--                    <a href="{{ route('notifications.read', $notification->id) }}"-->
            <!--                        class="dropdown-item notify-item border-bottom pb-2 mb-2">-->
            <!--                        <div class="notify-details">-->
            <!--                            <p><strong>طلب #{{ $notification->data['order_id'] }}</strong></p>-->
            <!--                            <p>👤 العميل: {{ $notification->data['customer'] ?? 'غير معروف' }}</p>-->
            <!--                            <p>📦 المنتج: {{ $notification->data['product'] ?? 'غير متاح' }}-->
            <!--                                (x{{ $notification->data['quantity'] ?? 1 }})-->
            <!--                            </p>-->
            <!--                            <small class="text-muted">{{ $notification->data['created_at'] ?? '' }}</small>-->
            <!--                        </div>-->
            <!--                    </a>-->
            <!--                @elseif (isset($notification->data['booking_id']))-->
            <!--                    {{-- إشعار حجز --}}-->
            <!--                    <a href="{{ route('notifications.read', $notification->id) }}"-->
            <!--                        class="dropdown-item notify-item border-bottom pb-2 mb-2">-->
            <!--                        <div class="notify-details">-->
            <!--                            <p><strong>حجز جديد</strong></p>-->
            <!--                            <p>🛎️ الخدمة: {{ $notification->data['services'] ?? '' }}</p>-->
            <!--                            <p>📅 التاريخ: {{ $notification->data['date'] ?? '' }} ⏰-->
            <!--                                {{ $notification->data['time'] ?? '' }}</p>-->
            <!--                            <small class="text-muted">{{ $notification->data['message'] ?? '' }}</small>-->
            <!--                        </div>-->
            <!--                    </a>-->
            <!--                @endif-->
            <!--            @endforeach-->

            <!--        </div>-->



            <!--    </div>-->
            <!--</div>-->



            <div class="dropdown d-inline-block user-dropdown">
                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                           <img src="{{ asset('assets/images/logo.png') }}" alt="logo-dark" height="50" width="100">

                    <span class="d-none d-xl-inline-block ms-1">{{ auth()->user()->name }}</span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <a class="dropdown-item" href="{{ route('profile') }}"><i
                            class="ri-user-line align-middle me-1"></i> @lang('lang.Update Profile')</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"><i
                            class="ri-shut-down-line align-middle me-1 text-danger"></i> @lang('lang.Logout')</a>
                </div>
            </div>
            {{--
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                    <i class="mdi mdi-cog"></i>
                </button>
            </div> --}}

        </div>
    </div>
</header>
