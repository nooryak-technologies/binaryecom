@php
    $footer           = getContent('footer_section.content', true);
    $policyPages      = getContent('policy_pages.element', false, orderById: true);
    $footerCategories = \App\Models\Category::active()->take(5)->get();
@endphp

<!-- Clean White Marketplace Footer (Matches Reference Image 5) -->
<footer class="sf-footer">
    <div class="container">
        <div class="row gy-4">
            <!-- Brand & Contact Column -->
            <div class="col-lg-4 col-md-6">
                <div class="mb-3">
                    <a href="{{ route('marketplace.home') }}">
                        <img src="{{ siteLogo() }}" alt="{{ __(gs('site_name')) }}" style="max-height:42px;">
                    </a>
                </div>
                <div class="sf-footer-contact-item">
                    <i class="las la-map-marker"></i>
                    <span>{{ @$footer->data_values->website_footer_address }}</span>
                </div>
                <div class="sf-footer-contact-item">
                    <i class="las la-phone-volume"></i>
                    <span>@lang('Need help? Call Us'): <a href="tel:{{ @$footer->data_values->website_footer_phone_number }}" class="text-decoration-none text-dark fw-semibold">{{ @$footer->data_values->website_footer_phone_number }}</a></span>
                </div>
                <div class="sf-footer-contact-item">
                    <i class="las la-envelope"></i>
                    <span>@lang('Just Mail Us'): <a href="mailto:{{ @$footer->data_values->website_footer_email }}" class="text-decoration-none text-dark">{{ @$footer->data_values->website_footer_email }}</a></span>
                </div>
                <div class="sf-footer-contact-item">
                    <i class="las la-clock"></i>
                    <span>@lang('Hours'): 10:00 - 18:00, Mon - Sat</span>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="sf-footer-title">@lang('Quick Links')</h5>
                <ul class="sf-footer-links">
                    <li><a href="{{ route('marketplace.about') }}">@lang('About Us')</a></li>
                    <li><a href="{{ route('marketplace.contact') }}">@lang('Contact Us')</a></li>
                    <li><a href="{{ route('marketplace.faq') }}">@lang('FAQs')</a></li>
                    <li><a href="{{ route('home') }}">@lang('Binary MLM')</a></li>
                </ul>
            </div>

            <!-- Pages -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="sf-footer-title">@lang('Pages')</h5>
                <ul class="sf-footer-links">
                    @foreach ($policyPages as $policy)
                        <li><a href="{{ route('policy.pages', $policy->slug) }}">{{ __($policy->data_values->title) }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Categories (Dynamic) -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="sf-footer-title">@lang('Categories')</h5>
                <ul class="sf-footer-links">
                    @foreach ($footerCategories as $cat)
                        <li><a href="{{ route('marketplace.shop', $cat->id) }}">{{ __($cat->name) }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Subscribe Us / App -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="sf-footer-title">@lang('Subscribe Us')</h5>
                <p class="text-muted mb-2" style="font-size:11.5px;letter-spacing:0.5px;">@lang('GET OUR APP')</p>
                <a href="{{ route('marketplace.shop') }}" class="sf-app-badge">
                    <i class="lab la-google-play" style="font-size:22px;color:#38bdf8;"></i>
                    <div style="line-height:1.15;">
                        <span style="display:block;font-size:9px;color:#cbd5e1;">DOWNLOAD & INSTALL</span>
                        <span style="display:block;font-size:12.5px;font-weight:700;">Our Mobile App</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</footer>
