<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | {{ aa_setting('store_name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $me = auth()->user();
@endphp
<div class="admin-wrapper">
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand-logo text-decoration-none">
            {{ aa_setting('store_name', 'Aurelia Atelier') }}<small>ADMIN CONSOLE</small>
        </a>
        @php
            $nav = [
                'Overview' => [
                    ['admin.dashboard', 'Dashboard', 'bi-grid', 'dashboard.view'],
                    ['admin.reports.index', 'Reports & Analytics', 'bi-bar-chart', 'reports.view'],
                ],
                'Catalog' => [
                    ['admin.products.index', 'Products', 'bi-tag', 'products.manage'],
                    ['admin.categories.index', 'Categories', 'bi-folder', 'categories.manage'],
                    ['admin.brands.index', 'Brands', 'bi-award', 'categories.manage'],
                    ['admin.attributes.index', 'Attributes', 'bi-sliders', 'attributes.manage'],
                    ['admin.inventory', 'Inventory', 'bi-boxes', 'inventory.manage'],
                ],
                'Sales' => [
                    ['admin.orders.index', 'Orders', 'bi-cart-check', 'orders.manage'],
                    ['admin.payments.index', 'Payments', 'bi-credit-card', 'payments.manage'],
                    ['admin.returns.index', 'Returns', 'bi-arrow-return-left', 'returns.manage'],
                    ['admin.refunds.index', 'Refunds', 'bi-cash-coin', 'returns.manage'],
                    ['admin.coupons.index', 'Coupons', 'bi-ticket-perforated', 'coupons.manage'],
                    ['admin.customers.index', 'Customers', 'bi-people', 'customers.manage'],
                ],
                'Storefront' => [
                    ['admin.banners.index', 'Banners', 'bi-images', 'content.manage'],
                    ['admin.pages.index', 'Pages', 'bi-file-text', 'content.manage'],
                    ['admin.blog-posts.index', 'Journal', 'bi-journal', 'content.manage'],
                    ['admin.testimonials.index', 'Testimonials', 'bi-chat-quote', 'content.manage'],
                    ['admin.faqs.index', 'FAQs', 'bi-question-circle', 'content.manage'],
                    ['admin.reviews.index', 'Product Reviews', 'bi-star', 'content.manage'],
                    ['admin.messages.index', 'Contact Messages', 'bi-envelope', 'content.manage'],
                ],
                'Configuration' => [
                    ['admin.shipping.index', 'Shipping & Zones', 'bi-truck', 'shipping.manage'],
                    ['admin.settings.index', 'Store Settings', 'bi-gear', 'settings.manage'],
                    ['admin.logs.index', 'Activity Logs', 'bi-clock-history', 'logs.view'],
                ],
            ];
        @endphp
        @foreach($nav as $group => $links)
            @php($visible = array_filter($links, fn ($l) => $me->hasPermission($l[3])))
            @if($visible)
                <div class="admin-nav-group">{{ $group }}</div>
                @foreach($visible as [$route, $label, $icon, $perm])
                    <a href="{{ route($route) }}" class="admin-nav-link {{ request()->routeIs(explode('.', $route)[0] . ($route === 'admin.dashboard' ? '' : '.*')) || request()->routeIs($route) ? 'active' : '' }}">
                        <i class="bi {{ $icon }}"></i>{{ $label }}
                    </a>
                @endforeach
            @endif
        @endforeach
        <div class="mt-auto p-3 border-top" style="border-color:rgba(255,255,255,.1)!important;">
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link"><i class="bi bi-box-arrow-up-right"></i>View Storefront</a>
        </div>
    </aside>
    <div class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm d-lg-none border-line" type="button" onclick="document.getElementById('adminSidebar').classList.toggle('open')"><i class="bi bi-list"></i></button>
                <div><div class="eyebrow" style="font-size:9px;">Administration</div><strong class="small">@yield('page-title', 'Aurelia Atelier')</strong></div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="small d-none d-md-inline text-muted-aa">{{ $me->name }} <span class="badge bg-light text-dark border ms-1">{{ strtoupper($me->role) }}</span></span>
                <a href="{{ route('admin.profile') }}" class="btn btn-outline-dark btn-sm" title="My Profile"><i class="bi bi-person"></i></a>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf
                    <button class="btn btn-outline-danger btn-sm" title="Sign Out"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </div>
        <div class="admin-content">
            @if(session('success')) <div class="alert alert-success py-2 small">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="alert alert-danger py-2 small">{{ session('error') }}</div> @endif
            @if($errors->any())
                <div class="alert alert-danger py-2 small"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
