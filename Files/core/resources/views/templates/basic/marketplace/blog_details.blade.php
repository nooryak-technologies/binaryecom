@extends($activeTemplate . 'layouts.marketplace')

@section('content')
<section class="pb-5">
    <div class="container">
        <div class="sf-shop-banner">
            <div>
                <h1>{{ __(@$blog->data_values->title) }}</h1>
                <div class="sf-breadcrumb">
                    <a href="{{ route('marketplace.home') }}">@lang('Home')</a> / <a href="{{ route('marketplace.blog') }}">@lang('Blog')</a> / <span class="current">@lang('Details')</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white rounded-3 border p-4">
                    <img src="{{ frontendImage('blog', @$blog->data_values->image, '800x500') }}" alt="{{ __(@$blog->data_values->title) }}" class="w-100 rounded-3 mb-4" style="max-height:420px;object-fit:cover;">
                    <h2 class="fw-bold mb-3" style="color:#16324f;">{{ __(@$blog->data_values->title) }}</h2>
                    <div class="text-muted" style="line-height:1.8;">
                        @php echo @$blog->data_values->description; @endphp
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded-3 border p-4">
                    <h5 class="sf-footer-title mb-3">@lang('Latest Articles')</h5>
                    <div class="d-flex flex-column gap-3">
                        @foreach ($latestBlogs as $item)
                            <a href="{{ route('marketplace.blog.details', $item->slug) }}" class="d-flex gap-3 text-decoration-none align-items-center">
                                <img src="{{ frontendImage('blog', @$item->data_values->image, '120x90') }}" alt="" class="rounded" style="width:70px;height:55px;object-fit:cover;">
                                <span class="fw-semibold text-dark" style="font-size:13.5px;">{{ __(shortDescription(@$item->data_values->title, 50)) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
