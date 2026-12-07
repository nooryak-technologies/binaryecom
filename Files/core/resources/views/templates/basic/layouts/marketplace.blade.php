<!doctype html>
<html lang="{{ config('app.locale') }}" itemscope itemtype="http://schema.org/WebPage">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ gs()->siteName(__($pageTitle)) }}</title>
    @include('partials.seo')

    <link href="{{ asset('assets/global/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/line-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset($activeTemplateTrue . 'css/owl.css') }}" rel="stylesheet">
    <link href="{{ asset($activeTemplateTrue . 'css/storefront.css') }}?v={{ time() }}" rel="stylesheet">
    @stack('style')
</head>
<body class="organic-body">

    @include($activeTemplate . 'partials.marketplace_header')

    <main>
        @yield('content')
    </main>

    @include($activeTemplate . 'partials.marketplace_footer')

    <!-- Mobile Fixed Bottom Navigation Bar (Matches Reference Images 6-9) -->
    <nav class="sf-mobile-bottom-nav d-lg-none">
        <a href="{{ route('marketplace.home') }}" class="sf-mb-item {{ request()->routeIs('marketplace.home') ? 'active' : '' }}">
            <i class="las la-home"></i>
            <span>@lang('Home')</span>
        </a>
        <a href="{{ route('marketplace.shop') }}" class="sf-mb-item {{ request()->routeIs('marketplace.shop') ? 'active' : '' }}">
            <i class="las la-store"></i>
            <span>@lang('Shop')</span>
        </a>
        <a href="{{ route('marketplace.shop') }}" class="sf-mb-item">
            <div class="position-relative d-inline-block">
                <i class="las la-shopping-bag"></i>
                <span class="sf-mb-badge sf-cart-count">0</span>
            </div>
            <span>@lang('Cart')</span>
        </a>
        <a href="{{ route('marketplace.shop') }}" class="sf-mb-item">
            <div class="position-relative d-inline-block">
                <i class="lar la-heart"></i>
                <span class="sf-mb-badge sf-wish-count">0</span>
            </div>
            <span>@lang('Wishlist')</span>
        </a>
        <a href="{{ auth()->check() ? route('user.home') : route('user.login') }}" class="sf-mb-item">
            <i class="las la-user"></i>
            <span>@lang('Account')</span>
        </a>
    </nav>

    <!-- Quick View Modal (Matches Reference Image 5) -->
    <div class="modal fade" id="sfQuickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered sf-qv-dialog">
            <div class="modal-content sf-qv-content">
                <button type="button" class="sf-qv-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
                <div class="modal-body p-3 p-md-4">
                    <div class="row g-4 align-items-start">
                        <!-- Left: Vertical Thumbnails + Main Image -->
                        <div class="col-md-6">
                            <div class="sf-qv-gallery">
                                <div class="sf-qv-thumbs" id="qvThumbs"></div>
                                <div class="sf-qv-main-img">
                                    <img src="" alt="" id="qvMainImg">
                                </div>
                            </div>
                        </div>

                        <!-- Right: Product Details -->
                        <div class="col-md-6">
                            <h4 class="sf-qv-title" id="qvTitle"></h4>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <span class="text-warning" style="font-size:13.5px;"><i class="las la-star"></i> <span class="text-muted">0.0 (0 Reviews)</span></span>
                                <span class="sf-instock-badge" id="qvStockBadge"><i class="las la-check"></i> @lang('In Stock')</span>
                            </div>

                            <div class="d-flex align-items-baseline gap-2 mb-3">
                                <span class="sf-qv-price" id="qvPrice"></span>
                                <span class="sf-qv-old-price" id="qvOldPrice"></span>
                            </div>

                            <p class="text-muted mb-3" style="font-size:13.5px;line-height:1.6;" id="qvDesc"></p>

                            <div class="mb-3" style="font-size:13px;color:#475569;">
                                <strong>@lang('SKU'):</strong> <span id="qvSku"></span>
                            </div>

                            <div class="mb-3">
                                <div class="fw-semibold mb-2" style="font-size:13px;color:#16324f;" id="qvVariantLabel"></div>
                                <div class="d-flex flex-wrap gap-2" id="qvVariants"></div>
                            </div>

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="sf-qty-stepper" style="height:40px;padding:0 8px;">
                                    <button type="button" class="sf-qty-btn sf-qty-dec">-</button>
                                    <input type="text" class="sf-qty-input" value="1" readonly id="qvQty">
                                    <button type="button" class="sf-qty-btn sf-qty-inc">+</button>
                                </div>
                                <button type="button" class="sf-qv-wish-btn sf-wishlist-btn" id="qvWishBtn">
                                    <i class="lar la-heart"></i>
                                </button>
                            </div>

                            <a href="#" class="sf-qv-cart-btn mb-3" id="qvAddToCartBtn">
                                <i class="las la-shopping-cart me-2"></i> @lang('Add To Cart')
                            </a>

                            <div class="d-flex align-items-center gap-2 pt-2">
                                <span class="fw-semibold" style="font-size:13px;color:#334155;">@lang('Share Now') :</span>
                                <a href="javascript:void(0)" class="sf-share-circle" onclick="window.open('https://www.instagram.com/','_blank')"><i class="lab la-instagram"></i></a>
                                <a href="javascript:void(0)" class="sf-share-circle" id="qvShareTw" target="_blank"><i class="lab la-twitter"></i></a>
                                <a href="javascript:void(0)" class="sf-share-circle" id="qvShareFb" target="_blank"><i class="lab la-facebook-f"></i></a>
                                <a href="javascript:void(0)" class="sf-share-circle" id="qvShareWa" target="_blank"><i class="lab la-whatsapp"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/global/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/owl.min.js') }}"></script>
    @include('partials.notify')
    <script>
    (function($) {
        "use strict";

        // Wishlist toggle (localStorage-backed counter)
        function syncWishCounts() {
            var list = JSON.parse(localStorage.getItem('sf_wishlist') || '[]');
            $('.sf-wish-count, .sf-icon-badge.wish').text(list.length);
            $('.sf-wishlist-btn').each(function() {
                var id = $(this).data('id');
                if (id && list.includes(id)) {
                    $(this).addClass('active').find('i').removeClass('lar').addClass('las');
                }
            });
        }
        syncWishCounts();

        $(document).on('click', '.sf-wishlist-btn', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            if (!id) return;
            var list = JSON.parse(localStorage.getItem('sf_wishlist') || '[]');
            if (list.includes(id)) {
                list = list.filter(function(i) { return i !== id; });
                $(this).removeClass('active').find('i').removeClass('las').addClass('lar');
                notify('info', 'Removed from wishlist');
            } else {
                list.push(id);
                $(this).addClass('active').find('i').removeClass('lar').addClass('las');
                notify('success', 'Added to wishlist');
            }
            localStorage.setItem('sf_wishlist', JSON.stringify(list));
            syncWishCounts();
        });

        // Quick View Modal
        $(document).on('click', '.sf-quickview-btn', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var url = '{{ url('marketplace/quick-view') }}/' + id;

            $.get(url, function(res) {
                $('#qvTitle').text(res.name);
                $('#qvPrice').text(res.price);
                $('#qvOldPrice').text(res.old_price);
                $('#qvDesc').text(res.description);
                $('#qvSku').text(res.sku);
                $('#qvVariantLabel').text(res.variant_label + ':');
                $('#qvQty').val(1);
                $('#qvWishBtn').data('id', res.id);
                $('#qvAddToCartBtn').attr('href', res.details_url);

                if (res.in_stock) {
                    $('#qvStockBadge').html('<i class="las la-check"></i> @lang('In Stock')').show();
                } else {
                    $('#qvStockBadge').hide();
                }

                // Images
                var $thumbs = $('#qvThumbs').empty();
                $('#qvMainImg').attr('src', res.images[0] || '');
                res.images.forEach(function(src, idx) {
                    var $t = $('<img src="' + src + '" class="sf-qv-thumb ' + (idx === 0 ? 'active' : '') + '">');
                    $t.on('click', function() {
                        $('#qvThumbs .sf-qv-thumb').removeClass('active');
                        $(this).addClass('active');
                        $('#qvMainImg').attr('src', src);
                    });
                    $thumbs.append($t);
                });

                // Variants
                var $vars = $('#qvVariants').empty();
                (res.variants || []).forEach(function(v, idx) {
                    var $b = $('<button type="button" class="sf-variant-pill ' + (idx === 0 ? 'active' : '') + '">' + v + '</button>');
                    $b.on('click', function() {
                        $('#qvVariants .sf-variant-pill').removeClass('active');
                        $(this).addClass('active');
                    });
                    $vars.append($b);
                });

                // Share links
                var shareUrl = encodeURIComponent(res.details_url);
                $('#qvShareFb').attr('href', 'https://www.facebook.com/sharer/sharer.php?u=' + shareUrl);
                $('#qvShareTw').attr('href', 'https://twitter.com/intent/tweet?url=' + shareUrl);
                $('#qvShareWa').attr('href', 'https://api.whatsapp.com/send?text=' + shareUrl);

                new bootstrap.Modal(document.getElementById('sfQuickViewModal')).show();
            });
        });
    })(jQuery);
    </script>
    @stack('script')
</body>
</html>
