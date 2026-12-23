@extends('layouts.store')
@section('title', 'Frequently Asked Questions | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5" style="max-width:880px;">
    @include('partials.breadcrumb', ['items' => [['label' => 'FAQ']]])
    <div class="eyebrow mb-2">Help Center</div>
    <h1 class="section-title mb-4">Frequently Asked Questions</h1>
    @forelse($faqs as $category => $items)
        <h5 class="font-display mt-4 mb-3" style="font-size:22px;">{{ $category ?: 'General' }}</h5>
        <div class="accordion mb-4" id="faq-{{ \Illuminate\Support\Str::slug($category ?: 'general') }}">
            @foreach($items as $faq)
            <div class="accordion-item border-line">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}">{{ $faq->question }}</button>
                </h2>
                <div id="faq{{ $faq->id }}" class="accordion-collapse collapse" data-bs-parent="#faq-{{ \Illuminate\Support\Str::slug($category ?: 'general') }}">
                    <div class="accordion-body small text-muted-aa">{!! nl2br(e($faq->answer)) !!}</div>
                </div>
            </div>
            @endforeach
        </div>
    @empty
        <div class="admin-card p-4 text-muted-aa">No FAQs available right now. <a href="{{ route('contact') }}" class="text-accent">Contact us</a> for help.</div>
    @endforelse
</div>
@endsection
