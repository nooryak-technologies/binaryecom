@extends($activeTemplate . 'layouts.marketplace')

@section('content')
@php
    $catFallbackImages = [
        1  => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=120&q=80',
        2  => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=120&q=80',
        3  => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=120&q=80',
        4  => 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?auto=format&fit=crop&w=120&q=80',
        5  => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=120&q=80',
        6  => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=120&q=80',
        7  => 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?auto=format&fit=crop&w=120&q=80',
        8  => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=120&q=80',
        12 => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=120&q=80',
        13 => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=120&q=80',
    ];
    $totalProductsCount = \App\Models\Product::active()->hasCategory()->count();
@endphp

<section class="pb-5">
    <div class="container">
        <!-- Shop Banner with Circular Categories (Reference Image 6) -->
        <div class="sf-shop-banner">
            <div>
                <h1>@lang('Shop')</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <span class="current">@lang('Shop')</span>
                </div>
            </div>

            <div class="sf-shop-banner-slider-wrap">
                <button type="button" class="sf-circle-arrow flex-shrink-0 d-none d-lg-inline-flex" onclick="document.getElementById('sfShopCircleCats').scrollBy({left:-220,behavior:'smooth'})">
                    <i class="las la-angle-left"></i>
                </button>

                <div class="sf-circle-cats" id="sfShopCircleCats">
                    <a href="{{ route('marketplace.shop') }}" class="sf-circle-cat-item {{ !$categoryId ? 'active' : '' }}">
                        <div class="sf-circle-ring">
                            <i class="las la-border-all"></i>
                        </div>
                        <span>@lang('All')</span>
                    </a>
                    @foreach ($categories as $category)
                        @php
                            $imgUrl = $category->image ? getImage(getFilePath('category') . '/' . $category->image, getFileSize('category')) : ($catFallbackImages[$category->id] ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=120&q=80');
                        @endphp
                        <a href="{{ route('marketplace.shop', $category->id) }}" class="sf-circle-cat-item {{ $categoryId == $category->id ? 'active' : '' }}">
                            <div class="sf-circle-ring">
                                <img src="{{ $imgUrl }}" alt="{{ __($category->name) }}">
                            </div>
                            <span>{{ __($category->name) }}</span>
                        </a>
                    @endforeach
                </div>

                <button type="button" class="sf-circle-arrow flex-shrink-0 d-none d-lg-inline-flex" onclick="document.getElementById('sfShopCircleCats').scrollBy({left:220,behavior:'smooth'})">
                    <i class="las la-angle-right"></i>
                </button>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Blue-Bordered Sidebar (Desktop) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="sf-sidebar-card">
                    <div class="sf-sidebar-heading">
                        <span>@lang('Categories')</span>
                        <i class="las la-angle-up" style="font-size:14px;color:#64748b;"></i>
                    </div>

                    <div class="d-flex flex-column gap-1">
                        <label class="sf-cat-radio-row" onclick="location='{{ route('marketplace.shop') }}';">
                            <span class="sf-cat-radio-left">
                                <input type="radio" name="cat_radio" class="form-check-input mt-0" @checked(!$categoryId)>
                                <span class="{{ !$categoryId ? 'fw-semibold text-primary' : '' }}">@lang('All')</span>
                            </span>
                            <span class="text-muted">({{ $totalProductsCount }})</span>
                        </label>

                        @foreach ($categories as $category)
                            @php
                                $imgUrl = $category->image ? getImage(getFilePath('category') . '/' . $category->image, getFileSize('category')) : ($catFallbackImages[$category->id] ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=120&q=80');
                            @endphp
                            <label class="sf-cat-radio-row" onclick="location='{{ route('marketplace.shop', $category->id) }}';">
                                <span class="sf-cat-radio-left">
                                    <input type="radio" name="cat_radio" class="form-check-input mt-0" @checked($categoryId == $category->id)>
                                    <img src="{{ $imgUrl }}" alt="{{ __($category->name) }}" class="sf-cat-mini-img">
                                    <span class="{{ $categoryId == $category->id ? 'fw-semibold text-primary' : '' }}">{{ __($category->name) }}</span>
                                </span>
                                <span class="text-muted">({{ $category->products_count }})</span>
                            </label>
                        @endforeach
                    </div>

                    <hr class="my-4" style="border-color:#e2e8f0;">

                    <div class="sf-sidebar-heading mb-2">
                        <span>@lang('Price')</span>
                        <i class="las la-angle-up" style="font-size:14px;color:#64748b;"></i>
                    </div>
                    <form action="" method="GET" id="priceFilterForm">
                        @if(request()->search)
                            <input type="hidden" name="search" value="{{ request()->search }}">
                        @endif
                        @if(request()->sort)
                            <input type="hidden" name="sort" value="{{ request()->sort }}">
                        @endif
                        <input type="range" class="form-range" name="max_price" min="0" max="{{ $maxProductPrice }}" step="10"
                               value="{{ request()->max_price ?? $maxProductPrice }}" id="sfPriceRange"
                               onchange="document.getElementById('priceFilterForm').submit();">
                        <div class="d-flex justify-content-between text-muted" style="font-size:12.5px;">
                            <span>{{ gs('cur_sym') }}0</span>
                            <span class="fw-semibold text-dark" id="sfPriceVal">{{ gs('cur_sym') }}{{ request()->max_price ?? $maxProductPrice }}</span>
                            <span>{{ gs('cur_sym') }}{{ $maxProductPrice }}</span>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Product Catalog -->
            <div class="col-lg-9">
                <div class="sf-shop-toolbar">
                    <div class="sf-toolbar-left w-100 w-lg-auto">
                        <div class="d-flex align-items-center gap-2 w-100 d-lg-none mb-2">
                            <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1 flex-shrink-0" data-bs-toggle="offcanvas" data-bs-target="#sfShopFilterDrawer" style="font-size:13.5px;padding:8px 12px;border-color:#cbd5e1;">
                                <i class="las la-sliders-h"></i> @lang('Filters')
                            </button>
                            <form action="" method="GET" class="m-0 flex-grow-1">
                                @if(request()->sort)
                                    <input type="hidden" name="sort" value="{{ request()->sort }}">
                                @endif
                                @if(request()->max_price)
                                    <input type="hidden" name="max_price" value="{{ request()->max_price }}">
                                @endif
                                <input type="text" name="search" class="sf-toolbar-input w-100" placeholder="@lang('Search Product')" value="{{ request()->search }}">
                            </form>
                        </div>

                        <form action="" method="GET" class="m-0 d-none d-lg-block">
                            @if(request()->sort)
                                <input type="hidden" name="sort" value="{{ request()->sort }}">
                            @endif
                            @if(request()->max_price)
                                <input type="hidden" name="max_price" value="{{ request()->max_price }}">
                            @endif
                            <input type="text" name="search" class="sf-toolbar-input" placeholder="@lang('Search Product')" value="{{ request()->search }}">
                        </form>

                        <select class="sf-toolbar-select" onchange="location = this.value;">
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" @selected(!request()->sort || request()->sort == 'latest')>@lang('Sort By: Popular')</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" @selected(request()->sort == 'price_asc')>@lang('Price: Low to High')</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" @selected(request()->sort == 'price_desc')>@lang('Price: High to Low')</option>
                        </select>
                    </div>

                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end gap-3 w-100 w-lg-auto">
                        <span class="text-muted d-lg-none" style="font-size:13px;">
                            @lang('Showing') <strong>{{ $products->count() }} / {{ $products->total() }}</strong> @lang('results')
                        </span>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="sf-view-btn active" id="sfGridBtn" title="Grid View"><i class="las la-th-large"></i></button>
                            <button type="button" class="sf-view-btn" id="sfListBtn" title="List View"><i class="las la-list"></i></button>
                        </div>
                    </div>
                </div>

                <div class="row row-cols-2 row-cols-md-4 g-2 g-md-3" id="sfCatalogGrid">
                    @forelse ($products as $product)
                        <div class="col sf-catalog-item">
                            @include($activeTemplate . 'partials.product_card', ['product' => $product, 'showMeta' => true])
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="las la-box-open" style="font-size:52px;color:#94a3b8;"></i>
                            <h5 class="mt-3 text-muted">@lang('No products found matching your criteria.')</h5>
                        </div>
                    @endforelse
                </div>

                @if ($products->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ paginateLinks($products) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Mobile Filters Offcanvas Drawer -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sfShopFilterDrawer">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold" style="color:#16324f;">@lang('Filters')</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <h6 class="fw-bold mb-3" style="color:#16324f;">@lang('Categories')</h6>
        <div class="d-flex flex-column gap-1 mb-4">
            <label class="sf-cat-radio-row" onclick="location='{{ route('marketplace.shop') }}';">
                <span class="sf-cat-radio-left">
                    <input type="radio" name="m_cat_radio" class="form-check-input mt-0" @checked(!$categoryId)>
                    <span class="{{ !$categoryId ? 'fw-semibold text-primary' : '' }}">@lang('All')</span>
                </span>
                <span class="text-muted">({{ $totalProductsCount }})</span>
            </label>
            @foreach ($categories as $category)
                @php
                    $imgUrl = $category->image ? getImage(getFilePath('category') . '/' . $category->image, getFileSize('category')) : ($catFallbackImages[$category->id] ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=120&q=80');
                @endphp
                <label class="sf-cat-radio-row" onclick="location='{{ route('marketplace.shop', $category->id) }}';">
                    <span class="sf-cat-radio-left">
                        <input type="radio" name="m_cat_radio" class="form-check-input mt-0" @checked($categoryId == $category->id)>
                        <img src="{{ $imgUrl }}" alt="{{ __($category->name) }}" class="sf-cat-mini-img">
                        <span class="{{ $categoryId == $category->id ? 'fw-semibold text-primary' : '' }}">{{ __($category->name) }}</span>
                    </span>
                    <span class="text-muted">({{ $category->products_count }})</span>
                </label>
            @endforeach
        </div>
        <hr>
        <h6 class="fw-bold mb-2" style="color:#16324f;">@lang('Price')</h6>
        <form action="" method="GET" id="mobilePriceFilterForm">
            @if(request()->search)<input type="hidden" name="search" value="{{ request()->search }}">@endif
            @if(request()->sort)<input type="hidden" name="sort" value="{{ request()->sort }}">@endif
            <input type="range" class="form-range" name="max_price" min="0" max="{{ $maxProductPrice }}" step="10"
                   value="{{ request()->max_price ?? $maxProductPrice }}" onchange="document.getElementById('mobilePriceFilterForm').submit();">
            <div class="d-flex justify-content-between text-muted" style="font-size:12.5px;">
                <span>{{ gs('cur_sym') }}0</span>
                <span class="fw-semibold text-dark">{{ gs('cur_sym') }}{{ request()->max_price ?? $maxProductPrice }}</span>
                <span>{{ gs('cur_sym') }}{{ $maxProductPrice }}</span>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
(function($) {
    "use strict";

    $('#sfPriceRange').on('input', function() {
        $('#sfPriceVal').text('{{ gs('cur_sym') }}' + $(this).val());
    });

    $(document).on('click', '.sf-qty-inc', function() {
        var $input = $(this).siblings('.sf-qty-input');
        $input.val((parseInt($input.val(), 10) || 1) + 1);
    });
    $(document).on('click', '.sf-qty-dec', function() {
        var $input = $(this).siblings('.sf-qty-input');
        var val = parseInt($input.val(), 10) || 1;
        if (val > 1) $input.val(val - 1);
    });

    $('#sfGridBtn').on('click', function() {
        $(this).addClass('active');
        $('#sfListBtn').removeClass('active');
        $('#sfCatalogGrid').removeClass('row-cols-1').addClass('row-cols-2 row-cols-md-4');
    });
    $('#sfListBtn').on('click', function() {
        $(this).addClass('active');
        $('#sfGridBtn').removeClass('active');
        $('#sfCatalogGrid').removeClass('row-cols-2 row-cols-md-4').addClass('row-cols-1');
    });
})(jQuery);
</script>
@endpush
