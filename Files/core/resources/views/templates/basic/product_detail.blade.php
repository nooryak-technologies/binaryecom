@extends($activeTemplate . 'layouts.marketplace')

@section('content')
@php
    $galleryImages = collect([getImage(getFilePath('products') . '/' . $product->thumbnail, getFileSize('products'))]);
    foreach ($product->images ?? [] as $img) {
        $galleryImages->push(getImage(getFilePath('products') . '/' . $img->name, getFileSize('products')));
    }
    $sku         = $product->sku ?: ('BE-' . str_pad($product->id, 6, '0', STR_PAD_LEFT));
    $rawVariants = is_array($product->variants) && count($product->variants) ? $product->variants : ['500g', '1kg', '2kg'];
    $basePrice   = (float) $product->price;
    $variants    = [];
    foreach ($rawVariants as $vIdx => $v) {
        if (str_contains($v, ':')) {
            [$vLabel, $vPrice] = array_pad(explode(':', $v, 2), 2, $basePrice);
            $vPrice = (float) $vPrice;
        } else {
            $vLabel = $v;
            $vPrice = $basePrice * ($vIdx + 1);
        }
        $variants[] = [
            'label'     => trim($vLabel),
            'raw_price' => $vPrice,
            'price'     => showAmount($vPrice),
            'old_price' => showAmount($vPrice * 1.15),
            'save'      => showAmount(($vPrice * 1.15) - $vPrice),
        ];
    }
    $firstVariant = $variants[0];
    $oldPrice     = $firstVariant['raw_price'] * 1.15;
    $savings      = $oldPrice - $firstVariant['raw_price'];
@endphp

<section class="pb-5">
    <div class="container">
        <!-- Page Banner -->
        <div class="sf-shop-banner">
            <div>
                <h1>{{ __($product->name) }}</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <span class="current">@lang('Product Details')</span>
                </div>
            </div>
        </div>

        <!-- Main Product Details Row -->
        <div class="row g-4 g-lg-5 align-items-start">
            <!-- Left: Vertical Thumbnails + Main Image -->
            <div class="col-lg-5">
                <div class="sf-pd-gallery">
                    <div class="sf-pd-thumbs">
                        @foreach ($galleryImages as $idx => $imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ __($product->name) }}" class="sf-pd-thumb {{ $idx === 0 ? 'active' : '' }}" data-src="{{ $imgSrc }}">
                        @endforeach
                    </div>
                    <div class="sf-pd-main-img">
                        <img src="{{ $galleryImages->first() }}" alt="{{ __($product->name) }}" id="sfPdMainImg">
                    </div>
                </div>
            </div>

            <!-- Right: Info, Variants, Buy Now Box, Dynamic Coupons -->
            <div class="col-lg-7">
                <h2 class="fw-bold mb-2" style="font-size:26px;color:#16324f;">{{ __($product->name) }}</h2>

                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="text-warning" style="font-size:14px;">
                        <i class="las la-star"></i>
                        <span class="text-muted">0.0 (0 @lang('Reviews'))</span>
                    </span>
                    @if ($product->quantity > 0)
                        <span class="sf-instock-badge"><i class="las la-check"></i> @lang('In Stock')</span>
                    @else
                        <span class="badge bg-danger">@lang('Out of Stock')</span>
                    @endif
                </div>

                <div class="d-flex align-items-baseline gap-2 mb-3">
                    <span class="fw-bold" id="pdCurrentPrice" style="font-size:24px;color:#1d4ed8;">{{ $firstVariant['price'] }}</span>
                    <span class="text-muted text-decoration-line-through" id="pdOldPrice" style="font-size:17px;">{{ $firstVariant['old_price'] }}</span>
                </div>

                <p class="text-muted mb-3" style="font-size:14px;line-height:1.6;">
                    {{ strLimit(strip_tags($product->description), 160) }}
                </p>

                <div class="mb-3" style="font-size:13.5px;color:#334155;">
                    <strong>@lang('SKU') :</strong> {{ $sku }}
                    @if($product->bv > 0)
                        <span class="ms-3 badge bg-warning text-dark">{{ $product->bv }} BV</span>
                    @endif
                </div>

                <!-- Dynamic Variants -->
                @if (count($variants))
                    <div class="mb-3">
                        <div class="fw-semibold mb-2" style="font-size:13.5px;color:#16324f;">{{ __($product->variant_label ?: 'Select Pack') }}:</div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($variants as $vIdx => $variant)
                                <button type="button"
                                    class="sf-variant-pill {{ $vIdx === 0 ? 'active' : '' }}"
                                    data-variant="{{ $variant['label'] }}"
                                    data-raw-price="{{ $variant['raw_price'] }}"
                                    data-price="{{ $variant['price'] }}"
                                    data-old-price="{{ $variant['old_price'] }}"
                                    data-save="{{ $variant['save'] }}">
                                    {{ $variant['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity + Add To Cart + Wishlist -->
                <div class="d-flex align-items-center gap-2 flex-wrap mb-4">
                    <div class="sf-qty-stepper" style="height:42px;padding:0 8px;">
                        <button type="button" class="sf-qty-btn sf-qty-dec">-</button>
                        <input type="text" class="sf-qty-input cart-count" value="1" readonly>
                        <button type="button" class="sf-qty-btn sf-qty-inc">+</button>
                    </div>

                    @if ($product->quantity > 0)
                        <button type="button" class="sf-pd-addcart-btn" id="pdAddToCartBtn"
                            data-id="{{ $product->id }}"
                            data-name="{{ __($product->name) }}"
                            data-image="{{ $galleryImages->first() }}"
                            data-url="{{ route('product.details', ['id' => $product->id, 'slug' => slug($product->name)]) }}">
                            <i class="las la-shopping-cart me-2"></i> @lang('Add To Cart')
                        </button>
                    @endif

                    <button type="button" class="sf-qv-wish-btn sf-wishlist-btn" data-id="{{ $product->id }}" style="height:42px;width:42px;">
                        <i class="lar la-heart"></i>
                    </button>
                </div>

                <!-- Extra Fast Shipping Dark-Green Buy Now Box -->
                @if ($product->quantity > 0)
                    <div class="sf-fast-ship-box mb-2 purchaseBtn" data-id="{{ $product->id }}" data-name="{{ $product->name }}" style="cursor:pointer;">
                        <div class="sf-fast-ship-top">
                            <span class="sf-pulse-dot"></span>
                            <span>⚡ @lang('EXTRA FAST SHIPPING ON PREPAID ORDERS')</span>
                        </div>
                        <div class="sf-fast-ship-main">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <span class="fw-bold text-white" style="font-size:16px;letter-spacing:0.5px;">
                                    @lang('BUY NOW') <span class="sf-buynow-arrow"><i class="las la-arrow-right"></i></span>
                                </span>
                                <div class="sf-pay-icons">
                                    <span class="sf-pay-pill">G Pay</span>
                                    <span class="sf-pay-pill">Pe</span>
                                    <span class="sf-pay-pill">Paytm</span>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="d-flex align-items-baseline gap-2 justify-content-end">
                                    <span class="text-white-50 text-decoration-line-through" id="pdBuyOldPrice" style="font-size:13px;">{{ $firstVariant['old_price'] }}</span>
                                    <span class="fw-bold" id="pdBuyPrice" style="font-size:19px;color:#4ade80;">{{ $firstVariant['price'] }}</span>
                                </div>
                                <span class="sf-save-pill" id="pdSavePill">@lang('Save') {{ $firstVariant['save'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mb-4" style="font-size:12.5px;color:#0c5e42;">
                        <i class="las la-check-circle"></i> @lang('86% of customers choose Pay Online for faster, hassle-free delivery')
                    </div>
                @endif

                <!-- Dynamic Coupons Row -->
                @if ($coupons->count())
                    <div class="sf-coupons-row">
                        @foreach ($coupons as $coupon)
                            <div class="sf-coupon-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="sf-coupon-badge">{{ __($coupon->badge_text ?: 'SPECIAL OFFER') }}</span>
                                    <span class="text-muted" style="font-size:10px;font-weight:600;">@lang('TAP TO COPY')</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <div class="fw-bold" style="font-size:14.5px;color:#16324f;">{{ __($coupon->title) }}</div>
                                        <div class="text-muted" style="font-size:11.5px;">{{ __($coupon->subtitle) }}</div>
                                    </div>
                                    <button type="button" class="sf-coupon-code-btn" data-code="{{ $coupon->code }}">
                                        {{ $coupon->code }} <i class="lar la-copy ms-1"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Description & Specifications -->
        <div class="mt-5 pt-3 border-top">
            <ul class="nav nav-tabs mb-4" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#pdDesc" type="button">@lang('Description')</button>
                </li>
                @if ($product->specifications)
                    <li class="nav-item">
                        <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#pdSpecs" type="button">@lang('Specifications')</button>
                    </li>
                @endif
            </ul>
            <div class="tab-content bg-white p-4 rounded-3 border">
                <div class="tab-pane fade show active text-muted" id="pdDesc" style="line-height:1.8;">
                    @php echo $product->description; @endphp
                </div>
                @if ($product->specifications)
                    <div class="tab-pane fade" id="pdSpecs">
                        <table class="table table-bordered mb-0">
                            <tbody>
                                @foreach ($product->specifications as $specification)
                                    <tr>
                                        <th style="width:30%;">{{ @$specification['name'] ?? @$specification['title'] }}</th>
                                        <td>{{ @$specification['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if ($relates->count())
            <div class="mt-5">
                <div class="sf-section-head">
                    <h2 class="sf-section-title">@lang('Related Products')</h2>
                </div>
                <div class="row row-cols-2 row-cols-md-4 g-3">
                    @foreach ($relates->take(4) as $rel)
                        <div class="col">
                            @include($activeTemplate . 'partials.product_card', ['product' => $rel, 'showMeta' => true])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Purchase Confirmation Modal -->
<div class="modal fade" id="purchaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Confirm Purchase')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.purchase') }}" method="post">
                @csrf
                <input type="hidden" name="quantity">
                <input type="hidden" name="product_id">
                <div class="modal-body">
                    <p>@lang('Are you sure you want to purchase') <strong class="p_name"></strong> (<span class="p_qty">1</span>)?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="sf-btn-green">@lang('Confirm Order')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
(function($) {
    "use strict";

    // Gallery thumbnail switch
    $('.sf-pd-thumb').on('click', function() {
        $('.sf-pd-thumb').removeClass('active');
        $(this).addClass('active');
        $('#sfPdMainImg').attr('src', $(this).data('src'));
    });

    // Variant selection + dynamic price update
    var selectedVariant = $('.sf-variant-pill.active').data('variant') || 'Default';
    var selectedRawPrice = parseFloat($('.sf-variant-pill.active').data('raw-price')) || {{ $firstVariant['raw_price'] }};

    $('.sf-variant-pill').on('click', function() {
        $('.sf-variant-pill').removeClass('active');
        $(this).addClass('active');
        selectedVariant = $(this).data('variant');
        selectedRawPrice = parseFloat($(this).data('raw-price')) || selectedRawPrice;

        $('#pdCurrentPrice').text($(this).data('price'));
        $('#pdOldPrice').text($(this).data('old-price'));
        $('#pdBuyPrice').text($(this).data('price'));
        $('#pdBuyOldPrice').text($(this).data('old-price'));
        $('#pdSavePill').text('@lang('Save') ' + $(this).data('save'));
    });

    // Add To Cart (stores in Cart Drawer / localStorage)
    $('#pdAddToCartBtn').on('click', function() {
        window.sfAddToCart({
            id: $(this).data('id'),
            name: $(this).data('name'),
            price: selectedRawPrice,
            variant: selectedVariant,
            qty: parseInt($('.cart-count').val(), 10) || 1,
            image: $(this).data('image'),
            url: $(this).data('url')
        });
    });

    // Quantity stepper
    $(document).on('click', '.sf-qty-inc', function() {
        var $input = $(this).siblings('.sf-qty-input');
        $input.val((parseInt($input.val(), 10) || 1) + 1);
    });
    $(document).on('click', '.sf-qty-dec', function() {
        var $input = $(this).siblings('.sf-qty-input');
        var val = parseInt($input.val(), 10) || 1;
        if (val > 1) $input.val(val - 1);
    });

    // Coupon tap-to-copy
    $('.sf-coupon-code-btn').on('click', function() {
        var code = $(this).data('code');
        if (navigator.clipboard) {
            navigator.clipboard.writeText(code);
        }
        notify('success', 'Coupon code ' + code + ' copied!');
    });

    // Purchase modal
    $('.purchaseBtn').on('click', function() {
        var modal = $('#purchaseModal');
        var qty = $('.cart-count').val() || 1;
        modal.find('.p_name').text($(this).data('name'));
        modal.find('.p_qty').text(qty);
        modal.find('[name=quantity]').val(qty);
        modal.find('[name=product_id]').val($(this).data('id'));
        new bootstrap.Modal(document.getElementById('purchaseModal')).show();
    });
})(jQuery);
</script>
@endpush
