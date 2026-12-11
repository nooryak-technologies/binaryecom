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
            <div class="col-lg-7 product-single-details">
                <h2 class="fw-bold mb-2" style="font-size:24px;color:#1e293b;line-height:1.25;">{{ __($product->name) }}</h2>

                <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                    <span class="text-warning" style="font-size:15px;">
                        <i class="las la-star"></i>
                        <span class="text-muted" style="font-size:14px;">0.0 (0 @lang('Reviews'))</span>
                    </span>
                    @if ($product->quantity > 0)
                        <span class="sf-instock-badge" style="background:#d1fae5;color:#065f46;padding:4px 10px;border-radius:6px;font-size:12.5px;font-weight:700;"><i class="las la-check"></i> @lang('In Stock')</span>
                    @else
                        <span class="badge bg-danger">@lang('Out of Stock')</span>
                    @endif
                </div>

                <div class="d-flex align-items-baseline gap-2 mb-3">
                    <span class="fw-bold" id="pdCurrentPrice" style="font-size:26px;color:#2563eb;line-height:1.1;">{{ $firstVariant['price'] }}</span>
                    <span class="text-muted text-decoration-line-through" id="pdOldPrice" style="font-size:19px;font-weight:600;color:#64748b !important;">{{ $firstVariant['old_price'] }}</span>
                </div>

                <p class="text-muted mb-3" style="font-size:14px;line-height:1.55;">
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
                        <div class="fw-bold mb-2" style="font-size:14px;color:#1d4ed8;">{{ __($product->variant_label ?: 'Select Pack') }}:</div>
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

                <!-- Single-Row Action Bar: [- 1 +] + Add To Cart + Wishlist -->
                <div class="product-action-single-row d-flex align-items-center flex-nowrap gap-2 mb-3">
                    <div class="sf-qty-stepper" style="height:42px;padding:0 6px;border-radius:8px;border:1px solid #e2e8f0;flex-shrink:0;">
                        <button type="button" class="sf-qty-btn sf-qty-dec">-</button>
                        <input type="text" class="sf-qty-input cart-count" value="1" readonly style="width:34px;text-align:center;">
                        <button type="button" class="sf-qty-btn sf-qty-inc">+</button>
                    </div>

                    @if ($product->quantity > 0)
                        <button type="button" class="sf-pd-addcart-btn" id="pdAddToCartBtn"
                            style="height:42px;padding:0 22px;border-radius:8px;background:#2563eb;color:#fff;font-weight:700;font-size:14px;border:0;white-space:nowrap;"
                            data-id="{{ $product->id }}"
                            data-name="{{ __($product->name) }}"
                            data-image="{{ $galleryImages->first() }}"
                            data-url="{{ route('product.details', ['id' => $product->id, 'slug' => slug($product->name)]) }}">
                            <i class="las la-cart-plus me-1"></i> @lang('Add To Cart')
                        </button>
                    @endif

                    <button type="button" class="sf-qv-wish-btn sf-wishlist-btn" data-id="{{ $product->id }}" style="height:42px;width:42px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;flex-shrink:0;">
                        <i class="lar la-heart"></i>
                    </button>
                </div>

                <!-- Extra Fast Shipping Dark-Green Buy Now Box (Exact Launchshop Pixel Match) -->
                @if ($product->quantity > 0)
                    <div class="product-buy-now-wrapper mb-3">
                        <div class="product-buy-now-card" id="pdBuyNowBox" data-id="{{ $product->id }}" role="button" tabindex="0">
                            <div class="buy-now-shipping-tag">
                                <span class="pulse-dot"></span>
                                <span>⚡ @lang('EXTRA FAST SHIPPING ON PREPAID ORDERS')</span>
                            </div>
                            <div class="buy-now-main-row">
                                <div class="buy-now-left-col">
                                    <span class="buy-now-heading-text">@lang('BUY NOW')</span>
                                    <span class="buy-now-arrow-btn"><i class="las la-arrow-right"></i></span>
                                    <div class="buy-now-payment-capsule">
                                        <span class="pay-logo-badge gpay" title="Google Pay">
                                            <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3h3.88c2.27-2.09 3.66-5.17 3.66-9.09z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.1C3.27 21.43 7.35 24 12 24z"/><path fill="#FBBC05" d="M5.28 14.32c-.25-.72-.38-1.49-.38-2.32s.13-1.6.38-2.32V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.1z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.27 2.57 1.25 6.58l4.03 3.1c.95-2.83 3.6-4.93 6.72-4.93z"/></svg>
                                        </span>
                                        <span class="pay-logo-badge phonepe" title="PhonePe">पे</span>
                                        <span class="pay-logo-badge paytm" title="Paytm">Paytm</span>
                                    </div>
                                </div>
                                <div class="buy-now-price-col">
                                    <div class="buy-now-v-divider"></div>
                                    <div class="text-end">
                                        <div class="d-flex align-items-baseline justify-content-end gap-1">
                                            <span class="buy-now-old-price" id="pdBuyOldPrice">{{ $firstVariant['old_price'] }}</span>
                                            <span class="buy-now-current-price" id="pdBuyPrice">{{ $firstVariant['price'] }}</span>
                                        </div>
                                        <div class="buy-now-save-tag" id="pdSavePill">@lang('Save') {{ $firstVariant['save'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="buy-now-trust-footer">
                            <i class="las la-check-circle text-success"></i>
                            <span>@lang('86% of customers choose Pay Online for faster, hassle-free delivery')</span>
                        </div>
                    </div>
                @endif

                <!-- Horizontal Ticket Coupons Strip -->
                @if ($coupons->count())
                    <div class="product-coupons-wrapper">
                        <div class="coupons-scroll-track">
                            @foreach ($coupons as $coupon)
                                <div class="coupon-ticket-item">
                                    <div class="ticket-info-box">
                                        <div class="ticket-badge-pill"><span>{{ __($coupon->badge_text ?: 'SPECIAL Offer 🎁') }}</span></div>
                                        <h4 class="ticket-title-text">{{ __($coupon->title) }}</h4>
                                        <p class="ticket-desc-text">{{ __($coupon->subtitle) }}</p>
                                    </div>
                                    <div class="ticket-perforation">
                                        <span class="notch top-cut"></span>
                                        <span class="dashed-stitch"></span>
                                        <span class="notch bottom-cut"></span>
                                    </div>
                                    <div class="ticket-action-box sf-coupon-code-btn" data-code="{{ $coupon->code }}" title="Click to copy coupon code">
                                        <span class="tap-copy-hint">@lang('TAP TO COPY')</span>
                                        <div class="coupon-code-pill">
                                            <span class="coupon-code-val">{{ $coupon->code }}</span>
                                            <i class="lar la-copy copy-ico"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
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

@push('style')
<style>
.product-single-details .product-buy-now-card {
    background: linear-gradient(135deg, #15552f 0%, #0e3d21 100%);
    border-radius: 14px;
    padding: 10px 16px 12px;
    cursor: pointer;
    box-shadow: 0 8px 22px rgba(14, 61, 33, 0.22);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    color: #ffffff;
}
.product-single-details .product-buy-now-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 26px rgba(14, 61, 33, 0.3);
}
.product-single-details .buy-now-shipping-tag {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.4px;
    color: #ffffff;
    padding-bottom: 7px;
    margin-bottom: 8px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
}
.product-single-details .pulse-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #26e36d;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(38, 227, 109, 0.7);
    animation: sfPulseGreen 1.8s infinite;
}
@keyframes sfPulseGreen {
    0% { box-shadow: 0 0 0 0 rgba(38, 227, 109, 0.7); }
    70% { box-shadow: 0 0 0 7px rgba(38, 227, 109, 0); }
    100% { box-shadow: 0 0 0 0 rgba(38, 227, 109, 0); }
}
.product-single-details .buy-now-main-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: nowrap;
}
.product-single-details .buy-now-left-col { display: flex; align-items: center; }
.product-single-details .buy-now-heading-text {
    font-size: 18px;
    font-weight: 900;
    color: #ffffff !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}
.product-single-details .buy-now-arrow-btn {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.22);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    margin-left: 8px;
    flex-shrink: 0;
}
.product-single-details .buy-now-payment-capsule {
    background: rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 30px;
    padding: 3px 10px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-left: 10px;
    flex-shrink: 0;
}
.product-single-details .pay-logo-badge { display: inline-flex; align-items: center; justify-content: center; font-weight: 700; }
.product-single-details .pay-logo-badge.gpay { width: 22px; height: 22px; background: #ffffff; border-radius: 50%; }
.product-single-details .pay-logo-badge.phonepe { background: #5f259f; color: #ffffff; width: 22px; height: 22px; border-radius: 50%; font-size: 12px; }
.product-single-details .pay-logo-badge.paytm { background: #00b9f5; color: #ffffff; border-radius: 4px; padding: 1px 6px; font-size: 10px; font-weight: 800; }
.product-single-details .buy-now-price-col { display: flex; align-items: center; }
.product-single-details .buy-now-v-divider { width: 1px; height: 34px; background-color: rgba(255, 255, 255, 0.2); margin-right: 12px; flex-shrink: 0; }
.product-single-details .buy-now-old-price { font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.7); text-decoration: line-through; margin-right: 6px; white-space: nowrap; }
.product-single-details .buy-now-current-price { font-size: 24px; font-weight: 900; color: #26e36d !important; line-height: 1; letter-spacing: -0.5px; white-space: nowrap; }
.product-single-details .buy-now-save-tag { background: rgba(0, 0, 0, 0.42); color: #ffffff; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 5px; display: inline-block; margin-top: 3px; white-space: nowrap; }
.product-single-details .buy-now-trust-footer { font-size: 12px; color: #166534; font-weight: 600; margin-top: 8px; display: flex; align-items: center; justify-content: center; gap: 6px; text-align: center; }
.product-single-details .coupons-scroll-track { display: flex; gap: 14px; overflow-x: auto; padding: 4px 2px 12px; -webkit-overflow-scrolling: touch; scrollbar-width: thin; }
.product-single-details .coupon-ticket-item { flex: 0 0 auto; min-width: 280px; max-width: 315px; background: #ffffff; border: 1px solid #ede8e1; border-radius: 18px; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05); display: flex; align-items: center; position: relative; overflow: hidden; padding: 12px 10px; }
.product-single-details .ticket-info-box { flex: 1 1 auto; padding-right: 6px; }
.product-single-details .ticket-badge-pill { display: inline-flex; align-items: center; background: #f1f5f9; border-radius: 20px; padding: 2px 6px 2px 4px; margin-bottom: 6px; }
.product-single-details .ticket-badge-pill span { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: #ffffff; padding: 2px 9px; border-radius: 12px; font-size: 10px; font-weight: 700; }
.product-single-details .ticket-title-text { font-size: 15px; font-weight: 800; color: #111827; margin: 0 0 3px; line-height: 1.25; }
.product-single-details .ticket-desc-text { font-size: 11px; color: #64748b; margin: 0; line-height: 1.35; }
.product-single-details .ticket-perforation { width: 1px; height: 100%; position: relative; display: flex; flex-direction: column; align-items: center; margin: 0 10px; min-height: 66px; }
.product-single-details .ticket-perforation .dashed-stitch { width: 1px; height: 100%; border-left: 1.5px dashed #cbd5e1; }
.product-single-details .ticket-perforation .notch { width: 14px; height: 14px; background-color: #faf7f2; border-radius: 50%; position: absolute; left: -7px; z-index: 2; border: 1px solid #ede8e1; }
.product-single-details .ticket-perforation .top-cut { top: -18px; }
.product-single-details .ticket-perforation .bottom-cut { bottom: -18px; }
.product-single-details .ticket-action-box { flex: 0 0 auto; text-align: center; padding-left: 4px; cursor: pointer; }
.product-single-details .tap-copy-hint { display: block; font-size: 9px; font-weight: 700; color: #64748b; letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 4px; }
.product-single-details .coupon-code-pill { border: 1.5px dashed #f97316; background: #fff7ed; border-radius: 8px; padding: 5px 10px; font-size: 13px; font-weight: 800; color: #ea580c; display: inline-flex; align-items: center; gap: 5px; }
@media (max-width: 575px) {
    .product-single-details .product-buy-now-card { padding: 7px 10px 8px; border-radius: 12px; }
    .product-single-details .buy-now-shipping-tag { font-size: 9.5px; }
    .product-single-details .buy-now-heading-text { font-size: 14px; }
    .product-single-details .buy-now-arrow-btn { width: 20px; height: 20px; font-size: 9px; margin-left: 4px; }
    .product-single-details .buy-now-payment-capsule { padding: 2px 6px; gap: 3px; margin-left: 5px; }
    .product-single-details .pay-logo-badge.gpay,
    .product-single-details .pay-logo-badge.phonepe { width: 17px; height: 17px; font-size: 9px; }
    .product-single-details .pay-logo-badge.paytm { font-size: 8px; padding: 1px 4px; }
    .product-single-details .buy-now-v-divider { height: 26px; margin-right: 6px; }
    .product-single-details .buy-now-old-price { font-size: 10.5px; }
    .product-single-details .buy-now-current-price { font-size: 17px; }
    .product-single-details .buy-now-save-tag { font-size: 8.5px; padding: 1px 5px; }
}
</style>
@endpush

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

    // Direct Buy Now -> Checkout page (works for both Guest & Logged-in users with variant + coupons)
    $('#pdBuyNowBox').on('click', function() {
        var qty = parseInt($('.cart-count').val(), 10) || 1;
        var url = '{{ route('marketplace.checkout') }}' +
            '?product_id=' + $(this).data('id') +
            '&variant=' + encodeURIComponent(selectedVariant) +
            '&qty=' + qty;
        window.location.href = url;
    });
})(jQuery);
</script>
@endpush
