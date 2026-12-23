<div class="list-group list-group-flush border border-line bg-white">
    @foreach([
        ['account.dashboard', 'Dashboard', 'bi-grid'],
        ['account.orders', 'My Orders', 'bi-box-seam'],
        ['wishlist', 'Wishlist', 'bi-heart'],
        ['account.profile', 'My Profile', 'bi-person'],
        ['account.addresses', 'Address Book', 'bi-geo-alt'],
    ] as [$route, $label, $icon])
        <a href="{{ route($route) }}" class="list-group-item list-group-item-action border-0 small py-3 {{ request()->routeIs($route) ? 'active fw-semibold' : '' }}" style="{{ request()->routeIs($route) ? 'background:var(--aa-ink);border-color:var(--aa-ink);' : '' }}">
            <i class="bi {{ $icon }} me-2"></i>{{ $label }}
        </a>
    @endforeach
    <form method="POST" action="{{ route('logout') }}" class="list-group-item border-0 p-0">@csrf
        <button class="btn btn-link list-group-item list-group-item-action border-0 small py-3 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
    </form>
</div>
