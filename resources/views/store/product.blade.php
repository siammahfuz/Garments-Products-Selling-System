@extends('layouts.store')
@section('title', $product->meta_title ?: $product->name . ' | ' . aa_setting('store_name'))
@section('meta_description', $product->meta_description ?: $product->short_description)
@include('partials.breadcrumb')

@section('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name,
    'sku' => $product->sku, 'description' => strip_tags($product->short_description ?? ''),
    'image' => $product->images->map(fn($i) => asset($i->image_path))->all(),
    'brand' => ['@type' => 'Brand', 'name' => $product->brand?->name ?? aa_setting('store_name')],
    'offers' => ['@type' => 'Offer', 'priceCurrency' => aa_setting('currency_code', 'BDT'),
        'price' => $product->effective_price, 'availability' => $product->is_in_stock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'url' => route('product.show', $product->slug)],
], JSON_UNESCAPED_SLASHES) !!}
</script>
@endsection

@section('content')
<div class="container py-4">
    <div class="row g-5">
        <div class="col-lg-6">
            <div class="position-relative bg-ivory mb-3" style="aspect-ratio:3/4;overflow:hidden;">
                <img id="mainProductImage" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit:cover;">
                @if($product->has_discount)<span class="product-badge sale">-{{ $product->discount_percent }}%</span>@endif
            </div>
            @if($product->images->count() > 1)
            <div class="d-flex gap-2 overflow-auto">
                @foreach($product->images as $img)
                    <button type="button" class="p-0 border bg-ivory thumb-btn {{ $loop->first ? 'border-dark' : 'border-line' }}" data-src="{{ asset($img->image_path) }}" style="width:78px;height:100px;flex-shrink:0;">
                        <img src="{{ asset($img->image_path) }}" alt="{{ $img->alt_text }}" class="w-100 h-100" style="object-fit:cover;">
                    </button>
                @endforeach
            </div>
            @endif
        </div>

        <div class="col-lg-6">
            <div class="eyebrow mb-2">{{ $product->brand?->name ?? aa_setting('store_name') }} · {{ $product->category?->name }}</div>
            <h1 class="mb-2" style="font-size:clamp(28px,3vw,40px);">{{ $product->name }}</h1>
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="star-rating">
                    @for($i=1;$i<=5;$i++)<i class="bi bi-star{{ $i <= round($product->rating_avg) ? '-fill' : '' }}"></i>@endfor
                    <span class="text-muted-aa ms-1">{{ number_format($product->rating_avg,1) }} ({{ $product->rating_count }} reviews)</span>
                </span>
                <span class="small text-muted-aa">SKU: {{ $product->sku }}</span>
            </div>
            <div class="mb-3">
                <span class="fs-4 fw-semibold" id="displayPrice">{{ aa_currency($product->effective_price) }}</span>
                @if($product->has_discount)<span class="product-price-old fs-6">{{ aa_currency($product->regular_price) }}</span>@endif
            </div>
            <p class="text-muted-aa small mb-4">{{ $product->short_description }}</p>

            <!-- Color selection -->
            @if(count($colors))
            <div class="mb-4">
                <div class="d-flex justify-content-between small mb-2">
                    <span class="fw-semibold text-uppercase" style="letter-spacing:.1em;">Color</span>
                    <span id="selectedColorLabel" class="text-muted-aa">{{ $colors[0]->display_label }}</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($colors as $i => $c)
                        <button type="button" class="color-choice color-select {{ $i === 0 ? 'selected' : '' }}" data-color-id="{{ $c->id }}" data-label="{{ $c->display_label }}" title="{{ $c->display_label }}">
                            <span style="background:{{ $c->hex_code ?: '#ccc' }}"></span>
                        </button>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Size selection -->
            @if(count($sizes))
            <div class="mb-3">
                <div class="d-flex justify-content-between small mb-2">
                    <span class="fw-semibold text-uppercase" style="letter-spacing:.1em;">Select Size</span>
                    <a href="{{ route('faq') }}" class="text-muted-aa">Size guide</a>
                </div>
                <div class="size-chips" id="sizeChips">
                    @foreach($sizes as $s)
                        <button type="button" class="size-chip size-select" data-size-id="{{ $s->id }}" data-label="{{ $s->display_label }}">{{ $s->display_label }}</button>
                    @endforeach
                </div>
                <div id="stockMessage" class="small mt-2 text-muted-aa">Select a size to check availability.</div>
            </div>
            @endif

            <div class="d-flex flex-wrap gap-2 my-4">
                <button type="button" id="addToCartBtn" class="btn btn-aa flex-grow-1" data-product-id="{{ $product->id }}">
                    <i class="bi bi-bag me-2"></i>Add to Cart
                </button>
                <button type="button" class="btn btn-aa-outline wishlist-btn {{ auth()->check() && auth()->user()->wishlist?->products->contains($product->id) ? 'active text-danger' : '' }}" data-product-id="{{ $product->id }}" title="Add to Wishlist">
                    <i class="bi {{ auth()->check() && auth()->user()->wishlist?->products->contains($product->id) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>
            </div>

            <div class="border-top border-bottom border-line py-3 mb-4 small text-muted-aa">
                <div class="mb-1"><i class="bi bi-truck text-accent me-2"></i>{{ aa_setting('estimated_delivery') }}</div>
                <div class="mb-1"><i class="bi bi-arrow-repeat text-accent me-2"></i>7-day return policy · <a href="{{ route('return.policy') }}">Details</a></div>
                <div><i class="bi bi-shield-check text-accent me-2"></i>Stock verified per size & color variation</div>
            </div>

            <div class="row g-2 small mb-4">
                @foreach(['Material' => $product->material, 'Fabric' => $product->fabric_type, 'Pattern' => $product->pattern, 'Fit' => $product->fit_type, 'Gender' => $product->gender] as $k => $v)
                    @if($v)<div class="col-6"><strong>{{ $k }}:</strong> <span class="text-muted-aa">{{ $v }}</span></div>@endif
                @endforeach
            </div>

            <div>
                <h6 class="text-uppercase small fw-bold mb-2" style="letter-spacing:.12em;">Description</h6>
                <div class="small text-muted-aa" style="line-height:1.8;">{!! $product->description !!}</div>
            </div>
        </div>
    </div>

    <!-- Reviews -->
    <section class="mt-5 pt-5 border-top border-line">
        <div class="row g-4">
            <div class="col-lg-5">
                <h3 class="section-title mb-3">Customer Reviews</h3>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="display-5 fw-semibold">{{ number_format($product->rating_avg,1) }}</span>
                    <div>
                        <div class="star-rating">@for($i=1;$i<=5;$i++)<i class="bi bi-star{{ $i <= round($product->rating_avg) ? '-fill' : '' }}"></i>@endfor</div>
                        <div class="small text-muted-aa">Based on {{ $product->rating_count }} reviews</div>
                    </div>
                </div>
                @auth
                    @if($canReview)
                        <div class="admin-card p-3 mt-3">
                            <h6 class="mb-3">Write a Review</h6>
                            <form action="{{ route('account.reviews.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="mb-2"><label class="form-label">Rating</label>
                                    <select name="rating" class="form-select form-select-sm"><option value="5">5 ★ Excellent</option><option value="4">4 ★ Good</option><option value="3">3 ★ Average</option><option value="2">2 ★ Poor</option><option value="1">1 ★ Bad</option></select>
                                </div>
                                <div class="mb-2"><label class="form-label">Title</label><input name="title" class="form-control form-control-sm"></div>
                                <div class="mb-2"><label class="form-label">Your Review</label><textarea name="comment" required minlength="10" rows="3" class="form-control form-control-sm"></textarea></div>
                                <button class="btn btn-aa btn-sm-aa">Submit Review</button>
                            </form>
                        </div>
                    @elseif(!$hasPurchased)
                        <p class="small text-muted-aa">Only verified purchasers can submit a review for this product.</p>
                    @endif
                @else
                    <p class="small text-muted-aa"><a href="{{ route('login') }}" class="text-accent">Sign in</a> to write a review.</p>
                @endauth
            </div>
            <div class="col-lg-7">
                @forelse($reviews as $review)
                    <div class="border-bottom border-line py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="fw-semibold small">{{ $review->user->name }}
                                @if($review->is_verified_purchase)<span class="badge bg-success-subtle text-success border border-success-subtle ms-1">Verified Purchase</span>@endif
                            </div>
                            <span class="small text-muted-aa">{{ $review->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="star-rating my-1">@for($i=0;$i<$review->rating;$i++)<i class="bi bi-star-fill"></i>@endfor</div>
                        @if($review->title)<div class="fw-semibold small">{{ $review->title }}</div>@endif
                        <p class="small text-muted-aa mb-0">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted-aa">No reviews yet for this product.</p>
                @endforelse
                {{ $reviews->links() }}
            </div>
        </div>
    </section>

    @if($related->count())
    <section class="mt-5 pt-5 border-top border-line">
        <h3 class="section-title mb-4">You May Also Like</h3>
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-4">
            @foreach($related as $p)<div class="col"><x-product-card :product="$p" /></div>@endforeach
        </div>
    </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
const variantMap = @json($variantMap);
let selectedColorId = document.querySelector('.color-select')?.dataset.colorId || null;
let selectedSizeId = null;

document.querySelectorAll('.thumb-btn').forEach(btn => btn.addEventListener('click', () => {
    document.getElementById('mainProductImage').src = btn.dataset.src;
    document.querySelectorAll('.thumb-btn').forEach(b => b.classList.replace('border-dark','border-line'));
    btn.classList.replace('border-line','border-dark');
}));
document.querySelectorAll('.color-select').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('.color-select').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedColorId = btn.dataset.colorId;
    document.getElementById('selectedColorLabel').textContent = btn.dataset.label;
    refreshSizes();
}));
function refreshSizes() {
    document.querySelectorAll('.size-select').forEach(btn => {
        const key = btn.dataset.sizeId + '_' + selectedColorId;
        const v = variantMap[key];
        const available = v && v.stock > 0;
        btn.classList.toggle('unavailable', !available);
        btn.classList.remove('selected');
        btn.disabled = !available;
    });
    selectedSizeId = null;
    document.getElementById('stockMessage').textContent = 'Select an available size.';
}
function chooseFirstAvailable() {
    const btn = [...document.querySelectorAll('.size-select')].find(b => !b.disabled);
    if (btn) { btn.click(); return true; }
    return false;
}
document.querySelectorAll('.size-select').forEach(btn => btn.addEventListener('click', () => {
    if (btn.disabled) return;
    document.querySelectorAll('.size-select').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedSizeId = btn.dataset.sizeId;
    const v = variantMap[selectedSizeId + '_' + selectedColorId];
    document.getElementById('stockMessage').innerHTML = v
        ? '<i class="bi bi-check-circle text-success me-1"></i>' + (v.stock <= 5 ? 'Only ' + v.stock + ' left in stock!' : 'In stock (' + v.stock + ' available)')
        : 'This variation is unavailable.';
    document.getElementById('displayPrice').textContent = '{{ aa_setting('currency_symbol', '৳') }}' + (v ? v.price : '{{ $product->effective_price }}');
}));
refreshSizes();
chooseFirstAvailable();

document.getElementById('addToCartBtn').addEventListener('click', async () => {
    if (!selectedSizeId) {
        if (!chooseFirstAvailable()) { aaToast('No available variation in stock for this selection.', 'error'); return; }
    }
    const key = selectedSizeId + '_' + selectedColorId;
    const v = variantMap[key];
    if (!v || v.stock < 1) { aaToast('Selected variation is out of stock.', 'error'); return; }
    const btn = document.getElementById('addToCartBtn');
    btn.disabled = true;
    try {
        const res = await aaRequest('{{ route('cart.add') }}', {
            method: 'POST',
            body: JSON.stringify({ product_id: btn.dataset.productId, variant_id: v.id, quantity: 1 })
        });
        aaToast(res.message, res.ok ? 'success' : 'error');
    } catch (err) { aaToast(err.message || 'Could not add to cart.', 'error'); }
    finally { btn.disabled = false; }
});
</script>
@endpush
