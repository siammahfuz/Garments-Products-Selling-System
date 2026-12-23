@php
    $wished = auth()->check() && auth()->user()->wishlist?->products->contains($product->id);
@endphp
<div class="product-card">
    <div class="product-image-wrap">
        <a href="{{ route('product.show', $product->slug) }}">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        @if($product->has_discount)<span class="product-badge sale">-{{ $product->discount_percent }}%</span>
        @elseif($product->is_new_arrival)<span class="product-badge">New</span>
        @elseif($product->is_best_seller)<span class="product-badge">Bestseller</span>@endif
        <div class="product-actions">
            <button type="button" class="product-action-btn wishlist-btn {{ $wished ? 'active text-danger' : '' }}" data-product-id="{{ $product->id }}" title="Wishlist">
                <i class="bi {{ $wished ? 'bi-heart-fill' : 'bi-heart' }}"></i>
            </button>
            <a href="{{ route('product.show', $product->slug) }}" class="product-action-btn" title="Quick view"><i class="bi bi-eye"></i></a>
        </div>
        <a href="{{ route('product.show', $product->slug) }}" class="quick-add">Select Size & Color</a>
    </div>
    <div class="pt-3">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
                <div class="text-muted-aa" style="font-size:10px;letter-spacing:.1em;text-transform:uppercase;">{{ $product->category?->name }}</div>
                <a href="{{ route('product.show', $product->slug) }}" class="product-name d-block text-dark">{{ $product->name }}</a>
            </div>
        </div>
        <div class="product-price">
            {{ aa_currency($product->effective_price) }}
            @if($product->has_discount)<span class="product-price-old">{{ aa_currency($product->regular_price) }}</span>@endif
        </div>
        @php $colors = $product->availableColors(); @endphp
        @if(count($colors))
            <div class="color-dots" title="Available colors">
                @foreach(array_slice($colors, 0, 6) as $c)
                    <span class="color-dot" style="background:{{ $c->hex_code ?: '#ccc' }}" title="{{ $c->display_label }}"></span>
                @endforeach
                @if(count($colors) > 6)<span class="small text-muted-aa">+{{ count($colors) - 6 }}</span>@endif
            </div>
        @endif
        @if(!$product->is_in_stock)<div class="small text-danger mt-1">Out of stock</div>@endif
    </div>
</div>
