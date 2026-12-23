@extends('layouts.store')
@section('title', 'Journal | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5">
    <div class="eyebrow mb-2">The Aurelia Journal</div>
    <h1 class="section-title mb-4">Stories, Craft & Style</h1>
    <div class="row g-4">
        @forelse($posts as $post)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark d-block h-100">
                <div class="product-media mb-3" style="aspect-ratio:4/3;">
                    <img src="{{ $post->image_path ? asset($post->image_path) : asset('images/placeholders/blog-default.svg') }}" alt="{{ $post->title }}">
                </div>
                <div class="small text-muted-aa mb-1">{{ $post->published_at?->format('d M Y') }} @if($post->category) · {{ $post->category }} @endif</div>
                <h5 class="font-display" style="font-size:22px;">{{ $post->title }}</h5>
                <p class="small text-muted-aa">{{ $post->excerpt }}</p>
                <span class="small text-accent fw-semibold">Read Article →</span>
            </a>
        </div>
        @empty
            <div class="col-12"><div class="admin-card p-4 text-center text-muted-aa">No journal articles published yet.</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection
