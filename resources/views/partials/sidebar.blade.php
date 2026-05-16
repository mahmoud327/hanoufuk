<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <!--- Sidebar Menu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <!-- Menu Title -->
                <li class="menu-title"></li>

                <!-- Dashboard -->
                <li>
                    <a href="{{ route('home') }}" class="waves-effect">
                        <i class="mdi mdi-home-variant-outline"></i>
                        <span>{{ __('lang.Dashboard') }}</span>
                    </a>
                </li>
                <!-- Categories -->





                <li>
                    <a href="{{ route('users.index') }}" class="waves-effect">
                        <i class="fas fa-user"></i>
                        <span>{{ __('lang.Users') }}</span>
                    </a>
                </li>


                <li>
                    <a href="{{ route('categories.index') }}" class="waves-effect">
                        <i class="mdi mdi-format-list-bulleted"></i>
                        <span>{{ __('lang.Categories') }}</span>
                    </a>
                </li>
                
                <li>
    <a href="{{ route('countrysides.index') }}" class="waves-effect">
        <i class="mdi mdi-earth"></i> {{-- أيقونة العالم كرمز للريف/الطبيعة --}}
        <span>{{ __('lang.English Countrysides') }}</span>
    </a>
</li>



                <li
                    class="has-submenu
    {{ request()->routeIs('trips.*') || request()->routeIs('trip_categories.*') || request()->routeIs('trip_items.*') ? 'active' : '' }}">

                    <a href="javascript:void(0);" class="waves-effect">
                        <i class="mdi mdi-map-marker-multiple"></i> {{-- أيقونة الرحلات --}}
                        <span>@lang('lang.Trips Management')</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="submenu">

                        {{-- Trips --}}
                        <li class="{{ request()->routeIs('trips.*') ? 'active' : '' }}">
                            <a href="{{ route('trips.index') }}">
                                <i class="mdi mdi-airplane"></i>
                                @lang('lang.Trips')
                            </a>
                        </li>

                        {{-- Trip Categories --}}
                        <li class="{{ request()->routeIs('trip_categories.*') ? 'active' : '' }}">
                            <a href="{{ route('trip_categories.index') }}">
                                <i class="mdi mdi-format-list-bulleted"></i>
                                @lang('lang.Trip Categories')
                            </a>
                        </li>

                        {{-- Trip Items --}}
                        <li class="{{ request()->routeIs('trip_items.*') ? 'active' : '' }}">
                            <a href="{{ route('trip_items.index') }}">
                                <i class="mdi mdi-package-variant"></i>
                                @lang('lang.Trip Items')
                            </a>
                        </li>

                    </ul>
                </li>



                <li
                    class="has-submenu
                    {{ request()->routeIs('housings.*') || request()->routeIs('features.*') || request()->routeIs('insurances.*') || request()->routeIs('pickups.*') || request()->routeIs('accreditations.*') ? 'active' : '' }}">

                    <a href="javascript:void(0);" class="waves-effect">
                        <i class="mdi mdi-domain"></i> {{-- أيقونة المعاهد --}}
                        <span>@lang('lang.Institutes')</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="submenu">

                        <li class="{{ request()->routeIs('institutes.*') ? 'active' : '' }}">
                            <a href="{{ route('institutes.index') }}">
                                <i class="mdi mdi-home"></i>
                                @lang('lang.Institutes')
                            </a>
                        </li>


                        {{-- Housings --}}
                        <li class="{{ request()->routeIs('housings.*') ? 'active' : '' }}">
                            <a href="{{ route('housings.index') }}">
                                <i class="mdi mdi-home"></i>
                                @lang('lang.Housings')
                            </a>
                        </li>

                        {{-- Features --}}
                        <li class="{{ request()->routeIs('features.*') ? 'active' : '' }}">
                            <a href="{{ route('features.index') }}">
                                <i class="mdi mdi-tag-multiple submenu-icon"></i>
                                @lang('lang.Features')
                            </a>
                        </li>

                        {{-- Insurances --}}
                        <li class="{{ request()->routeIs('insurances.*') ? 'active' : '' }}">
                            <a href="{{ route('insurances.index') }}">
                                <i class="mdi mdi-shield-check submenu-icon"></i>
                                @lang('lang.Insurances')
                            </a>
                        </li>

                        {{-- Pickups --}}
                        <li class="{{ request()->routeIs('pickups.*') ? 'active' : '' }}">
                            <a href="{{ route('pickups.index') }}">
                                <i class="mdi mdi-airplane-takeoff submenu-icon"></i>
                                @lang('lang.Pickups')
                            </a>
                        </li>

                        {{-- Accreditations --}}
                        <li class="{{ request()->routeIs('accreditations.*') ? 'active' : '' }}">
                            <a href="{{ route('accreditations.index') }}">
                                <i class="mdi mdi-certificate submenu-icon"></i>
                                @lang('lang.Accreditations')
                            </a>
                        </li>

                    </ul>
                </li>


                <li
                    class="has-submenu {{ request()->routeIs('courses.*') || request()->routeIs('short-courses.*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="waves-effect">
                        <i class="mdi mdi-school"></i> {{-- أيقونة رئيسية --}}
                        <span>@lang('lang.Courses')</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="submenu">
                        <li class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                            <a href="{{ route('courses.index') }}">
                                <i class="mdi mdi-book-open-variant submenu-icon"></i>
                                @lang('lang.Regular Courses')
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('short-courses.*') ? 'active' : '' }}">
                            <a href="{{ route('short-courses.index') }}">
                                <i class="mdi mdi-book submenu-icon"></i>
                                @lang('lang.Short Courses')
                            </a>
                        </li>
                    </ul>
                </li>




                <!-- Banners -->
                <li>
                    <a href="{{ route('banners.index') }}" class="waves-effect">
                        <i class="mdi mdi-image"></i>
                        <span>{{ __('lang.Banners') }}</span>
                    </a>

                </li>

                <li>
                    <a href="{{ route('payment-methods.index') }}" class="waves-effect">
                        <i class="mdi mdi-credit-card-outline"></i>
                        <span>{{ __('lang.payment methods') }}</span>
                    </a>
                </li>


                <li class="has-submenu">
                    <a href="javascript:void(0);" class="waves-effect d-flex align-items-center">
                        <i class="fas fa-map-marker-alt sidebar-icon"></i>
                        <span>{{ __('lang.locations') }}</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="submenu">
                        <li>
                            <a href="{{ route('countries.index') }}" class="d-flex align-items-center">
                                <i class="fas fa-globe sidebar-icon submenu-icon"></i>
                                <span>{{ __('lang.countries') }}</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('states.index') }}" class="d-flex align-items-center">
                                <i class="fas fa-map-marked-alt sidebar-icon submenu-icon"></i>
                                <span>{{ __('lang.states') }}</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('cities.index') }}" class="d-flex align-items-center">
                                <i class="fas fa-city sidebar-icon submenu-icon"></i>
                                <span>{{ __('lang.cities') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('degree-studies.index') }}" class="waves-effect">
                        <i class="mdi mdi-school"></i> {{-- أو mdi-calendar-check لو تحب --}}
                        <span>{{ __('lang.Degree Studies') }}</span>
                    </a>
                </li>


                <li>
                    <a href="{{ route('bookings.index') }}" class="waves-effect">
                        <i class="mdi mdi-calendar-check"></i>

                        <span>{{ __('lang.Bookings') }}</span>
                    </a>
                </li>


                <li>
                    <a href="{{ route('contact-us.index') }}" class="waves-effect">
                        <i class="mdi mdi-email"></i>
                        <span>{{ __('lang.contactUs') }}</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('settings.edit') }}" class="waves-effect">
                        <i class="mdi mdi-file-document-outline"></i>
                        <span>{{ __('lang.Setting') }}</span>
                    </a>
                </li>

                <!-- Settings -->

        </div>
    </div>
</div>
<!-- Left Sidebar End -->
