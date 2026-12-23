@extends('layouts.admin')
@section('title', 'Returns')
@section('page-title', 'Returns')
@section('content')
<div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-4">Return Requests</h1>
<div class="admin-card p-3">
    <div class="table-responsive"><table class="table table-aa mb-0">
    <thead><tr><th>#</th><th>Order</th><th>Customer</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($returns as $r)
        <tr><td>#{{ $r->id }}</td><td><a href="{{ route('admin.orders.show', $r->order->order_number) }}" class="text-dark fw-semibold">{{ $r->order->order_number }}</a></td>
            <td>{{ $r->user?->name ?? $r->order->shipping_name }}<div class="small text-muted-aa">{{ $r->created_at->format('d M Y') }}</div></td>
            <td><strong>{{ $r->reason }}</strong><div class="small text-muted-aa">{{ $r->description }}</div>
                @if($r->admin_note)<div class="small text-accent">Note: {{ $r->admin_note }}</div>@endif</td>
            <td>{!! aa_status_badge($r->status) !!}</td>
            <td><form method="POST" action="{{ route('admin.returns.status', $r) }}" class="d-flex gap-1">@csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm"><option value="pending" {{ $r->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $r->status === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ $r->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="completed" {{ $r->status === 'completed' ? 'selected' : '' }}>Completed</option></select>
                <input name="admin_note" value="{{ $r->admin_note }}" class="form-control form-control-sm" placeholder="Note" style="width:130px;">
                <button class="btn btn-outline-dark btn-sm">Save</button>
            </form></td></tr>
    @empty<tr><td colspan="6" class="text-center py-4 text-muted-aa">No return requests.</td></tr>@endforelse
    </tbody></table></div>
    <div class="mt-3">{{ $returns->links() }}</div>
</div>
@endsection
