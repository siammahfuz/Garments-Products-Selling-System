<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', aa_setting('meta_title', 'Aurelia Atelier'))</title>
    <meta name="description" content="@yield('meta_description', aa_setting('meta_description'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', aa_setting('store_name'))">
    <meta property="og:description" content="@yield('meta_description', aa_setting('meta_description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    @yield('structured_data')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="announcement-bar text-center">
    <div class="container">{{ aa_setting('announcement_text') }}</div>
</div>

<header class="site-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-3 gap-3">
            <button class="d-lg-none icon-btn border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-label="Menu"><i class="bi bi-list fs-5"></i></button>

            <a href="{{ route('home') }}" class="brand-logo text-decoration-none">
                {{ aa_setting('store_name', 'Aurelia Atelier') }}<small>Modern Garments</small>
            </a>

            <nav class="d-none d-lg-flex align-items-center gap-4 h-100 position-relative">
                <a href="{{ route('home') }}" class="nav-link-aa {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                @foreach($navCategories as $cat)
                    <div class="nav-item-aa position-relative h-100 d-flex align-items-center">
                        <a href="{{ route('category.show', $cat->slug) }}" class="nav-link-aa">{{ $cat->name }}</a>
                        @if($cat->children->count())
                        <div class="mega-menu">
                            <div class="container py-4">
                                <div class="row g-4">
                                    <div class="col-3">
                                        <div class="mega-title">Shop {{ $cat->name }}</div>
                                        @foreach($cat->children as $child)
                                            <a class="mega-link" href="{{ route('category.show', $child->slug) }}">{{ $child->name }}</a>
                                        @endforeach
                                        <a class="mega-link fw-semibold mt-2 text-accent" href="{{ route('category.show', $cat->slug) }}">View All →</a>
                                    </div>
                                    <div class="col-3">
                                        <div class="mega-title">Collections</div>
                                        <a class="mega-link" href="{{ route('new-arrivals') }}">New Arrivals</a>
                                        <a class="mega-link" href="{{ route('best-sellers') }}">Best Sellers</a>
                                        <a class="mega-link" href="{{ route('featured-products') }}">Featured Products</a>
                                        <a class="mega-link" href="{{ route('collection.men') }}">Men's Collection</a>
                                        <a class="mega-link" href="{{ route('collection.women') }}">Women's Collection</a>
                                        <a class="mega-link" href="{{ route('collection.kids') }}">Kids' Collection</a>
                                    </div>
                                    <div class="col-3">
                                        <div class="mega-title">Discover</div>
                                        <a class="mega-link" href="{{ route('products') }}">All Products</a>
                                        <a class="mega-link" href="{{ route('categories') }}">Categories</a>
                                        <a class="mega-link" href="{{ route('about') }}">About Us</a>
                                        <a class="mega-link" href="{{ route('blog') }}">Journal</a>
                                    </div>
                                    <div class="col-3">
                                        <img src="{{ $cat->image ? asset($cat->image) : asset('images/banners/hero-1.svg') }}" alt="{{ $cat->name }}" class="img-fluid w-100" style="max-height:210px;object-fit:cover;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                @endforeach
                <a href="{{ route('new-arrivals') }}" class="nav-link-aa">New Arrivals</a>
            </nav>

            <div class="d-flex align-items-center gap-1">
                <form action="{{ route('search') }}" method="GET" class="d-none d-xl-flex me-2">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search products or SKU…" style="width:200px;border-right:0;">
                        <button class="btn btn-outline-secondary border-line text-dark" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <a href="{{ route('login') }}" class="icon-btn" title="Account"><i class="bi bi-person"></i></a>
                <a href="{{ route('wishlist') }}" class="icon-btn" title="Wishlist"><i class="bi bi-heart"></i>@if($wishlistCount > 0)<span class="icon-badge">{{ $wishlistCount }}</span>@endif</a>
                <a href="{{ route('cart') }}" class="icon-btn" title="Shopping Cart"><i class="bi bi-bag"></i>@if($cartCount > 0)<span class="icon-badge">{{ $cartCount }}</span>@endif</a>
            </div>
        </div>
    </div>
    <div class="d-xl-none border-top border-line py-2">
        <form action="{{ route('search') }}" method="GET" class="container">
            <div class="input-group input-group-sm">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search products or SKU…">
                <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</header>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title font-display mb-0">{{ aa_setting('store_name') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-3">
        <a class="d-block py-2 border-bottom" href="{{ route('home') }}">Home</a>
        <a class="d-block py-2 border-bottom" href="{{ route('products') }}">All Products</a>
        @foreach($navCategories as $cat)
            <div class="fw-semibold py-2 border-bottom">{{ $cat->name }}</div>
            @foreach($cat->children as $child)
                <a class="d-block py-1 ps-3 small text-muted-aa" href="{{ route('category.show', $child->slug) }}">{{ $child->name }}</a>
            @endforeach
        @endforeach
        <a class="d-block py-2 border-bottom" href="{{ route('new-arrivals') }}">New Arrivals</a>
        <a class="d-block py-2 border-bottom" href="{{ route('best-sellers') }}">Best Sellers</a>
        <a class="d-block py-2 border-bottom" href="{{ route('featured-products') }}">Featured Products</a>
        <a class="d-block py-2 border-bottom" href="{{ route('track.order') }}">Track Order</a>
        @auth
            <a class="d-block py-2 border-bottom" href="{{ route('account.dashboard') }}">My Account</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-link ps-0 text-danger">Sign Out</button></form>
        @else
            <a class="d-block py-2 border-bottom" href="{{ route('login') }}">Sign In / Register</a>
        @endauth
    </div>
</div>

<main>
    @if(session('success')) <div class="container mt-3"><div class="alert alert-success py-2 small fade-in">{{ session('success') }}</div></div> @endif
    @if(session('error')) <div class="container mt-3"><div class="alert alert-danger py-2 small fade-in">{{ session('error') }}</div></div> @endif
    @if($errors->any())
        <div class="container mt-3"><div class="alert alert-danger py-2 small">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div></div>
    @endif
    @yield('content')
</main>

<footer class="site-footer mt-5 pt-5">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom" style="border-color:rgba(255,255,255,.12)!important;">
            <div class="col-lg-4">
                <div class="brand-logo" style="color:#fff;font-size:24px;">{{ aa_setting('store_name', 'Aurelia Atelier') }}<small>MODERN GARMENTS</small></div>
                <p class="mt-3 small" style="color:#b9b2a8;">{{ aa_setting('store_tagline') }}</p>
                <p class="small mb-1"><i class="bi bi-geo-alt me-2"></i>{{ aa_setting('store_address') }}</p>
                <p class="small mb-1"><i class="bi bi-envelope me-2"></i>{{ aa_setting('store_email') }}</p>
                <p class="small mb-0"><i class="bi bi-telephone me-2"></i>{{ aa_setting('store_phone') }}</p>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Shop</h5>
                <a href="{{ route('products') }}">All Products</a>
                <a href="{{ route('collection.men') }}">Men's Collection</a>
                <a href="{{ route('collection.women') }}">Women's Collection</a>
                <a href="{{ route('collection.kids') }}">Kids' Collection</a>
                <a href="{{ route('new-arrivals') }}">New Arrivals</a>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Customer Care</h5>
                <a href="{{ route('track.order') }}">Track Order</a>
                <a href="{{ route('shipping.policy') }}">Shipping Policy</a>
                <a href="{{ route('return.policy') }}">Return & Refund</a>
                <a href="{{ route('faq') }}">FAQ</a>
                <a href="{{ route('contact') }}">Contact Us</a>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Company</h5>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('blog') }}">Journal</a>
                <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms & Conditions</a>
                @auth<a href="{{ route('account.dashboard') }}">My Dashboard</a>@endauth
            </div>
            <div class="col-6 col-lg-2">
                <h5>Newsletter</h5>
                <p class="small" style="color:#b9b2a8;">Seasonal edits and offers.</p>
                <form action="{{ route('newsletter') }}" method="POST">
                    @csrf
                    <input type="email" name="email" required class="form-control form-control-sm mb-2" placeholder="Email address">
                    <button class="btn btn-aa btn-sm-aa w-100">Subscribe</button>
                </form>
                <div class="mt-3 d-flex gap-3">
                    <a href="{{ aa_setting('facebook_url', '#') }}" target="_blank" class="fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="{{ aa_setting('instagram_url', '#') }}" target="_blank" class="fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="{{ aa_setting('youtube_url', '#') }}" target="_blank" class="fs-5"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="py-3 d-flex flex-wrap justify-content-between gap-2 small" style="color:#9a9388;">
            <span>© {{ date('Y') }} {{ aa_setting('store_name') }}. All rights reserved.</span>
            <span>Demo store · Original sample artwork · No live payment gateway active</span>
        </div>
    </div>
</footer>

<div id="aa-toast-box"></div>
<script>
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.wishlist-btn');
    if (!btn) return;
    e.preventDefault();
    try {
        const res = await aaRequest('{{ route('wishlist.toggle') }}', {
            method: 'POST', body: JSON.stringify({ product_id: btn.dataset.productId })
        });
        btn.classList.toggle('active', res.active);
        btn.classList.toggle('text-danger', res.active);
        btn.innerHTML = '<i class="bi ' + (res.active ? 'bi-heart-fill' : 'bi-heart') + '"></i>';
        aaToast(res.message);
    } catch (err) {
        if (err.login_required) { window.location.href = '{{ route('login') }}'; return; }
        aaToast(err.message || 'Could not update wishlist.', 'error');
    }
});
</script>
@stack('scripts')
</body>
</html>
