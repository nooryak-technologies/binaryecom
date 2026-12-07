@extends($activeTemplate . 'layouts.marketplace')

@section('content')
@php
    $banner     = getContent('banner.content', true);
    $mpBanner   = getContent('marketplace_banner.content', true);
    $heroSlides = getContent('marketplace_banner.element', false, orderById: true);
    $newsletter = getContent('newsletter.content', true);

    $catFallbackImages = [
        1  => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=160&q=80',
        2  => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=160&q=80',
        3  => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=160&q=80',
        4  => 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?auto=format&fit=crop&w=160&q=80',
        5  => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=160&q=80',
        6  => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=160&q=80',
        7  => 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?auto=format&fit=crop&w=160&q=80',
        8  => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=160&q=80',
        12 => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=160&q=80',
        13 => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=160&q=80',
    ];
@endphp

<!-- 1. Hero Banner + 2 Right Promo Cards (Reference Image 2) -->
<section class="sf-hero-section">
    <div class="container">
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="sf-hero-main" id="sfHeroCarousel">
                    <div class="sf-hero-slides" id="sfHeroSlides">
                        @if ($heroSlides->count())
                            @foreach ($heroSlides as $sIdx => $slide)
                                <div class="sf-hero-slide {{ $sIdx === 0 ? 'active' : '' }}">
                                    <img src="{{ frontendImage('marketplace_banner', @$slide->data_values->image, '1200x540') }}" alt="{{ __(@$slide->data_values->heading) }}" class="sf-hero-main-bg">
                                    <div class="sf-hero-content">
                                        @if (@$slide->data_values->badge_text)
                                            <span class="sf-hero-pill">{{ __(@$slide->data_values->badge_text) }}</span>
                                        @endif
                                        @if ($sIdx === 0)
                                            <h1 class="sf-hero-title">{{ __(@$slide->data_values->heading) }}</h1>
                                        @else
                                            <h2 class="sf-hero-title">{{ __(@$slide->data_values->heading) }}</h2>
                                        @endif
                                        <a href="{{ @$slide->data_values->button_link ? (str_starts_with($slide->data_values->button_link, 'http') ? $slide->data_values->button_link : url($slide->data_values->button_link)) : route('marketplace.shop') }}" class="sf-btn-green">
                                            {{ __(@$slide->data_values->button_text ?: 'Shop Now') }}
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Fallback Slides until Admin adds Marketplace Hero Slides -->
                            <div class="sf-hero-slide active">
                                <img src="{{ @$banner->data_values->image ? frontendImage('banner', @$banner->data_values->image, '1920x1280') : asset('assets/templates/basic/images/organic_grocery_hero.png') }}" alt="Fresh Organic Products" class="sf-hero-main-bg">
                                <div class="sf-hero-content">
                                    <span class="sf-hero-pill">
                                        {{ __(@$banner->data_values->sub_heading ?? 'Get daily fresh organic Millets delivered to your doorstep') }}
                                    </span>
                                    <h1 class="sf-hero-title">
                                        {{ __(@$banner->data_values->heading ?? 'Fresh South Organic Millets & Powders') }}
                                    </h1>
                                    <a href="{{ route('marketplace.shop') }}" class="sf-btn-green">
                                        @lang('Shop Now')
                                    </a>
                                </div>
                            </div>
                            <div class="sf-hero-slide">
                                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80" alt="Organic Vegetables & Fruits" class="sf-hero-main-bg">
                                <div class="sf-hero-content">
                                    <span class="sf-hero-pill">@lang('100% Farm Fresh & Chemical Free')</span>
                                    <h2 class="sf-hero-title">@lang('Pure Organic Fruits, Greens & Herbs')</h2>
                                    <a href="{{ route('marketplace.shop', 1) }}" class="sf-btn-green">@lang('Explore Fresh')</a>
                                </div>
                            </div>
                            <div class="sf-hero-slide">
                                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1200&q=80" alt="Whole Grains & Pulses" class="sf-hero-main-bg">
                                <div class="sf-hero-content">
                                    <span class="sf-hero-pill">@lang('Earn BV on Every Purchase')</span>
                                    <h2 class="sf-hero-title">@lang('Wholesome Grains, Oils & Dry Fruits')</h2>
                                    <a href="{{ route('marketplace.shop', 2) }}" class="sf-btn-green">@lang('Order Today')</a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="sf-hero-dots" id="sfHeroDots">
                        @php $slideCount = $heroSlides->count() ?: 3; @endphp
                        @for ($d = 0; $d < $slideCount; $d++)
                            <span class="sf-hero-dot {{ $d === 0 ? 'active' : '' }}" data-slide="{{ $d }}"></span>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sf-promo-stack">
                    <div class="sf-promo-card">
                        <img src="{{ @$mpBanner->data_values->promo_one_image ? frontendImage('marketplace_banner', @$mpBanner->data_values->promo_one_image, '600x300') : asset('assets/images/frontend/marketplace_banner/promo_one.jpg') }}" alt="Promo 1" class="sf-promo-card-bg">
                        <div class="sf-promo-card-content">
                            <h4>{{ __(@$mpBanner->data_values->promo_one_title ?? 'GET 20% DISCOUNT') }}</h4>
                            <a href="{{ @$mpBanner->data_values->promo_one_link ? (str_starts_with($mpBanner->data_values->promo_one_link, 'http') ? $mpBanner->data_values->promo_one_link : url($mpBanner->data_values->promo_one_link)) : route('marketplace.shop', 6) }}" class="sf-btn-navy">
                                @lang('Explore More') <i class="las la-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="sf-promo-card">
                        <img src="{{ @$mpBanner->data_values->promo_two_image ? frontendImage('marketplace_banner', @$mpBanner->data_values->promo_two_image, '600x300') : asset('assets/images/frontend/marketplace_banner/promo_two.jpg') }}" alt="Promo 2" class="sf-promo-card-bg">
                        <div class="sf-promo-card-content">
                            <h4>{{ __(@$mpBanner->data_values->promo_two_title ?? 'GET 10% DISCOUNT') }}</h4>
                            <a href="{{ @$mpBanner->data_values->promo_two_link ? (str_starts_with($mpBanner->data_values->promo_two_link, 'http') ? $mpBanner->data_values->promo_two_link : url($mpBanner->data_values->promo_two_link)) : route('marketplace.shop', 2) }}" class="sf-btn-navy">
                                @lang('Explore More') <i class="las la-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Featured Categories (Reference Image 3) -->
<section class="py-4">
    <div class="container">
        <div class="sf-section-head">
            <h2 class="sf-section-title">@lang('Featured Categories')</h2>
            <div class="sf-arrow-group">
                <button type="button" class="sf-circle-arrow" onclick="document.getElementById('sfCatTrack').scrollBy({left:-280,behavior:'smooth'})">
                    <i class="las la-angle-left"></i>
                </button>
                <button type="button" class="sf-circle-arrow" onclick="document.getElementById('sfCatTrack').scrollBy({left:280,behavior:'smooth'})">
                    <i class="las la-angle-right"></i>
                </button>
            </div>
        </div>

        <div class="sf-cat-grid" id="sfCatTrack">
            @foreach ($categories as $category)
                @php
                    $catImg = $category->image ? getImage(getFilePath('category') . '/' . $category->image, getFileSize('category')) : ($catFallbackImages[$category->id] ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=160&q=80');
                @endphp
                <a href="{{ route('marketplace.shop', $category->id) }}" class="sf-cat-card">
                    <div class="sf-cat-img-wrap">
                        <img src="{{ $catImg }}" alt="{{ __($category->name) }}">
                    </div>
                    <div class="sf-cat-name">{{ __($category->name) }}</div>
                    <div class="sf-cat-count">{{ $category->products_count }} {{ $category->products_count == 1 ? __('Item') : __('Items') }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. Popular Products (Reference Image 3) -->
<section class="py-4 mt-2">
    <div class="container">
        <div class="sf-section-head">
            <h2 class="sf-section-title">@lang('Popular Products')</h2>
            <div class="sf-tabs" id="popularProductTabs">
                <button type="button" class="sf-tab-btn active" data-cat="all">@lang('All')</button>
                @foreach ($categories->take(5) as $cat)
                    <button type="button" class="sf-tab-btn" data-cat="{{ $cat->id }}">{{ __($cat->name) }}</button>
                @endforeach
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3" id="popularProductGrid">
            @foreach ($popularProducts as $idx => $product)
                <div class="col sf-pop-card-wrap {{ $idx >= 6 ? 'd-none' : '' }}" data-cat="{{ $product->category_id }}" data-idx="{{ $idx }}">
                    @include($activeTemplate . 'partials.product_card', ['product' => $product, 'showMeta' => true])
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Left 5% Discount Promo + Popular Items with Pagination (Reference Image 4) -->
<section class="py-4 mt-2">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="sf-side-promo">
                    <div>
                        <h4>{{ __(@$mpBanner->data_values->side_promo_title ?? 'Get 5% Discount') }}</h4>
                        <a href="{{ @$mpBanner->data_values->side_promo_link ? (str_starts_with($mpBanner->data_values->side_promo_link, 'http') ? $mpBanner->data_values->side_promo_link : url($mpBanner->data_values->side_promo_link)) : route('marketplace.shop') }}" class="sf-btn-orange-sm">
                            @lang('Shop') <i class="las la-caret-right"></i>
                        </a>
                    </div>
                    <img src="{{ @$mpBanner->data_values->side_promo_image ? frontendImage('marketplace_banner', @$mpBanner->data_values->side_promo_image, '400x400') : asset('assets/images/frontend/marketplace_banner/side_promo.jpg') }}" alt="Discount" class="sf-side-promo-img">
                </div>
            </div>

            <div class="col-lg-9">
                <div class="sf-section-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sf-arrow-group">
                            <button type="button" class="sf-circle-arrow" onclick="$('.sf-item-pg').first().click()"><i class="las la-angle-left"></i></button>
                            <button type="button" class="sf-circle-arrow" onclick="$('.sf-item-pg').last().click()"><i class="las la-angle-right"></i></button>
                        </div>
                        <h2 class="sf-section-title">@lang('Popular Items')</h2>
                    </div>

                    <div class="sf-tabs" id="popularItemsTabs">
                        <button type="button" class="sf-tab-btn active" data-cat="all">@lang('All')</button>
                        @foreach ($categories->take(5) as $cat)
                            <button type="button" class="sf-tab-btn" data-cat="{{ $cat->id }}">
                                {{ __($cat->name) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="row row-cols-2 row-cols-md-4 g-3" id="popularItemsGrid">
                    @foreach ($popularProducts as $idx => $product)
                        <div class="col sf-item-card-wrap {{ $idx >= 4 ? 'd-none' : '' }}" data-cat="{{ $product->category_id }}" data-idx="{{ $idx }}">
                            @include($activeTemplate . 'partials.product_card', ['product' => $product, 'showMeta' => true])
                        </div>
                    @endforeach
                </div>

                <div class="sf-pagination" id="popularItemsPagination"></div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Newsletter Banner & 5 Trust Badges (Reference Image 5) -->
<section class="pt-4 pb-2 mt-2">
    <div class="container">
        <div class="sf-newsletter-box">
            <div class="sf-newsletter-left">
                <h3>{{ __(@$newsletter->data_values->heading ?? 'Subscribe to Our Newsletter and Enjoy Weekly 50% Discount Offer') }}</h3>
                <p>{{ __(@$newsletter->data_values->sub_heading ?? ('Start Your Daily Shopping with ' . gs('site_name'))) }}</p>
                <form action="{{ route('marketplace.shop') }}" method="GET" class="sf-newsletter-form">
                    <input type="email" name="email" placeholder="@lang('Your email address')" required>
                    <button type="submit">{{ __(@$newsletter->data_values->button_text ?? 'Continue Your Shopping') }}</button>
                </form>
            </div>
            <div class="sf-newsletter-right">
                <img src="{{ @$newsletter->data_values->image ? frontendImage('newsletter', @$newsletter->data_values->image, '600x400') : asset('assets/templates/basic/images/organic_grocery_hero.png') }}" alt="Fresh Groceries">
            </div>
        </div>

        <div class="sf-trust-grid">
            <div class="sf-trust-card">
                <i class="las la-paper-plane"></i>
                <div>
                    <h6>@lang('Free Delivery')</h6>
                    <span>@lang('From all orders over') {{ gs('cur_sym') }}1000</span>
                </div>
            </div>
            <div class="sf-trust-card">
                <i class="las la-undo-alt"></i>
                <div>
                    <h6>@lang('Easy Returns')</h6>
                    <span>@lang('30 Days Return Policy')</span>
                </div>
            </div>
            <div class="sf-trust-card">
                <i class="las la-shield-alt"></i>
                <div>
                    <h6>@lang('Secure Payment')</h6>
                    <span>@lang('100% Safe Checkout')</span>
                </div>
            </div>
            <div class="sf-trust-card">
                <i class="las la-headset"></i>
                <div>
                    <h6>@lang('24/7 Support')</h6>
                    <span>@lang('Dedicated Assistance')</span>
                </div>
            </div>
            <div class="sf-trust-card">
                <i class="las la-gift"></i>
                <div>
                    <h6>@lang('Best Offers')</h6>
                    <span>@lang('Great Discounts Daily')</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('script')
<script>
(function($) {
    "use strict";

    $(document).on('click', '.sf-qty-inc', function() {
        var $input = $(this).siblings('.sf-qty-input');
        $input.val((parseInt($input.val(), 10) || 1) + 1);
    });
    $(document).on('click', '.sf-qty-dec', function() {
        var $input = $(this).siblings('.sf-qty-input');
        var val = parseInt($input.val(), 10) || 1;
        if (val > 1) $input.val(val - 1);
    });

    // Smooth Hero Banner Carousel (3 slides)
    var currentSlide = 0;
    var totalSlides = $('#sfHeroSlides .sf-hero-slide').length;
    function goToHeroSlide(index) {
        currentSlide = (index + totalSlides) % totalSlides;
        $('#sfHeroSlides .sf-hero-slide').removeClass('active').eq(currentSlide).addClass('active');
        if ($(window).width() >= 992) {
            $('#sfHeroSlides').css('transform', 'translateX(-' + (currentSlide * 100) + '%)');
        } else {
            $('#sfHeroSlides').css('transform', 'none');
        }
        $('#sfHeroDots .sf-hero-dot').removeClass('active').eq(currentSlide).addClass('active');
    }
    var heroTimer = setInterval(function() {
        goToHeroSlide(currentSlide + 1);
    }, 4500);
    $('#sfHeroDots .sf-hero-dot').on('click', function() {
        clearInterval(heroTimer);
        goToHeroSlide(parseInt($(this).data('slide'), 10));
        heroTimer = setInterval(function() {
            goToHeroSlide(currentSlide + 1);
        }, 4500);
    });

    // Popular Products tab filter (shows 6 for All, or all matching items for a category)
    $('#popularProductTabs .sf-tab-btn').on('click', function() {
        $('#popularProductTabs .sf-tab-btn').removeClass('active');
        $(this).addClass('active');
        var cat = $(this).data('cat');
        if (cat === 'all') {
            $('.sf-pop-card-wrap').each(function() {
                var idx = parseInt($(this).data('idx'), 10);
                $(this).toggleClass('d-none', idx >= 6);
            });
        } else {
            $('.sf-pop-card-wrap').each(function() {
                $(this).toggleClass('d-none', $(this).data('cat') != cat);
            });
        }
    });

    // Popular Items no-reload tab filter + client-side pagination
    var itemPage = 1;
    var itemsPerPage = 4;
    var activeItemCat = 'all';

    function renderPopularItems() {
        var $all = $('.sf-item-card-wrap');
        var $matched = activeItemCat === 'all' ? $all : $all.filter('[data-cat="' + activeItemCat + '"]');
        $all.addClass('d-none');

        var totalPages = Math.max(1, Math.ceil($matched.length / itemsPerPage));
        if (itemPage > totalPages) itemPage = 1;

        var start = (itemPage - 1) * itemsPerPage;
        $matched.slice(start, start + itemsPerPage).removeClass('d-none');

        var $pag = $('#popularItemsPagination').empty();
        if (totalPages > 1) {
            $pag.append('<button type="button" class="sf-page-link sf-item-pg" data-pg="' + Math.max(1, itemPage - 1) + '"><i class="las la-angle-left"></i></button>');
            for (var p = 1; p <= totalPages; p++) {
                $pag.append('<button type="button" class="sf-page-link sf-item-pg ' + (p === itemPage ? 'active' : '') + '" data-pg="' + p + '">' + p + '</button>');
            }
            $pag.append('<button type="button" class="sf-page-link sf-item-pg" data-pg="' + Math.min(totalPages, itemPage + 1) + '"><i class="las la-angle-right"></i></button>');
        }
    }

    $('#popularItemsTabs .sf-tab-btn').on('click', function() {
        $('#popularItemsTabs .sf-tab-btn').removeClass('active');
        $(this).addClass('active');
        activeItemCat = $(this).data('cat');
        itemPage = 1;
        renderPopularItems();
    });

    $(document).on('click', '.sf-item-pg', function() {
        itemPage = parseInt($(this).data('pg'), 10) || 1;
        renderPopularItems();
    });

    renderPopularItems();
})(jQuery);
</script>
@endpush
