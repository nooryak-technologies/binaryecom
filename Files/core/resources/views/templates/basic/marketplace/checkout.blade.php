@extends($activeTemplate . 'layouts.marketplace')

@section('content')
<section class="pb-5">
    <div class="container">
        <div class="sf-shop-banner">
            <div>
                <h1>@lang('Checkout')</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <a href="{{ route('marketplace.shop') }}">@lang('Shop')</a> / <span class="current">@lang('Checkout')</span>
                </div>
            </div>
            @guest
                <div class="text-muted" style="font-size:13.5px;">
                    @lang('Ordering as Guest') &bull; <a href="{{ route('user.login') }}" class="text-success fw-semibold text-decoration-none">@lang('Sign in')</a> @lang('if you want to pay with Wallet & earn BV')
                </div>
            @endguest
        </div>

        <form action="{{ route('marketplace.order.place') }}" method="POST" id="sfCheckoutForm">
            @csrf
            <input type="hidden" name="items" id="coItemsInput">
            <input type="hidden" name="coupon_code" id="coCouponInput">

            <div class="row g-4">
                <!-- Left: Customer & Shipping Details + Payment Method -->
                <div class="col-lg-7">
                    <div class="bg-white rounded-3 border p-4 mb-4">
                        <h5 class="fw-bold mb-3" style="color:#16324f;">@lang('Shipping & Contact Details')</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:13.5px;">@lang('Full Name') <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', @$user->fullname) }}" placeholder="@lang('Enter your full name')" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:13.5px;">@lang('Phone Number') <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', @$user->mobile) }}" placeholder="@lang('Enter phone number')" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" style="font-size:13.5px;">@lang('Email Address') <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', @$user->email) }}" placeholder="@lang('Enter email for order confirmation')" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" style="font-size:13.5px;">@lang('Delivery Address') <span class="text-danger">*</span></label>
                                <textarea name="shipping_address" rows="3" class="form-control" placeholder="@lang('House no, Street, City, State, PIN Code')" required>{{ old('shipping_address', @$user ? trim(@$user->address->address . ', ' . @$user->address->city . ', ' . @$user->address->state . ' ' . @$user->address->zip, ', ') : '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3 border p-4">
                        <h5 class="fw-bold mb-3" style="color:#16324f;">@lang('Payment Method')</h5>
                        <div class="d-flex flex-column gap-3">
                            <label class="d-flex align-items-center justify-content-between p-3 border rounded-3" style="cursor:pointer;">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="radio" name="payment_method" value="cod" class="form-check-input mt-0" checked>
                                    <div>
                                        <div class="fw-semibold" style="color:#16324f;">@lang('Cash on Delivery (COD) / Pay on Delivery')</div>
                                        <small class="text-muted">@lang('Available for both Guest and Registered customers')</small>
                                    </div>
                                </div>
                                <i class="las la-money-bill-wave fs-3 text-success"></i>
                            </label>

                            @auth
                                <label class="d-flex align-items-center justify-content-between p-3 border rounded-3" style="cursor:pointer;">
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="radio" name="payment_method" value="wallet" class="form-check-input mt-0">
                                        <div>
                                            <div class="fw-semibold" style="color:#16324f;">@lang('Pay via Wallet Balance')</div>
                                            <small class="text-success fw-semibold">@lang('Available Balance'): {{ showAmount($user->balance) }}</small>
                                        </div>
                                    </div>
                                    <i class="las la-wallet fs-3 text-primary"></i>
                                </label>

                                <label class="d-flex align-items-center justify-content-between p-3 border rounded-3" style="cursor:pointer;">
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="radio" name="payment_method" value="repurchase_wallet" class="form-check-input mt-0">
                                        <div>
                                            <div class="fw-semibold" style="color:#16324f;">@lang('Pay via Repurchase / Shopping Wallet')</div>
                                            <small class="text-success fw-semibold">@lang('Available Repurchase Balance'): {{ showAmount($user->repurchase_balance ?? 0) }}</small>
                                        </div>
                                    </div>
                                    <i class="las la-shopping-bag fs-3 text-warning"></i>
                                </label>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary + Coupon -->
                <div class="col-lg-5">
                    <div class="bg-white rounded-3 border p-4">
                        <h5 class="fw-bold mb-3" style="color:#16324f;">@lang('Order Summary')</h5>

                        <div id="coOrderItems" class="mb-3"></div>

                        <!-- Coupon Input -->
                        <div class="mb-3 pt-2 border-top">
                            <label class="form-label fw-semibold" style="font-size:13px;">@lang('Have a Coupon Code?')</label>
                            <div class="input-group">
                                <input type="text" id="coCouponField" class="form-control" placeholder="@lang('Enter code (e.g. 2027, BF123)')">
                                <button type="button" class="btn btn-dark fw-semibold" id="coApplyCouponBtn">@lang('Apply')</button>
                            </div>
                            <div id="coCouponMsg" class="mt-1" style="font-size:12.5px;"></div>
                            @if ($coupons->count())
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($coupons as $c)
                                        <button type="button" class="sf-coupon-code-btn sf-pick-coupon" data-code="{{ $c->code }}" style="font-size:11px;padding:3px 8px;">
                                            {{ $c->code }} ({{ $c->discount_type == 1 ? getAmount($c->discount_amount).'%' : showAmount($c->discount_amount) }})
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="border-top pt-3 d-flex flex-column gap-2" style="font-size:14px;">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">@lang('Subtotal')</span>
                                <span class="fw-semibold" id="coSubtotal">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between text-success d-none" id="coDiscountRow">
                                <span>@lang('Coupon Discount')</span>
                                <span class="fw-semibold" id="coDiscount">-0.00</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-1 fs-5 fw-bold" style="color:#16324f;">
                                <span>@lang('Total')</span>
                                <span class="text-success" id="coTotal">0.00</span>
                            </div>
                        </div>

                        <button type="submit" class="sf-qv-cart-btn mt-4 border-0" id="coPlaceOrderBtn">
                            <i class="las la-check-circle me-2"></i> @lang('Place Order')
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('script')
<script>
(function($) {
    "use strict";

    var curSym = '{{ gs('cur_sym') }}';
    var curText = '{{ gs('cur_text') }}';
    var buyNowItem = @json($buyNowItem);
    var isBuyNow = !!buyNowItem;
    var items = isBuyNow ? [buyNowItem] : window.sfGetCart();
    var subtotal = 0;

    function renderCheckoutSummary() {
        var $container = $('#coOrderItems').empty();
        subtotal = 0;

        if (!items.length) {
            $container.html('<div class="text-center py-4 text-muted">@lang('No items in your cart.') <a href="{{ route('marketplace.shop') }}" class="text-success fw-semibold">@lang('Go to Shop')</a></div>');
            $('#coPlaceOrderBtn').prop('disabled', true).css('opacity', 0.6);
            $('#coSubtotal, #coTotal').text(curSym + '0.00 ' + curText);
            return;
        }

        items.forEach(function(item) {
            var lineTotal = (parseFloat(item.price) || 0) * (parseInt(item.qty, 10) || 1);
            subtotal += lineTotal;
            $container.append(
                '<div class="d-flex gap-3 align-items-center py-2 border-bottom">' +
                    '<img src="' + item.image + '" style="width:54px;height:54px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;">' +
                    '<div class="flex-grow-1 min-width-0">' +
                        '<div class="fw-semibold text-dark text-truncate" style="font-size:13.5px;">' + item.name + '</div>' +
                        '<small class="text-muted">' + item.variant + ' &times; ' + item.qty + '</small>' +
                    '</div>' +
                    '<div class="fw-semibold text-dark" style="font-size:13.5px;">' + curSym + lineTotal.toFixed(2) + '</div>' +
                '</div>'
            );
        });

        $('#coSubtotal, #coTotal').text(curSym + subtotal.toFixed(2) + ' ' + curText);
        $('#coItemsInput').val(JSON.stringify(items.map(function(i) {
            return { id: i.id, variant: i.variant, qty: i.qty };
        })));
    }

    renderCheckoutSummary();

    $('.sf-pick-coupon').on('click', function() {
        $('#coCouponField').val($(this).data('code'));
        $('#coApplyCouponBtn').click();
    });

    $('#coApplyCouponBtn').on('click', function() {
        var code = $.trim($('#coCouponField').val());
        if (!code || subtotal <= 0) return;

        $.post('{{ route('marketplace.coupon.apply') }}', {
            _token: '{{ csrf_token() }}',
            code: code,
            subtotal: subtotal
        }, function(res) {
            if (res.success) {
                $('#coCouponInput').val(res.code);
                $('#coDiscountRow').removeClass('d-none');
                $('#coDiscount').text('-' + res.discount_fmt);
                $('#coTotal').text(res.total_fmt);
                $('#coCouponMsg').html('<span class="text-success fw-semibold">' + res.message + '</span>');
            } else {
                $('#coCouponInput').val('');
                $('#coDiscountRow').addClass('d-none');
                $('#coTotal').text(curSym + subtotal.toFixed(2) + ' ' + curText);
                $('#coCouponMsg').html('<span class="text-danger">' + res.message + '</span>');
            }
        });
    });

    $('#sfCheckoutForm').on('submit', function() {
        if (!isBuyNow) {
            sessionStorage.setItem('sf_clear_cart_on_success', '1');
        }
    });
})(jQuery);
</script>
@endpush
