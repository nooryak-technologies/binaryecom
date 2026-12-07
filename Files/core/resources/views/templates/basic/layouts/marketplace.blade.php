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
        <a href="javascript:void(0)" class="sf-mb-item sf-open-cart-drawer">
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

                            <a href="javascript:void(0)" class="sf-qv-cart-btn mb-3" id="qvAddToCartBtn">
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

    <!-- Cart Offcanvas Drawer -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="sfCartDrawer">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" style="color:#16324f;">
                <i class="las la-shopping-cart me-1 text-success"></i> @lang('Shopping Cart')
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div id="sfCartItems" class="flex-grow-1 overflow-auto"></div>
            <div class="border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold text-muted">@lang('Subtotal'):</span>
                    <span class="fw-bold fs-5 text-success" id="sfCartSubtotal">0.00</span>
                </div>
                <a href="{{ route('marketplace.shop') }}" id="sfCartCheckoutBtn" class="sf-qv-cart-btn">
                    @lang('Proceed to Checkout')
                </a>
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

        // Cart storage (localStorage-backed) + Drawer
        var curSym = '{{ gs('cur_sym') }}';
        var curText = '{{ gs('cur_text') }}';

        window.sfGetCart = function() {
            return JSON.parse(localStorage.getItem('sf_cart') || '[]');
        };

        window.sfSaveCart = function(cart) {
            localStorage.setItem('sf_cart', JSON.stringify(cart));
            window.sfSyncCartUI();
        };

        window.sfAddToCart = function(item) {
            var cart = window.sfGetCart();
            var existing = cart.find(function(c) { return c.id == item.id && c.variant == item.variant; });
            if (existing) {
                existing.qty = (parseInt(existing.qty, 10) || 1) + (parseInt(item.qty, 10) || 1);
            } else {
                cart.push(item);
            }
            window.sfSaveCart(cart);
            notify('success', item.name + ' (' + item.variant + ') added to cart!');
        };

        window.sfSyncCartUI = function() {
            var cart = window.sfGetCart();
            var totalQty = cart.reduce(function(sum, c) { return sum + (parseInt(c.qty, 10) || 1); }, 0);
            $('.sf-cart-count').text(totalQty);

            var $list = $('#sfCartItems').empty();
            var subtotal = 0;
            if (!cart.length) {
                $list.html('<div class="text-center py-5 text-muted"><i class="las la-shopping-basket" style="font-size:48px;"></i><p class="mt-2">@lang('Your cart is empty.')</p></div>');
                $('#sfCartSubtotal').text(curSym + '0.00 ' + curText);
                $('#sfCartCheckoutBtn').attr('href', '{{ route('marketplace.shop') }}');
                return;
            }

            cart.forEach(function(item, idx) {
                var lineTotal = (parseFloat(item.price) || 0) * (parseInt(item.qty, 10) || 1);
                subtotal += lineTotal;
                var row = '<div class="d-flex gap-3 align-items-center border-bottom py-3">' +
                    '<img src="' + item.image + '" style="width:60px;height:60px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;">' +
                    '<div class="flex-grow-1 min-width-0">' +
                        '<a href="' + item.url + '" class="fw-semibold text-dark text-decoration-none d-block text-truncate" style="font-size:13.5px;">' + item.name + '</a>' +
                        '<small class="text-muted">' + item.variant + ' &bull; ' + curSym + parseFloat(item.price).toFixed(2) + '</small>' +
                        '<div class="d-flex align-items-center gap-2 mt-1">' +
                            '<button type="button" class="btn btn-sm btn-light border px-2 py-0 sf-cart-dec" data-idx="' + idx + '">-</button>' +
                            '<span class="fw-semibold" style="font-size:13px;">' + item.qty + '</span>' +
                            '<button type="button" class="btn btn-sm btn-light border px-2 py-0 sf-cart-inc" data-idx="' + idx + '">+</button>' +
                            '<button type="button" class="btn btn-sm text-danger ms-auto p-0 sf-cart-rem" data-idx="' + idx + '"><i class="las la-trash"></i></button>' +
                        '</div>' +
                    '</div>' +
                '</div>';
                $list.append(row);
            });

            $('#sfCartSubtotal').text(curSym + subtotal.toFixed(2) + ' ' + curText);
            $('#sfCartCheckoutBtn').attr('href', '{{ route('marketplace.checkout') }}');
        };

        window.sfSyncCartUI();

        $(document).on('click', '.sf-open-cart-drawer', function(e) {
            e.preventDefault();
            window.sfSyncCartUI();
            new bootstrap.Offcanvas(document.getElementById('sfCartDrawer')).show();
        });

        $(document).on('click', '.sf-cart-inc', function() {
            var cart = window.sfGetCart();
            var idx = $(this).data('idx');
            if (cart[idx]) { cart[idx].qty++; window.sfSaveCart(cart); }
        });
        $(document).on('click', '.sf-cart-dec', function() {
            var cart = window.sfGetCart();
            var idx = $(this).data('idx');
            if (cart[idx]) {
                if (cart[idx].qty > 1) cart[idx].qty--; else cart.splice(idx, 1);
                window.sfSaveCart(cart);
            }
        });
        $(document).on('click', '.sf-cart-rem', function() {
            var cart = window.sfGetCart();
            cart.splice($(this).data('idx'), 1);
            window.sfSaveCart(cart);
        });

        // Quick View Modal
        var activeQvProduct = null;
        var activeQvVariant = null;

        $(document).on('click', '.sf-quickview-btn', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var url = '{{ url('marketplace/quick-view') }}/' + id;

            $.get(url, function(res) {
                activeQvProduct = res;
                activeQvVariant = res.variants && res.variants[0] ? res.variants[0] : { label: 'Default', raw_price: res.raw_price, price: res.price, old_price: res.old_price };

                $('#qvTitle').text(res.name);
                $('#qvPrice').text(activeQvVariant.price);
                $('#qvOldPrice').text(activeQvVariant.old_price);
                $('#qvDesc').text(res.description);
                $('#qvSku').text(res.sku);
                $('#qvVariantLabel').text(res.variant_label + ':');
                $('#qvQty').val(1);
                $('#qvWishBtn').data('id', res.id);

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

                // Variants with dynamic price update
                var $vars = $('#qvVariants').empty();
                (res.variants || []).forEach(function(v, idx) {
                    var $b = $('<button type="button" class="sf-variant-pill ' + (idx === 0 ? 'active' : '') + '">' + v.label + '</button>');
                    $b.on('click', function() {
                        $('#qvVariants .sf-variant-pill').removeClass('active');
                        $(this).addClass('active');
                        activeQvVariant = v;
                        $('#qvPrice').text(v.price);
                        $('#qvOldPrice').text(v.old_price);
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

        // Quick View Add To Cart
        $('#qvAddToCartBtn').on('click', function(e) {
            e.preventDefault();
            if (!activeQvProduct || !activeQvVariant) return;
            window.sfAddToCart({
                id: activeQvProduct.id,
                name: activeQvProduct.name,
                price: activeQvVariant.raw_price,
                variant: activeQvVariant.label,
                qty: parseInt($('#qvQty').val(), 10) || 1,
                image: activeQvProduct.images[0] || '',
                url: activeQvProduct.details_url
            });
        });
    })(jQuery);
    </script>
    @stack('script')
</body>
</html>
