@extends($activeTemplate . 'layouts.marketplace')

@section('content')
<section class="pb-5">
    <div class="container">
        <div class="sf-shop-banner">
            <div>
                <h1>@lang('Blog')</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <span class="current">@lang('Blog')</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse ($blogs as $blog)
                <div class="col-lg-4 col-md-6">
                    <div class="bg-white rounded-3 overflow-hidden border h-100 d-flex flex-column">
                        <a href="{{ route('marketplace.blog.details', $blog->slug) }}">
                            <img src="{{ frontendImage('blog', @$blog->data_values->image, '400x260') }}" alt="{{ __(@$blog->data_values->title) }}" class="w-100" style="height:210px;object-fit:cover;">
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h5 class="fw-bold mb-2">
                                <a href="{{ route('marketplace.blog.details', $blog->slug) }}" class="text-decoration-none" style="color:#16324f;">
                                    {{ __(shortDescription(@$blog->data_values->title, 65)) }}
                                </a>
                            </h5>
                            <p class="text-muted mb-3" style="font-size:13.5px;">{{ __(shortDescription(strip_tags(@$blog->data_values->description), 110)) }}</p>
                            <a href="{{ route('marketplace.blog.details', $blog->slug) }}" class="text-success fw-semibold text-decoration-none mt-auto" style="font-size:13.5px;">
                                @lang('Read More') <i class="las la-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">@lang('No blog posts found.')</div>
            @endforelse
        </div>

        @if ($blogs->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ paginateLinks($blogs) }}
            </div>
        @endif
    </div>
</section>
@endsection
