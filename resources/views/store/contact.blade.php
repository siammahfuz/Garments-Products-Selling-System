@extends('layouts.store')
@section('title', 'Contact Us | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5">
    @include('partials.breadcrumb', ['items' => [['label' => 'Contact Us']]])
    <div class="eyebrow mb-2">Get in Touch</div>
    <h1 class="section-title mb-4">Contact Us</h1>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="admin-card p-4 mb-3">
                <h5 class="font-display mb-3" style="font-size:22px;">Visit or Write to Us</h5>
                <div class="small text-muted-aa d-grid gap-3">
                    <div><i class="bi bi-geo-alt text-accent me-2"></i>{{ aa_setting('store_address') }}</div>
                    <div><i class="bi bi-telephone text-accent me-2"></i><a href="tel:{{ aa_setting('store_phone') }}" class="text-dark">{{ aa_setting('store_phone') }}</a></div>
                    <div><i class="bi bi-envelope text-accent me-2"></i><a href="mailto:{{ aa_setting('store_email') }}" class="text-dark">{{ aa_setting('store_email') }}</a></div>
                    <div><i class="bi bi-clock text-accent me-2"></i>{{ aa_setting('store_hours', 'Sat–Thu: 10:00 AM – 8:00 PM') }}</div>
                </div>
            </div>
            <div class="p-4" style="background:var(--aa-ink);color:#fff;">
                <div class="eyebrow" style="color:var(--aa-gold);">Concierge Service</div>
                <p class="small mb-0" style="color:#d8d3c8;">Need sizing advice or help with an order? Our team replies within one business day. Include your order number for faster support.</p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="admin-card p-4">
                <h5 class="font-display mb-3" style="font-size:22px;">Send a Message</h5>
                <form method="POST" action="{{ route('contact.submit') }}">@csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Name</label><input name="name" required value="{{ old('name') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Subject</label><input name="subject" required value="{{ old('subject') }}" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Message</label><textarea name="message" rows="5" required class="form-control">{{ old('message') }}</textarea></div>
                        <div class="col-12"><button class="btn btn-aa">Send Message</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
