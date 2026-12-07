@extends($activeTemplate . 'layouts.marketplace')

@section('content')
@php
    $faqContent = getContent('faq.content', true);
    $faqs       = getContent('faq.element', false, orderById: true);
@endphp

<section class="pb-5">
    <div class="container">
        <div class="sf-shop-banner">
            <div>
                <h1>{{ __(@$faqContent->data_values->heading ?? 'Frequently Asked Questions') }}</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <span class="current">@lang('FAQ')</span>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion" id="marketplaceFaq">
                    @forelse ($faqs as $index => $faq)
                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $index }}">
                                    {{ __(@$faq->data_values->question) }}
                                </button>
                            </h2>
                            <div id="faqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" data-bs-parent="#marketplaceFaq">
                                <div class="accordion-body text-muted" style="line-height:1.7;">
                                    {{ __(@$faq->data_values->answer) }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">@lang('No FAQs available yet.')</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
