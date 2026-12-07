<div class="overlay"></div>
<!-- Preloader -->
<div id="preloader">
    <div id="loader"></div>
</div>

<!-- Landing Page Header Starts Here -->
<header class="header organic-header">
    <div class="header-bottom">
        <div class="container">
            <div class="header-bottom-area d-flex align-items-center justify-content-between">

                <!-- Logo -->
                <div class="logo">
                    <a href="{{ route('home') }}">
                        <img src="{{ siteLogo('dark') }}" alt="{{ __(gs('site_name')) }}">
                    </a>
                </div>

                <!-- Landing Navigation Menu (No Shop, Products, or Categories links) -->
                <nav class="organic-nav-menu menu">
                    <button class="mobile-nav-close d-lg-none" aria-label="Close menu">
                        <i class="las la-times"></i>
                    </button>
                    <ul class="organic-menu">
                        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">@lang('Home')</a></li>
                        <li><a href="{{ route('home') }}#about">@lang('About Us')</a></li>
                        <li><a href="{{ route('home') }}#plans">@lang('Plans')</a></li>
                        <li><a href="{{ route('home') }}#benefits">@lang('Benefits')</a></li>
                        <li><a href="{{ route('blog') }}" class="{{ request()->routeIs('blog') || request()->routeIs('blog.details') ? 'active' : '' }}">@lang('Blog')</a></li>
                        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">@lang('Contact')</a></li>
                    </ul>
                </nav>

                <!-- Account Action -->
                <div class="header-icons d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('user.home') }}" class="header-icon-btn" title="@lang('Dashboard')">
                            <i class="las la-user"></i>
                        </a>
                    @else
                        <a href="{{ route('user.login') }}" class="header-icon-btn" title="@lang('Login')">
                            <i class="las la-user"></i>
                        </a>
                    @endauth

                    <!-- Mobile Menu Trigger -->
                    <button class="header-trigger-wrapper d-block d-lg-none border-0 bg-transparent p-0 ms-2">
                        <div class="header-trigger">
                            <span></span>
                        </div>
                    </button>
                </div>

            </div>
        </div>
    </div>
</header>
<!-- Landing Page Header Ends Here -->
