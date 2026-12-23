@extends('layouts.store')
@section('title', 'Categories | ' . aa_setting('store_name'))
@section('content')
@include('partials.breadcrumb', ['items' => $breadcrumb])
<div class="container py-5">
    <div class="eyebrow mb-2">Explore</div>
    <h1 class="section-title mb-4">Shop by Category</h1>
    <div class="row g-4">
        @forelse($categories as $cat)
        <div class="col-md-6 col-lg-4">
            <div class="admin-card p-0 h-100 overflow-hidden">
                <a href="{{ route('category.show', $cat->slug) }}" class="d-block position-relative" style="aspect-ratio:4/3;overflow:hidden;">
                    <img src="{{ $cat->image ? asset($cat->image) : asset('images/banners/hero-1.svg') }}" alt="{{ $cat->name }}" class="w-100 h-100" style="object-fit:cover;">
                </a>
                <div class="p-4">
                    <a href="{{ route('category.show', $cat->slug) }}" class="font-display text-dark text-decoration-none" style="font-size:23px;">{{ $cat->name }}</a>
                    <p class="small text-muted-aa mt-2 mb-3">{{ $cat->description }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($cat->children as $child)
                            <a href="{{ route('category.show', $child->slug) }}" class="btn btn-outline-dark btn-sm-aa">{{ $child->name }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12"><div class="admin-card p-4 text-center text-muted-aa">No categories available.</div></div>
        @endforelse
    </div>
</div>
@endsection
