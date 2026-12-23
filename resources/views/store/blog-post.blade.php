@extends('layouts.store')
@section('title', $post->meta_title ?: $post->title . ' | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5" style="max-width:860px;">
    @include('partials.breadcrumb', ['items' => [['label' => 'Journal', 'url' => route('blog')], ['label' => $post->title]]])
    <div class="eyebrow mb-2">{{ $post->category ?: 'Journal' }} · {{ $post->published_at?->format('d M Y') }}</div>
    <h1 class="section-title mb-4">{{ $post->title }}</h1>
    @if($post->image_path)<img src="{{ asset($post->image_path) }}" alt="{{ $post->title }}" class="w-100 mb-4" style="max-height:460px;object-fit:cover;background:var(--aa-cream);">@endif
    <div class="admin-card p-4 p-md-5 prose">{!! $post->body !!}</div>
    <div class="mt-4"><a href="{{ route('blog') }}" class="small text-accent">← Back to Journal</a></div>
</div>
@endsection
