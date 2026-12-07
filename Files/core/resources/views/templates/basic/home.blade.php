@extends($activeTemplate . 'layouts.frontend')

@section('content')
@php
    $bannerContent  = getContent('banner.content', true);
    $aboutContent   = getContent('about.content', true);
    $serviceContent = getContent('service.content', true);
    $services       = getContent('service.element', false, orderById: true);
    $howContent     = getContent('how_it_works.content', true);
    $howElements    = getContent('how_it_works.element', false, orderById: true);
    $planContent    = getContent('plan.content', true);
    $plans          = \App\Models\Plan::orderBy('price')->active()->get();
    $referContent   = getContent('refer.content', true);
    $testiContent   = getContent('testimonial.content', true);
    $testimonials   = getContent('testimonial.element', false, orderById: true);
    $blogContent    = getContent('blog.content', true);
    $blogs          = getContent('blog.element', false, limit: 3);
@endphp

<div class="organic-body">
    <!-- 1. Hero Section (Dynamic from Admin) -->
    <section class="hero-section">
        <div class="bg-blob"></div>
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6 hero-content">
                    <div class="hero-subtitle">
                        <i class="las la-leaf text-success"></i>
                        {{ __(gs('site_name')) }}
                    </div>
                    <h1 class="hero-title">
                        {{ __(@$bannerContent->data_values->heading ?? 'Build A Business That Nourishes Lives') }}
                    </h1>
                    <p class="hero-description">
                        {{ __(@$bannerContent->data_values->sub_heading ?? 'Join our Binary E-Commerce & Wellness platform where natural, high-quality products meet sustainable network rewards.') }}
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ @$bannerContent->data_values->left_button_link ? url(@$bannerContent->data_values->left_button_link) : route('user.register') }}" class="btn-primary-custom">
                            {{ __(@$bannerContent->data_values->left_button ?? 'Start Your Journey') }} <i class="las la-arrow-right"></i>
                        </a>
                        <a href="{{ route('marketplace.home') }}" class="btn-secondary-custom">
                            @lang('Visit Our Marketplace') <i class="las la-shopping-bag"></i>
                        </a>
                    </div>

                    <div class="hero-features">
                        <div class="hero-feature-item">
                            <div class="hero-feature-icon"><i class="las la-certificate"></i></div>
                            <div class="hero-feature-text">100% Organic <span>Trusted Products</span></div>
                        </div>
                        <div class="hero-feature-item">
                            <div class="hero-feature-icon"><i class="las la-shield-alt"></i></div>
                            <div class="hero-feature-text">Safe & Secure <span>Payments Shield</span></div>
                        </div>
                        <div class="hero-feature-item">
                            <div class="hero-feature-icon"><i class="las la-sitemap"></i></div>
                            <div class="hero-feature-text">Binary Tree <span>Fair Commissions</span></div>
                        </div>
                        <div class="hero-feature-item">
                            <div class="hero-feature-icon"><i class="las la-headset"></i></div>
                            <div class="hero-feature-text">Support 24/7 <span>Always Available</span></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 hero-image-container">
                    <div class="position-relative">
                        <div class="hero-decorative-shape"></div>
                        <img src="{{ frontendImage('banner', @$bannerContent->data_values->image, '1920x1280') }}" alt="{{ __(gs('site_name')) }}" class="hero-main-img">
                        <div class="trusted-widget">
                            <div class="trusted-avatars">
                                <div class="trusted-avatar" style="background-image: url('{{ asset('assets/images/default-user.png') }}');"></div>
                                <div class="trusted-avatar" style="background-image: url('{{ asset('assets/images/default-user.png') }}'); margin-left: -12px;"></div>
                                <div class="trusted-avatar" style="background-image: url('{{ asset('assets/images/default-user.png') }}'); margin-left: -12px;"></div>
                            </div>
                            <div>
                                <h5 class="trusted-title">@lang('Trusted By Thousands')</h5>
                                <span class="trusted-badge">10K+</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. About Us (Dynamic from Admin) -->
    @if ($aboutContent)
    <section class="about-mlm-section" id="about">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="about-mlm-img-wrap">
                        <img src="{{ frontendImage('about', @$aboutContent->data_values->about_image, '700x700') }}" alt="About Us" class="img-fluid rounded-4 shadow">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-mlm-content ps-lg-4">
                        <span class="section-subtitle-arrow">{{ __(@$aboutContent->data_values->heading) }}</span>
                        <h2 class="section-main-title mb-3">{{ __(@$aboutContent->data_values->sub_heading) }}</h2>
                        <p class="text-muted mb-4" style="line-height: 1.8;">{{ __(@$aboutContent->data_values->description) }}</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ @$aboutContent->data_values->button_url ?: route('user.register') }}" class="btn-primary-custom">
                                {{ __(@$aboutContent->data_values->button_text ?? 'Join Network') }} <i class="las la-arrow-right"></i>
                            </a>
                            <a href="{{ route('marketplace.home') }}" class="btn-secondary-custom">
                                @lang('Explore Store') <i class="las la-store"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 3. Dedicated Online Store / Marketplace Section -->
    <section class="refer-promo-section py-5">
        <div class="container">
            <div class="row align-items-center justify-content-between gy-4 p-4 p-lg-5 rounded-4" style="background: linear-gradient(135deg, #fff5eb 0%, #ffe8d6 100%); border: 1px solid #ffd8b8;">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark mb-2 px-3 py-2">@lang('Official Online Store')</span>
                    <h2 class="fw-bold mb-2" style="color:#1e293b;">@lang('Shop Pure Products & Earn Business Volume (BV)')</h2>
                    <p class="text-muted mb-0" style="font-size:15px;line-height:1.7;">
                        @lang('We also operate a full-featured online marketplace where you and your customers can browse categories, order fresh organic products, and automatically earn BV towards your binary tree.')
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('marketplace.home') }}" class="btn-primary-custom">
                        @lang('Open Marketplace') <i class="las la-external-link-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Binary MLM Plans (Dynamic from Admin) -->
    @if ($plans->count())
    <section class="binary-mlm-section py-5" id="plans">
        <div class="container">
            <div class="section-title-wrapper">
                <span class="section-subtitle-arrow">{{ __(@$planContent->data_values->heading ?? 'Business Plans') }}</span>
                <h2 class="section-main-title">{{ __(@$planContent->data_values->sub_heading ?? 'Binary Membership Plans') }}</h2>
            </div>

            <div class="row justify-content-center gy-4 mt-2">
                @foreach ($plans as $k => $plan)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="bg-white rounded-4 p-4 border shadow-sm h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">{{ __($plan->name) }}</h4>
                                <span class="badge bg-light text-dark border">#{{ $k + 1 }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="fs-2 fw-bold" style="color:#ff6f3d;">{{ gs('cur_sym') }}{{ showAmount($plan->price, currencyFormat: false) }}</span>
                            </div>
                            <ul class="list-unstyled d-flex flex-column gap-2 mb-4 text-muted">
                                <li><i class="las la-check-circle text-success me-2"></i>@lang('Business Volume'): <strong>{{ $plan->bv }} BV</strong></li>
                                <li><i class="las la-check-circle text-success me-2"></i>@lang('Referral Commission'): <strong>{{ gs('cur_sym') }}{{ getAmount($plan->ref_com) }}</strong></li>
                                <li><i class="las la-check-circle text-success me-2"></i>@lang('Commission To Tree'): <strong>{{ gs('cur_sym') }}{{ getAmount($plan->tree_com) }}</strong></li>
                            </ul>
                            <a href="{{ route('user.plan.index') }}" class="btn-primary-custom justify-content-center mt-auto">
                                @lang('Subscribe Plan') <i class="las la-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 5. How It Works (Dynamic from Admin) -->
    @if ($howElements->count())
    <section class="mlm-process-section py-5" id="how-it-works">
        <div class="container">
            <div class="section-title-wrapper">
                <span class="section-subtitle-arrow">{{ __(@$howContent->data_values->heading ?? 'How It Works') }}</span>
                <h2 class="section-main-title">{{ __(@$howContent->data_values->sub_heading ?? 'Simple 3-Step Binary System') }}</h2>
            </div>

            <div class="row g-4 mt-2">
                @foreach ($howElements as $index => $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="bg-white rounded-4 p-4 border h-100">
                            <div class="fw-bold fs-4 mb-2" style="color:#ff6f3d;">0{{ $index + 1 }}</div>
                            <h5 class="fw-bold mb-2">{{ __(@$item->data_values->title) }}</h5>
                            <p class="text-muted mb-0">{{ __(@$item->data_values->description) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 6. Benefits / Services (Dynamic from Admin) -->
    @if ($services->count())
    <section class="services-mlm-section py-5" id="benefits">
        <div class="container">
            <div class="section-title-wrapper">
                <span class="section-subtitle-arrow">{{ __(@$serviceContent->data_values->heading ?? 'Our Benefits') }}</span>
                <h2 class="section-main-title">{{ __(@$serviceContent->data_values->sub_heading ?? 'Why Join Our Network') }}</h2>
            </div>

            <div class="row g-4 mt-2">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="service-mlm-card h-100">
                            <div class="service-mlm-icon mb-3">
                                @php echo @$service->data_values->icon; @endphp
                            </div>
                            <h5 class="fw-bold mb-2">{{ __(@$service->data_values->title) }}</h5>
                            <p class="text-muted mb-0">{{ __(@$service->data_values->description) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 7. Testimonials (Dynamic from Admin) -->
    @if ($testimonials->count())
    <section class="testimonials-mlm-section py-5" id="testimonials">
        <div class="container">
            <div class="section-title-wrapper">
                <span class="section-subtitle-arrow">{{ __(@$testiContent->data_values->heading ?? 'Testimonials') }}</span>
                <h2 class="section-main-title">{{ __(@$testiContent->data_values->sub_heading ?? 'Member Success Stories') }}</h2>
            </div>

            <div class="row g-4 mt-2">
                @foreach ($testimonials->take(3) as $testimonial)
                    <div class="col-lg-4 col-md-6">
                        <div class="bg-white rounded-4 p-4 border h-100">
                            <p class="text-muted mb-4">"{{ __(@$testimonial->data_values->quote) }}"</p>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ frontendImage('testimonial', @$testimonial->data_values->image, '100x100') }}" alt="{{ __(@$testimonial->data_values->author) }}" class="rounded-circle" style="width:48px;height:48px;object-fit:cover;">
                                <div>
                                    <h6 class="fw-bold mb-0">{{ __(@$testimonial->data_values->author) }}</h6>
                                    <small class="text-muted">{{ __(@$testimonial->data_values->designation) }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 8. Latest Blog Posts (Dynamic from Admin) -->
    @if ($blogs->count())
    <section class="blogs-mlm-section py-5" id="blog">
        <div class="container">
            <div class="section-title-wrapper">
                <span class="section-subtitle-arrow">{{ __(@$blogContent->data_values->heading ?? 'Latest Updates') }}</span>
                <h2 class="section-main-title">{{ __(@$blogContent->data_values->sub_heading ?? 'From Our Blog') }}</h2>
            </div>

            <div class="row g-4 mt-2">
                @foreach ($blogs as $blog)
                    <div class="col-lg-4 col-md-6">
                        <div class="bg-white rounded-4 overflow-hidden border h-100 d-flex flex-column">
                            <a href="{{ route('blog.details', $blog->slug) }}">
                                <img src="{{ frontendImage('blog', @$blog->data_values->image, '400x260') }}" alt="{{ __(@$blog->data_values->title) }}" class="w-100" style="height:210px;object-fit:cover;">
                            </a>
                            <div class="p-4 flex-grow-1 d-flex flex-column">
                                <h5 class="fw-bold mb-2">
                                    <a href="{{ route('blog.details', $blog->slug) }}" class="text-decoration-none text-dark">
                                        {{ __(shortDescription(@$blog->data_values->title, 60)) }}
                                    </a>
                                </h5>
                                <p class="text-muted mb-3">{{ __(shortDescription(strip_tags(@$blog->data_values->description), 100)) }}</p>
                                <a href="{{ route('blog.details', $blog->slug) }}" class="fw-semibold text-decoration-none mt-auto" style="color:#ff6f3d;">
                                    @lang('Read More') <i class="las la-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
@endsection
