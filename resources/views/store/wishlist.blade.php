@extends('layouts.store')
@section('title', 'Wishlist | ' . aa_setting('store_name'))
@include('partials.breadcrumb')

@section('content')
<div class="container py-4">
    <h1 class="section-title mb-4">My Wishlist</h1>
    @if(!auth()->check())
        <div class="text-center py-5 border border-line bg-ivory">
            <i class="bi bi-heart fs-1 text-muted-aa"></i>
            <h3 class="mt-3">Sign in to view your wishlist</h3>
            <a href="{{ route('login') }}" class="btn btn-aa mt-2">Sign In</a>
        </div>
    @elseif($products->isEmpty())
        <div class="text-center py-5 border border-line bg-ivory">
            <i class="bi bi-heart fs-1 text-muted-aa"></i>
            <h3 class="mt-3">Your wishlist is empty</h3>
            <p class="text-muted-aa small">Tap the heart on any product to save it here.</p>
            <a href="{{ route('products') }}" class="btn btn-aa mt-2">Explore Products</a>
        </div>
    @else
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-4">
            @foreach($products as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                    <form method="POST" action="{{ route('wishlist.move', $product->slug) }}" class="mt-2">@csrf<button class="btn btn-aa-outline w-100 btn-sm-aa">Move to Cart</button></form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
