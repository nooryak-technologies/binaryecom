@php
    $navCategories = \App\Models\Category::active()->get();
    $policyPages   = getContent('policy_pages.element', false, orderById: true);
@endphp

<!-- Top Orange Promo Ticker Bar -->
<div class="sf-promo-bar">
    <div class="container-fluid px-0">
        <div class="sf-promo-track">
            @for ($repeat = 0; $repeat < 3; $repeat++)
                @foreach ($navCategories->take(5) as $cat)
                    <a href="{{ route('marketplace.shop', $cat->id) }}" class="sf-promo-item">{{ __($cat->name) }}</a>
                @endforeach
                <a href="{{ route('marketplace.shop') }}" class="sf-promo-item">20% offer</a>
                <a href="{{ route('marketplace.shop') }}" class="sf-promo-item">Grocery 10% off</a>
            @endfor
        </div>
    </div>
</div>

<!-- Main White Marketplace Header -->
<header class="sf-header">
    <div class="container">
        <div class="sf-header-inner">
            <!-- Brand Logo (Dark/Colored Logo for White Background) -->
            <div class="sf-logo">
                <a href="{{ route('marketplace.home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ siteLogo() }}" alt="{{ __(gs('site_name')) }}">
                </a>
            </div>

            <!-- Category + Search Bar -->
            <form action="{{ route('marketplace.shop') }}" method="GET" class="sf-search-form">
                <select name="category" class="sf-search-select">
                    <option value="">@lang('All Category')</option>
                    @foreach ($navCategories as $cat)
                        <option value="{{ $cat->id }}" @selected(request()->category == $cat->id)>{{ __($cat->name) }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" class="sf-search-input" value="{{ request()->search }}" placeholder="@lang('Search for products, categories...')">
                <button type="submit" class="sf-search-btn" aria-label="Search">
                    <i class="las la-search"></i>
                </button>
            </form>

            <!-- Marketplace Navigation Links -->
            <nav class="d-none d-xl-block">
                <ul class="sf-nav">
                    <li><a href="{{ route('marketplace.home') }}" class="{{ request()->routeIs('marketplace.home') ? 'active' : '' }}">@lang('Home')</a></li>
                    <li><a href="{{ route('marketplace.shop') }}" class="{{ request()->routeIs('marketplace.shop') || request()->routeIs('product.details') ? 'active' : '' }}">@lang('Shop')</a></li>
                    <li><a href="{{ route('marketplace.about') }}" class="{{ request()->routeIs('marketplace.about') ? 'active' : '' }}">@lang('About Us')</a></li>
                    <li><a href="{{ route('marketplace.blog') }}" class="{{ request()->routeIs('marketplace.blog') || request()->routeIs('marketplace.blog.details') ? 'active' : '' }}">@lang('Blog')</a></li>
                    <li><a href="{{ route('marketplace.faq') }}" class="{{ request()->routeIs('marketplace.faq') ? 'active' : '' }}">@lang('FAQ')</a></li>
                    <li><a href="{{ route('marketplace.contact') }}" class="{{ request()->routeIs('marketplace.contact') ? 'active' : '' }}">@lang('Contact')</a></li>
                    <li>
                        <a href="javascript:void(0)">@lang('Pages') <i class="las la-angle-down" style="font-size:11px;"></i></a>
                        <ul class="sf-nav-dropdown">
                            <li><a href="{{ route('home') }}">@lang('Binary MLM Home')</a></li>
                            @foreach ($policyPages as $policy)
                                <li><a href="{{ route('policy.pages', $policy->slug) }}">{{ __($policy->data_values->title) }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Right Actions: My Account, Wishlist, Cart -->
            <div class="sf-header-actions">
                @auth
                    <a href="{{ route('user.home') }}" class="sf-account-link">
                        <i class="las la-user"></i>
                        <div class="sf-account-text d-none d-sm-block">
                            <span class="sf-account-label">@lang('My Account')</span>
                            <span class="sf-account-status">{{ auth()->user()->username }}</span>
                        </div>
                    </a>
                @else
                    <a href="{{ route('user.login') }}" class="sf-account-link">
                        <i class="las la-user"></i>
                        <div class="sf-account-text d-none d-sm-block">
                            <span class="sf-account-label">@lang('My Account')</span>
                            <span class="sf-account-status">@lang('Greetings, log in')</span>
                        </div>
                    </a>
                @endauth

                <a href="{{ route('marketplace.shop') }}" class="sf-icon-badge-btn" title="@lang('Wishlist')">
                    <i class="lar la-heart"></i>
                    <span class="sf-icon-badge wish">0</span>
                </a>

                <a href="javascript:void(0)" class="sf-icon-badge-btn sf-open-cart-drawer" title="@lang('Cart')">
                    <i class="las la-shopping-cart"></i>
                    <span class="sf-icon-badge sf-cart-count">0</span>
                </a>

                <!-- Mobile Menu Trigger -->
                <button class="d-xl-none border-0 bg-transparent p-0 ms-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mpMobileNav" aria-label="Menu">
                    <i class="las la-bars" style="font-size:26px;color:#16324f;"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Offcanvas Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mpMobileNav">
    <div class="offcanvas-header border-bottom">
        <img src="{{ siteLogo() }}" alt="logo" style="max-height:36px;">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="{{ route('marketplace.shop') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="@lang('Search products...')" value="{{ request()->search }}">
                <button class="btn btn-success" type="submit"><i class="las la-search"></i></button>
            </div>
        </form>
        <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
            <li><a href="{{ route('marketplace.home') }}" class="text-decoration-none fw-semibold text-dark">@lang('Home')</a></li>
            <li><a href="{{ route('marketplace.shop') }}" class="text-decoration-none fw-semibold text-dark">@lang('Shop')</a></li>
            <li><a href="{{ route('marketplace.about') }}" class="text-decoration-none fw-semibold text-dark">@lang('About Us')</a></li>
            <li><a href="{{ route('marketplace.blog') }}" class="text-decoration-none fw-semibold text-dark">@lang('Blog')</a></li>
            <li><a href="{{ route('marketplace.faq') }}" class="text-decoration-none fw-semibold text-dark">@lang('FAQ')</a></li>
            <li><a href="{{ route('marketplace.contact') }}" class="text-decoration-none fw-semibold text-dark">@lang('Contact')</a></li>
            <li><a href="{{ route('home') }}" class="text-decoration-none fw-semibold text-success">@lang('Binary MLM Home')</a></li>
        </ul>
    </div>
</div>
