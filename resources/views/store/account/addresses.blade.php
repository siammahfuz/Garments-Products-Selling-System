@extends('layouts.store')
@section('title', 'Address Book | ' . aa_setting('store_name'))
@section('content')
<div class="container py-4">
    <div class="eyebrow mb-1">My Account</div><h1 class="section-title mb-4">Address Book</h1>
    <div class="row g-4">
        <div class="col-lg-3">@include('store.account.partials.nav')</div>
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="font-display mb-0" style="font-size:22px;">Saved Addresses</h5>
                <button class="btn btn-aa btn-sm-aa" data-bs-toggle="modal" data-bs-target="#addressModal"><i class="bi bi-plus-lg me-1"></i>Add Address</button>
            </div>
            <div class="row g-3">
                @forelse($addresses as $address)
                <div class="col-md-6">
                    <div class="admin-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <strong>{{ $address->label }}</strong>
                            @if($address->is_default_shipping) <span class="badge bg-dark">Default Shipping</span> @endif
                            @if($address->is_default_billing) <span class="badge bg-secondary ms-1">Default Billing</span> @endif
                        </div>
                        <div class="small text-muted-aa">
                            {{ $address->full_name }}<br>{{ $address->address_line_1 }}@if($address->address_line_2), {{ $address->address_line_2 }}@endif<br>
                            {{ $address->city }}, {{ $address->district }} {{ $address->postal_code }}<br>{{ $address->phone }}
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addressModal{{ $address->id }}">Edit</button>
                            <form method="POST" action="{{ route('account.addresses.delete', $address->id) }}">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this address?')">Delete</button>
                            </form>
                            @if(!$address->is_default_shipping)
                            <form method="POST" action="{{ route('account.addresses.default', $address->id) }}">@csrf
                                <button class="btn btn-sm btn-link small text-accent">Set Default</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                    <div class="col-12"><div class="admin-card p-4 text-center text-muted-aa small">No saved addresses yet. Add one for faster checkout.</div></div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addressModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content border-0 rounded-0">
        <div class="modal-header"><h5 class="modal-title font-display">Add Address</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST" action="{{ route('account.addresses.store') }}">@csrf
            <div class="modal-body row g-3">
                @include('store.account.partials.address-fields')
            </div>
            <div class="modal-footer"><button class="btn btn-aa btn-sm-aa">Save Address</button></div>
        </form>
    </div></div>
</div>
@foreach($addresses as $address)
<div class="modal fade" id="addressModal{{ $address->id }}" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content border-0 rounded-0">
        <div class="modal-header"><h5 class="modal-title font-display">Edit Address</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST" action="{{ route('account.addresses.update', $address->id) }}">@csrf @method('PUT')
            <div class="modal-body row g-3">
                @include('store.account.partials.address-fields', ['address' => $address])
            </div>
            <div class="modal-footer"><button class="btn btn-aa btn-sm-aa">Update Address</button></div>
        </form>
    </div></div>
</div>
@endforeach
@endsection
