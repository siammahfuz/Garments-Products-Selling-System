@extends('layouts.store')
@section('title', aa_setting('store_name') . ' | Modern Garments & Essentials')

@section('content')
@if($banners->count())
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($banners as $i => $b)
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i == 0 ? 'active' : '' }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($banners as $i => $b)
        <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
            <div class="hero-slide">
                <img src="{{ asset($b->image_path) }}" alt="{{ $b->title }}" class="d-none d-md-block">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content fade-in">
                        @if($b->eyebrow)<div class="eyebrow mb-2">{{ $b->eyebrow }}</div>@endif
                        <h1 class="display-4 fw-normal mb-3" style="font-size:clamp(38px,5vw,66px);line-height:1.05;">{{ $b->title }}</h1>
                        <p class="lead text-muted-aa mb-4" style="font-size:16px;">{{ $b->subtitle }}</p>
                        <a href="{{ $b->button_link ?: route('products') }}" class="btn btn-aa">{{ $b->button_text ?: 'Shop Now' }} <i class="bi bi-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon" style="filter:invert(1)"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon" style="filter:invert(1)"></span></button>
</div>
@endif

<!-- Value bar -->
<div class="border-bottom border-line bg-ivory py-3">
    <div class="container">
        <div class="row text-center g-3 small">
            <div class="col-6 col-md-3"><i class="bi bi-truck text-accent me-2"></i>District-based delivery</div>
            <div class="col-6 col-md-3"><i class="bi bi-arrow-repeat text-accent me-2"></i>7-day easy returns</div>
            <div class="col-6 col-md-3"><i class="bi bi-shield-check text-accent me-2"></i>Verified sizing & stock</div>
            <div class="col-6 col-md-3"><i class="bi bi-headset text-accent me-2"></i>Friendly support</div>
        </div>
    </div>
</div>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <div class="eyebrow mb-2">Browse by Department</div>
            <h2 class="section-title mb-2">Shop the Collections</h2>
            <div class="divider-aa mx-auto"></div>
        </div>
        <div class="row g-3">
            @foreach($categories as $cat)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('category.show', $cat->slug) }}" class="d-block text-center">
                    <div class="overflow-hidden" style="aspect-ratio:3/4;background:var(--aa-cream);">
                        <img src="{{ $cat->image ? asset($cat->image) : asset('images/placeholders/product-default.svg') }}" alt="{{ $cat->name }}" loading="lazy" class="w-100 h-100" style="object-fit:cover;transition:transform .4s;">
                    </div>
                    <div class="mt-2 fw-semibold small">{{ $cat->name }}</div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured -->
<section class="py-5 bg-ivory">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
            <div><div class="eyebrow mb-2">Curated Selection</div><h2 class="section-title mb-0">Featured Products</h2></div>
            <a href="{{ route('featured-products') }}" class="small fw-semibold text-accent">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-4">
            @foreach($featured as $product)
                <div class="col"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </div>
</section>

<!-- Promo banners -->
@if($promos->count())
<section class="py-5">
    <div class="container">
        <div class="row g-3">
            @foreach($promos as $promo)
            <div class="col-md-6">
                <div class="position-relative overflow-hidden" style="min-height:230px;background:var(--aa-cream);">
                    <img src="{{ asset($promo->image_path) }}" alt="{{ $promo->title }}" loading="lazy" class="w-100 h-100 position-absolute" style="object-fit:cover;">
                    <div class="position-relative p-4 p-md-5" style="max-width:330px;">
                        <div class="eyebrow mb-1">{{ $promo->eyebrow }}</div>
                        <h3 class="mb-2" style="font-size:30px;">{{ $promo->title }}</h3>
                        <p class="small text-muted-aa mb-3">{{ $promo->subtitle }}</p>
                        <a href="{{ $promo->button_link ?: route('products') }}" class="btn btn-aa btn-sm-aa">{{ $promo->button_text ?: 'Explore' }}</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- New arrivals -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
            <div><div class="eyebrow mb-2">Just Landed</div><h2 class="section-title mb-0">New Arrivals</h2></div>
            <a href="{{ route('new-arrivals') }}" class="small fw-semibold text-accent">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-4">
            @foreach($newArrivals as $product)
                <div class="col"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </div>
</section>

<!-- Best sellers -->
<section class="py-5 bg-ivory">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
            <div><div class="eyebrow mb-2">Most Loved</div><h2 class="section-title mb-0">Best Sellers</h2></div>
            <a href="{{ route('best-sellers') }}" class="small fw-semibold text-accent">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-4">
            @foreach($bestSellers as $product)
                <div class="col"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
@if($testimonials->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4"><div class="eyebrow mb-2">Customer Voices</div><h2 class="section-title">What Our Customers Say</h2></div>
        <div class="row g-3">
            @foreach($testimonials as $t)
            <div class="col-md-4">
                <div class="admin-card h-100 text-center p-4">
                    <div class="star-rating mb-3">@for($i=0;$i<$t->rating;$i++)<i class="bi bi-star-fill"></i>@endfor</div>
                    <p class="mb-3 text-muted-aa">“{{ $t->content }}”</p>
                    <div class="fw-semibold small">{{ $t->name }}</div><div class="small text-muted-aa">{{ $t->role }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Journal -->
@if($posts->count())
<section class="py-5 bg-ivory">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><div class="eyebrow mb-2">The Journal</div><h2 class="section-title mb-0">Style Notes</h2></div>
            <a href="{{ route('blog') }}" class="small fw-semibold text-accent">Read More <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @foreach($posts as $post)
            <div class="col-md-4">
                <a href="{{ route('blog.show', $post->slug) }}" class="d-block">
                    <img src="{{ $post->image_path ? asset($post->image_path) : asset('images/blog/atelier.svg') }}" alt="{{ $post->title }}" loading="lazy" class="w-100" style="aspect-ratio:16/10;object-fit:cover;">
                    <div class="small text-accent mt-3">{{ $post->category }}</div>
                    <h5 class="mt-1">{{ $post->title }}</h5>
                    <p class="small text-muted-aa">{{ $post->excerpt }}</p>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
