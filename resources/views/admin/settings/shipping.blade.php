@extends('layouts.admin')
@section('title', 'Shipping & Zones')
@section('page-title', 'Shipping & Zones')
@section('content')
<div class="eyebrow mb-1">Configuration</div><h1 class="section-title mb-4">Shipping Zones & Rates</h1>
@foreach($zones as $zone)
<div class="admin-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h5 class="font-display mb-0" style="font-size:21px;">{{ $zone->name }} <span class="badge bg-light border text-dark ms-1">{{ ucwords(str_replace('_',' ',$zone->type)) }}</span></h5>
            <div class="small text-muted-aa">{{ $zone->estimated_days_min }}–{{ $zone->estimated_days_max }} days · Districts: {{ $zone->districts ? implode(', ', $zone->districts) : 'All' }} · {!! aa_status_badge($zone->is_active ? 'active' : 'inactive') !!}</div></div>
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('admin.shipping.zones.update', $zone) }}">@csrf @method('PATCH')
                <input type="hidden" name="name" value="{{ $zone->name }}">
                <input type="hidden" name="type" value="{{ $zone->type }}">
                <input type="hidden" name="districts" value="{{ implode(', ', $zone->districts ?? []) }}">
                <input type="hidden" name="estimated_days_min" value="{{ $zone->estimated_days_min }}">
                <input type="hidden" name="estimated_days_max" value="{{ $zone->estimated_days_max }}">
                <input type="hidden" name="is_active" value="{{ $zone->is_active ? 0 : 1 }}">
                <button class="btn btn-outline-secondary btn-sm">{{ $zone->is_active ? 'Deactivate' : 'Activate' }}</button></form>
            <form method="POST" action="{{ route('admin.shipping.zones.delete', $zone) }}" onsubmit="return confirm('Delete this zone?')">@csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
        </div>
    </div>
    <div class="table-responsive mb-3"><table class="table table-aa mb-0"><thead><tr><th>Rate Name</th><th class="text-end">Charge</th><th class="text-end">Free Above</th><th class="text-end">Order Range</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($zone->rates as $rate)
        <tr><td>{{ $rate->name }}</td><td class="text-end">{{ aa_currency($rate->charge) }}</td>
        <td class="text-end">{{ $rate->free_shipping_threshold ? aa_currency($rate->free_shipping_threshold) : '—' }}</td>
        <td class="text-end small">{{ aa_currency($rate->min_order_amount) }} – {{ $rate->max_order_amount ? aa_currency($rate->max_order_amount) : '∞' }}</td>
        <td>{!! aa_status_badge($rate->is_active ? 'active' : 'inactive') !!}</td>
        <td class="text-end"><form method="POST" action="{{ route('admin.shipping.rates.delete', $rate) }}" onsubmit="return confirm('Delete rate?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-x"></i></button></form></td></tr>
        <tr class="border-0"><td colspan="6" class="pt-0 pb-2 border-0"><details><summary class="small text-accent" style="cursor:pointer;">Edit {{ $rate->name }}</summary>
            <form method="POST" action="{{ route('admin.shipping.rates.update', $rate) }}" class="row g-2 align-items-end bg-light p-3 mt-2">@csrf @method('PATCH')
                <div class="col-md-2"><label class="form-label">Rate Name</label><input name="name" required value="{{ $rate->name }}" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">Charge (৳)</label><input type="number" step="0.01" min="0" name="charge" required value="{{ $rate->charge }}" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">Free Above</label><input type="number" step="0.01" min="0" name="free_shipping_threshold" value="{{ $rate->free_shipping_threshold }}" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">Min Order</label><input type="number" step="0.01" min="0" name="min_order_amount" value="{{ $rate->min_order_amount }}" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">Max Order</label><input type="number" step="0.01" min="0" name="max_order_amount" value="{{ $rate->max_order_amount }}" class="form-control form-control-sm"></div>
                <div class="col-md-1"><label class="form-label">Active</label><select name="is_active" class="form-select form-select-sm"><option value="1" @selected($rate->is_active)>Yes</option><option value="0" @selected(!$rate->is_active)>No</option></select></div>
                <div class="col-12"><button class="btn btn-aa btn-sm-aa">Save Rate</button></div>
            </form>
        </details></td></tr>
    @empty<tr><td colspan="6" class="text-center text-muted-aa py-2">No rates in this zone.</td></tr>@endforelse
    </tbody></table></div>
    <form method="POST" action="{{ route('admin.shipping.rates.store') }}" class="row g-2 align-items-end border-top border-line pt-3">@csrf
        <input type="hidden" name="shipping_zone_id" value="{{ $zone->id }}">
        <div class="col-md-3"><label class="form-label">Rate Name *</label><input name="name" required class="form-control form-control-sm" placeholder="Standard"></div>
        <div class="col-md-2"><label class="form-label">Charge (৳) *</label><input type="number" step="0.01" min="0" name="charge" required class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label">Free Above</label><input type="number" step="0.01" min="0" name="free_shipping_threshold" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label">Min Order</label><input type="number" step="0.01" min="0" name="min_order_amount" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label">Max Order</label><input type="number" step="0.01" min="0" name="max_order_amount" class="form-control form-control-sm"></div>
        <div class="col-md-1"><button class="btn btn-aa btn-sm w-100">Add</button></div>
    </form>
</div>
@endforeach

<div class="admin-card p-4">
    <h5 class="font-display mb-3" style="font-size:21px;">Add Shipping Zone</h5>
    <form method="POST" action="{{ route('admin.shipping.zones.store') }}" class="row g-3">@csrf
        <div class="col-md-3"><label class="form-label">Zone Name *</label><input name="name" required class="form-control" placeholder="Inside Dhaka"></div>
        <div class="col-md-3"><label class="form-label">Type *</label><select name="type" required class="form-select">
            @foreach(['inside_dhaka','outside_dhaka','international','custom'] as $t)<option value="{{ $t }}">{{ ucwords(str_replace('_',' ',$t)) }}</option>@endforeach
        </select></div>
        <div class="col-md-3"><label class="form-label">Districts (comma-separated)</label><input name="districts" class="form-control" placeholder="Dhaka, Gazipur, Narayanganj"></div>
        <div class="col-md-1"><label class="form-label">Min Days</label><input type="number" min="0" name="estimated_days_min" value="1" class="form-control"></div>
        <div class="col-md-1"><label class="form-label">Max Days</label><input type="number" min="0" name="estimated_days_max" value="3" class="form-control"></div>
        <div class="col-md-1 d-flex align-items-end"><button class="btn btn-aa btn-sm-aa w-100">Add</button></div>
    </form>
</div>
@endsection
