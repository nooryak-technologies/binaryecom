<div class="sf-product-card">
    <span class="sf-product-badge">
        @if($product->bv > 0) {{ $product->bv }} BV @else @lang('Sale!') @endif
    </span>

    <!-- Hover / Mobile Action Icons (Wishlist & Quick View) -->
    <div class="sf-card-hover-actions">
        <button type="button" class="sf-hover-action-btn sf-wishlist-btn" data-id="{{ $product->id }}" title="@lang('Add to Wishlist')">
            <i class="lar la-heart"></i>
        </button>
        <button type="button" class="sf-hover-action-btn sf-quickview-btn" data-id="{{ $product->id }}" title="@lang('Quick View')">
            <i class="las la-eye"></i>
        </button>
    </div>

    <a href="{{ route('product.details', ['id' => $product->id, 'slug' => slug($product->name)]) }}" class="sf-product-img-box">
        <img src="{{ getImage(getFilePath('products') . '/' . $product->thumbnail, getFileSize('products')) }}" alt="{{ __($product->name) }}">
    </a>
    <span class="sf-product-cat">{{ __(@$product->category->name) }}</span>
    <a href="{{ route('product.details', ['id' => $product->id, 'slug' => slug($product->name)]) }}" class="sf-product-title">
        {{ __(shortDescription($product->name, 42)) }}
    </a>

    @if($showMeta ?? true)
        <div class="sf-product-rating-row">
            <div class="sf-product-stars mb-0">
                <i class="lar la-star"></i>
                <i class="lar la-star"></i>
                <i class="lar la-star"></i>
                <i class="lar la-star"></i>
                <i class="lar la-star"></i>
                <span>(0)</span>
            </div>
            @if ($product->quantity > 0)
                <span class="sf-instock-pill">@lang('IN STOCK')</span>
            @endif
        </div>
        <div class="sf-product-price-row">
            <span class="sf-price-current">{{ showAmount($product->price) }}</span>
            <span class="sf-price-old">{{ showAmount($product->price * 1.15) }}</span>
        </div>
        <div class="sf-product-actions">
            <div class="sf-qty-stepper">
                <button type="button" class="sf-qty-btn sf-qty-dec">-</button>
                <input type="text" class="sf-qty-input" value="1" readonly>
                <button type="button" class="sf-qty-btn sf-qty-inc">+</button>
            </div>
            <a href="{{ route('product.details', ['id' => $product->id, 'slug' => slug($product->name)]) }}" class="sf-buy-btn">
                <i class="las la-shopping-cart me-1"></i> @lang('Buy Now')
            </a>
        </div>
    @endif
</div>
