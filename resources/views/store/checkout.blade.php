@extends('layouts.store')
@section('title', 'Checkout | ' . aa_setting('store_name'))
@include('partials.breadcrumb')

@section('content')
<div class="container py-4">
    <h1 class="section-title mb-4">Checkout</h1>
    <form method="POST" action="{{ route('checkout.place') }}" id="checkoutForm">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                @if($addresses->count())
                <div class="admin-card mb-3">
                    <label class="form-label">Use Saved Address</label>
                    <select id="savedAddress" class="form-select form-select-sm">
                        <option value="">— Enter a new address —</option>
                        @foreach($addresses as $addr)
                            <option value="{{ $addr->id }}">{{ $addr->label }} — {{ $addr->full_name }}, {{ $addr->address_line_1 }}, {{ $addr->district }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="admin-card mb-3">
                    <h5 class="font-display mb-3" style="font-size:22px;">1. Shipping Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Full Name *</label><input name="shipping_name" required value="{{ old('shipping_name', $user?->name) }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="shipping_email" required value="{{ old('shipping_email', $user?->email) }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Phone Number *</label><input name="shipping_phone" required value="{{ old('shipping_phone', $user?->phone) }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">District *</label>
                            <select name="shipping_district" id="shippingDistrict" required class="form-select">
                                <option value="">Select district</option>
                                @foreach(aa_districts() as $d)
                                    <option value="{{ $d }}" {{ old('shipping_district', 'Dhaka') === $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">City / Area *</label><input name="shipping_city" required value="{{ old('shipping_city', 'Dhaka') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Postal Code</label><input name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Full Address *</label><textarea name="shipping_address" required rows="2" class="form-control">{{ old('shipping_address') }}</textarea></div>
                        <div class="col-12"><label class="form-label">Delivery Instructions</label><textarea name="shipping_instructions" rows="2" class="form-control">{{ old('shipping_instructions') }}</textarea></div>
                    </div>
                </div>

                <div class="admin-card mb-3">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="billing_same_as_shipping" id="billingSame" value="1" checked>
                        <label class="form-check-label small" for="billingSame">Billing address same as shipping address</label>
                    </div>
                    <div id="billingFields" class="d-none row g-3">
                        <div class="col-md-6"><label class="form-label">Billing Name *</label><input name="billing_name" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Billing Email *</label><input type="email" name="billing_email" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Billing Phone *</label><input name="billing_phone" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Billing District *</label><input name="billing_district" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Billing City *</label><input name="billing_city" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Billing Address *</label><textarea name="billing_address" rows="2" class="form-control"></textarea></div>
                    </div>
                </div>

                <div class="admin-card">
                    <h5 class="font-display mb-3" style="font-size:22px;">2. Payment Method</h5>
                    @foreach(aa_payment_methods() as $key => $pm)
                        @php $disabled = $key === 'gateway' && !aa_setting('gateway_enabled', false); @endphp
                        <div class="border border-line p-3 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_{{ $key }}" value="{{ $key }}" {{ $key === 'cod' ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                                <label class="form-check-label fw-semibold small" for="pay_{{ $key }}">
                                    <i class="bi {{ $pm['icon'] }} me-2 text-accent"></i>{{ $pm['label'] }}
                                    @if($disabled)<span class="badge bg-secondary-subtle text-secondary ms-2">Not Active</span>@endif
                                </label>
                            </div>
                            @if($instr = aa_setting('payment_instructions_' . $key))
                                <div class="small text-muted-aa mt-2 ps-4 payment-instructions d-none" data-for="{{ $key }}" style="white-space:pre-line;">{{ $instr }}</div>
                            @endif
                            @if($pm['manual'])
                            <div class="mt-2 ps-4 manual-fields d-none" data-for="{{ $key }}">
                                <div class="row g-2">
                                    <div class="col-md-6"><label class="form-label">Transaction Reference @if(in_array($key, ['bkash','nagad','bank_transfer']))*@endif</label><input name="transaction_reference" class="form-control form-control-sm" placeholder="Transaction / Reference ID"></div>
                                    <div class="col-md-6"><label class="form-label">Sender Number (optional)</label><input name="sender_number" class="form-control form-control-sm" placeholder="01XXXXXXXXX"></div>
                                </div>
                            </div>
                            @endif
                        </div>
                    @endforeach
                    <div class="small text-muted-aa mt-2"><i class="bi bi-info-circle me-1"></i> Manual payments are verified by an administrator. No payment is marked paid automatically.</div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-box sticky-top" style="top:100px;">
                    <h5 class="font-display mb-3" style="font-size:24px;">Order Summary</h5>
                    @foreach($summary['items'] as $item)
                        <div class="d-flex gap-2 mb-3 pb-2 border-bottom border-line">
                            <img src="{{ $item->product->image_url }}" alt="" style="width:48px;height:60px;object-fit:cover;flex-shrink:0;">
                            <div class="flex-grow-1 small">
                                <div class="fw-semibold">{{ $item->product->name }}</div>
                                <div class="text-muted-aa">{{ $item->variant->display_name }} × {{ $item->quantity }}</div>
                            </div>
                            <div class="small fw-semibold">{{ aa_currency($item->line_total) }}</div>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between small mb-2"><span>Subtotal</span><span>{{ aa_currency($summary['subtotal']) }}</span></div>
                    @if($summary['discount'] > 0)<div class="d-flex justify-content-between small mb-2 text-success"><span>Discount ({{ $summary['coupon_code'] }})</span><span>-{{ aa_currency($summary['discount']) }}</span></div>@endif
                    <div class="d-flex justify-content-between small mb-2"><span>Shipping ({{ $summary['shipping']['zone']?->name ?? 'Standard' }})</span><span id="shippingChargeDisplay">{{ $summary['shipping_charge'] > 0 ? aa_currency($summary['shipping_charge']) : 'FREE' }}</span></div>
                    @if($summary['tax'] > 0)<div class="d-flex justify-content-between small mb-2"><span>Tax</span><span>{{ aa_currency($summary['tax']) }}</span></div>@endif
                    <div class="d-flex justify-content-between fw-semibold border-top border-line pt-3 mt-3 fs-5"><span>Total</span><span>{{ aa_currency($summary['total']) }}</span></div>
                    <div class="small text-muted-aa mt-2">{{ $summary['shipping']['estimated_days'] }} estimated delivery</div>
                    <button type="submit" class="btn btn-aa w-100 mt-4">Place Order <i class="bi bi-arrow-right ms-1"></i></button>
                    <div class="small text-muted-aa mt-2 text-center">By placing your order you agree to our <a href="{{ route('terms') }}" class="text-accent">Terms</a> and <a href="{{ route('return.policy') }}" class="text-accent">Return Policy</a>.</div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const addresses = @json($addresses->keyBy('id'));
document.getElementById('savedAddress')?.addEventListener('change', function() {
    const a = addresses[this.value]; if (!a) return;
    const set = (n, v) => { const el = document.querySelector('[name="'+n+'"]'); if (el) el.value = v || ''; };
    set('shipping_name', a.full_name); set('shipping_phone', a.phone);
    set('shipping_address', (a.address_line_1 + (a.address_line_2 ? ', ' + a.address_line_2 : '')));
    set('shipping_city', a.city); set('shipping_district', a.district); set('shipping_postal_code', a.postal_code);
});
document.getElementById('billingSame').addEventListener('change', function() {
    document.getElementById('billingFields').classList.toggle('d-none', this.checked);
});
function syncPayment() {
    const selected = document.querySelector('input[name="payment_method"]:checked')?.value;
    document.querySelectorAll('.payment-instructions').forEach(el => el.classList.toggle('d-none', el.dataset.for !== selected));
    document.querySelectorAll('.manual-fields').forEach(el => el.classList.toggle('d-none', el.dataset.for !== selected));
}
document.querySelectorAll('input[name="payment_method"]').forEach(el => el.addEventListener('change', syncPayment));
syncPayment();
</script>
@endpush
