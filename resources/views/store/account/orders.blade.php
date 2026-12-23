@extends('layouts.store')
@section('title', 'My Orders | ' . aa_setting('store_name'))
@section('content')
<div class="container py-4">
    <div class="eyebrow mb-1">My Account</div><h1 class="section-title mb-4">My Orders</h1>
    <div class="row g-4">
        <div class="col-lg-3">@include('store.account.partials.nav')</div>
        <div class="col-lg-9">
            <div class="admin-card p-3">
                @forelse($orders as $order)
                    <div class="py-3 {{ !$loop->first ? 'border-top border-line' : '' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div><strong>{{ $order->order_number }}</strong> <span class="small text-muted-aa ms-2">{{ $order->placed_at?->format('d M Y') }}</span></div>
                            <div>{!! aa_status_badge($order->status) !!} {!! aa_status_badge($order->payment_status) !!}</div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-3 small">
                            <div class="d-flex gap-2">
                                @foreach($order->items->take(4) as $it)
                                    <img src="{{ $it->image_path ? asset($it->image_path) : asset('images/placeholders/product-default.svg') }}" alt="" style="width:46px;height:58px;object-fit:cover;background:var(--aa-cream);">
                                @endforeach
                            </div>
                            <div class="text-muted-aa">{{ $order->items->sum('quantity') }} item(s) · {{ aa_currency($order->total) }}</div>
                            <div class="ms-auto d-flex gap-2">
                                <a href="{{ route('account.orders.show', $order->order_number) }}" class="btn btn-aa-outline btn-sm-aa">View Details</a>
                                <a href="{{ route('account.orders.invoice', $order->order_number) }}" class="btn btn-aa-outline btn-sm-aa" target="_blank">Invoice</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted-aa small mb-0 py-4 text-center">You have not placed any orders yet.</p>
                @endforelse
            </div>
            <div class="mt-3">{{ $orders->links() }}</div>
        </div>
    </div>
</div>
@endsection
