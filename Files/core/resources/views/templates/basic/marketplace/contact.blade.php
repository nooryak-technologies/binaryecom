@extends($activeTemplate . 'layouts.marketplace')

@section('content')
@php
    $contactContent  = getContent('contact_us.content', true);
    $contactElements = getContent('contact_us.element', false, orderById: true);
@endphp

<section class="pb-5">
    <div class="container">
        <div class="sf-shop-banner">
            <div>
                <h1>@lang('Contact Us')</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <span class="current">@lang('Contact')</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="bg-white rounded-3 border p-4 h-100">
                    <h4 class="fw-bold mb-2" style="color:#16324f;">{{ __(@$contactContent->data_values->heading ?? 'Get In Touch') }}</h4>
                    <p class="text-muted mb-4" style="font-size:14px;">{{ __(@$contactContent->data_values->sub_heading ?? 'Have questions about your order or products? Reach out to our support team.') }}</p>

                    <div class="d-flex flex-column gap-3">
                        @foreach ($contactElements as $el)
                            <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light">
                                <div class="text-success fs-4">@php echo @$el->data_values->icon; @endphp</div>
                                <div>
                                    <h6 class="fw-bold mb-1" style="color:#16324f;">{{ __(@$el->data_values->title) }}</h6>
                                    <p class="text-muted mb-0" style="font-size:13.5px;">{{ __(@$el->data_values->content) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="bg-white rounded-3 border p-4">
                    <h4 class="fw-bold mb-3" style="color:#16324f;">@lang('Send Us a Message')</h4>
                    <form method="POST" action="{{ route('contact') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">@lang('Name')</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', @$user->fullname) }}" @readonly(@$user) required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">@lang('Email')</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', @$user->email) }}" @readonly(@$user) required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">@lang('Subject')</label>
                                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">@lang('Message')</label>
                                <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <x-captcha />
                            </div>
                            <div class="col-12">
                                <button type="submit" class="sf-btn-green">@lang('Send Message')</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
