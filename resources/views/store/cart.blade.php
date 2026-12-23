@extends('layouts.store')
@section('title', 'Shopping Cart | ' . aa_setting('store_name'))
@include('partials.breadcrumb')

@section('content')
<div class="container py-4">
    <h1 class="section-title mb-4">Shopping Cart <span class="small text-muted-aa">({{ $summary['count'] }} items)</span></h1>
    @if($summary['items']->isEmpty())
        <div class="text-center py-5 border border-line bg-ivory">
            <i class="bi bi-bag fs-1 text-muted-aa"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <p class="text-muted-aa small">Explore our collections and find your next favorite piece.</p>
            <a href="{{ route('products') }}" class="btn btn-aa mt-2">Continue Shopping</a>
        </div>
    @else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($summary['items'] as $item)
            <div class="admin-card mb-3">
                <div class="row align-items-center g-3">
                    <div class="col-3 col-md-2">
                        <a href="{{ route('product.show', $item->product->slug) }}">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-100" style="aspect-ratio:3/4;object-fit:cover;">
                        </a>
                    </div>
                    <div class="col-9 col-md-5">
                        <a href="{{ route('product.show', $item->product->slug) }}" class="fw-semibold text-dark">{{ $item->product->name }}</a>
                        <div class="small text-muted-aa mt-1">
                            Size: <strong>{{ $item->variant->sizeValue?->display_label ?? 'One Size' }}</strong> ·
                            Color: <strong>{{ $item->variant->colorValue?->display_label ?? 'Standard' }}</strong>
                            @if($item->variant->colorValue?->hex_code) <span class="color-dot d-inline-block ms-1 align-middle" style="background:{{ $item->variant->colorValue->hex_code }}"></span>@endif
                        </div>
                        <div class="small text-muted-aa">SKU: {{ $item->variant->sku }}</div>
                        <div class="small mt-1">{{ aa_currency($item->unit_price) }} each</div>
                    </div>
                    <div class="col-5 col-md-2">
                        <div class="qty-control" data-qty-control>
                            <button type="button" data-qty-step="-1">−</button>
                            <input type="number" min="1" max="{{ $item->variant->stock_quantity }}" value="{{ $item->quantity }}" data-cart-item="{{ $item->id }}">
                            <button type="button" data-qty-step="1">+</button>
                        </div>
                        <div class="small text-muted-aa mt-1">Max {{ $item->variant->stock_quantity }}</div>
                    </div>
                    <div class="col-4 col-md-2 text-md-end">
                        <div class="fw-semibold">{{ aa_currency($item->line_total) }}</div>
                        <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-link btn-sm p-0 text-danger small">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
            <a href="{{ route('products') }}" class="small text-accent"><i class="bi bi-arrow-left me-1"></i> Continue Shopping</a>
        </div>

        <div class="col-lg-4">
            <div class="summary-box sticky-top" style="top:100px;">
                <h5 class="font-display mb-3" style="font-size:24px;">Order Summary</h5>
                <div class="d-flex justify-content-between small mb-2"><span>Subtotal</span><span>{{ aa_currency($summary['subtotal']) }}</span></div>
                @if($summary['discount'] > 0)
                    <div class="d-flex justify-content-between small mb-2 text-success"><span>Discount ({{ $summary['coupon_code'] }})</span><span>-{{ aa_currency($summary['discount']) }}</span></div>
                @endif
                <div class="d-flex justify-content-between small mb-2"><span>Estimated Shipping</span><span>{{ $summary['shipping_charge'] > 0 ? aa_currency($summary['shipping_charge']) : 'FREE' }}</span></div>
                @if($summary['tax'] > 0)<div class="d-flex justify-content-between small mb-2"><span>Tax</span><span>{{ aa_currency($summary['tax']) }}</span></div>@endif
                <div class="d-flex justify-content-between fw-semibold border-top border-line pt-3 mt-3"><span>Total</span><span>{{ aa_currency($summary['total']) }}</span></div>
                <div class="small text-muted-aa mt-2">{{ $summary['shipping']['estimated_days'] }} estimated delivery</div>

                <div class="mt-4 pt-3 border-top border-line">
                    <label class="form-label">Coupon Code</label>
                    @if($summary['coupon_valid'])
                        <div class="d-flex justify-content-between align-items-center border border-success-subtle bg-success-subtle p-2 small">
                            <span><i class="bi bi-tag me-1"></i>{{ $summary['coupon_code'] }} applied</span>
                            <form method="POST" action="{{ route('cart.coupon.remove') }}">@csrf @method('DELETE')<button class="btn btn-link btn-sm p-0 text-danger">Remove</button></form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.coupon.apply') }}" class="d-flex gap-2">
                            @csrf
                            <input type="text" name="code" class="form-control form-control-sm" placeholder="e.g. WELCOME10" value="{{ old('code', $summary['coupon_code']) }}">
                            <button class="btn btn-aa btn-sm-aa">Apply</button>
                        </form>
                        @if($summary['coupon_code'] && !$summary['coupon_valid'])<div class="small text-danger mt-1">{{ $summary['coupon_message'] }}</div>@endif
                    @endif
                </div>

                <a href="{{ route('checkout') }}" class="btn btn-aa w-100 mt-4">Proceed to Checkout <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-cart-item]').forEach(input => {
    input.addEventListener('change', () => {
        fetch('{{ route('cart.update', '__ID__') }}'.replace('__ID__', input.dataset.cartItem), {
            method: 'PATCH',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ quantity: input.value })
        }).then(r => r.json()).then(res => {
            if (!res.ok) aaToast(res.message, 'error'); else location.reload();
        });
    });
});
</script>
@endpush
