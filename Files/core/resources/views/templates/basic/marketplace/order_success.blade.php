@extends($activeTemplate . 'layouts.marketplace')

@section('content')
@php
    $firstOrder  = $orders->first();
    $grandTotal  = $orders->sum('total_price');
    $totalDisc   = $orders->sum('discount_amount');
@endphp

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 border p-4 p-md-5 text-center shadow-sm">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:72px;height:72px;background:#dcfce7;color:#15803d;font-size:36px;">
                        <i class="las la-check"></i>
                    </div>
                    <h2 class="fw-bold mb-2" style="color:#16324f;">@lang('Order Placed Successfully!')</h2>
                    <p class="text-muted mb-4">
                        @lang('Thank you for shopping with') <strong>{{ __(gs('site_name')) }}</strong>. @lang('Your order number is') <strong class="text-dark">#{{ $trx }}</strong>.
                    </p>

                    <div class="text-start border rounded-3 p-3 p-md-4 mb-4 bg-light">
                        <div class="row g-2 mb-3" style="font-size:13.5px;">
                            <div class="col-md-6"><strong>@lang('Customer'):</strong> {{ $firstOrder->guest_name ?? @$firstOrder->user->fullname }}</div>
                            <div class="col-md-6"><strong>@lang('Phone'):</strong> {{ $firstOrder->guest_phone }}</div>
                            <div class="col-md-6"><strong>@lang('Email'):</strong> {{ $firstOrder->guest_email }}</div>
                            <div class="col-md-6"><strong>@lang('Payment'):</strong> {{ strtoupper($firstOrder->payment_method) }}</div>
                            <div class="col-12"><strong>@lang('Delivery Address'):</strong> {{ $firstOrder->shipping_address }}</div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm bg-white rounded mb-0">
                                <thead>
                                    <tr>
                                        <th>@lang('Product')</th>
                                        <th>@lang('Variant')</th>
                                        <th>@lang('Qty')</th>
                                        <th class="text-end">@lang('Total')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>{{ __(@$order->product->name) }}</td>
                                            <td>{{ $order->variant ?: '-' }}</td>
                                            <td>{{ $order->quantity }}</td>
                                            <td class="text-end">{{ showAmount($order->total_price) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    @if ($totalDisc > 0)
                                        <tr>
                                            <td colspan="3" class="text-end text-success">@lang('Coupon Discount') ({{ $firstOrder->coupon_code }})</td>
                                            <td class="text-end text-success">-{{ showAmount($totalDisc) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th colspan="3" class="text-end">@lang('Grand Total')</th>
                                        <th class="text-end text-success">{{ showAmount($grandTotal) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('marketplace.shop') }}" class="sf-btn-green">@lang('Continue Shopping')</a>
                        @auth
                            <a href="{{ route('user.orders') }}" class="sf-btn-navy" style="padding:11px 22px;border-radius:8px;">@lang('View My Orders')</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('script')
<script>
(function() {
    if (sessionStorage.getItem('sf_clear_cart_on_success') === '1') {
        localStorage.removeItem('sf_cart');
        sessionStorage.removeItem('sf_clear_cart_on_success');
        if (window.sfSyncCartUI) window.sfSyncCartUI();
    }
})();
</script>
@endpush
