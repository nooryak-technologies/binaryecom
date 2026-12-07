@extends($activeTemplate . 'layouts.marketplace')

@section('content')
@php
    $aboutContent   = getContent('about.content', true);
    $serviceContent = getContent('service.content', true);
    $services       = getContent('service.element', false, orderById: true);
@endphp

<section class="pb-5">
    <div class="container">
        <div class="sf-shop-banner">
            <div>
                <h1>@lang('About Us')</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <span class="current">@lang('About Us')</span>
                </div>
            </div>
            <a href="{{ route('marketplace.shop') }}" class="sf-btn-green">@lang('Explore Shop')</a>
        </div>

        <div class="row align-items-center gy-4 py-3">
            <div class="col-lg-6">
                <img src="{{ frontendImage('about', @$aboutContent->data_values->about_image, '700x700') }}" alt="About Store" class="w-100 rounded-4 shadow-sm" style="max-height:420px;object-fit:cover;">
            </div>
            <div class="col-lg-6 ps-lg-4">
                <span class="text-success fw-semibold text-uppercase" style="font-size:13px;">{{ __(@$aboutContent->data_values->heading ?? 'Our Store Story') }}</span>
                <h2 class="fw-bold mt-2 mb-3" style="color:#16324f;">{{ __(@$aboutContent->data_values->sub_heading ?? 'Fresh, Organic & Trusted Marketplace') }}</h2>
                <p class="text-muted mb-4" style="line-height:1.8;">{{ __(@$aboutContent->data_values->description) }}</p>
                <a href="{{ route('marketplace.shop') }}" class="sf-btn-navy">@lang('Start Shopping') <i class="las la-arrow-right"></i></a>
            </div>
        </div>

        @if ($services->count())
        <div class="mt-5">
            <div class="sf-section-head">
                <h2 class="sf-section-title">{{ __(@$serviceContent->data_values->sub_heading ?? 'Why Shop With Us') }}</h2>
            </div>
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="p-4 rounded-3 border bg-white h-100">
                            <div class="text-success mb-2" style="font-size:28px;">@php echo @$service->data_values->icon; @endphp</div>
                            <h5 class="fw-bold mb-2" style="color:#16324f;">{{ __(@$service->data_values->title) }}</h5>
                            <p class="text-muted mb-0" style="font-size:14px;">{{ __(@$service->data_values->description) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
