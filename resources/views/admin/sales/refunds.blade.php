@extends('layouts.admin')
@section('title', 'Refunds')
@section('page-title', 'Refunds')
@section('content')
<div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-4">Refunds</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="admin-card p-3">
            <div class="table-responsive"><table class="table table-aa mb-0">
            <thead><tr><th>Order</th><th>Date</th><th>Method</th><th class="text-end">Amount</th><th>Status</th><th>Ref</th></tr></thead>
            <tbody>
            @forelse($refunds as $r)
                <tr><td><a href="{{ route('admin.orders.show', $r->order->order_number) }}" class="text-dark fw-semibold">{{ $r->order->order_number }}</a></td>
                    <td>{{ $r->created_at->format('d M Y') }}</td><td>{{ $r->method }}</td>
                    <td class="text-end fw-semibold">{{ aa_currency($r->amount) }}</td><td>{!! aa_status_badge($r->status) !!}</td>
                    <td class="small">{{ $r->reference ?: '—' }}@if($r->notes)<div class="text-muted-aa">{{ $r->notes }}</div>@endif</td></tr>
            @empty<tr><td colspan="6" class="text-center py-4 text-muted-aa">No refunds recorded.</td></tr>@endforelse
            </tbody></table></div>
            <div class="mt-3">{{ $refunds->links() }}</div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card p-4">
            <h5 class="font-display mb-3" style="font-size:21px;">Record a Refund</h5>
            <form method="POST" action="{{ route('admin.refunds.store') }}">@csrf
                <div class="mb-3"><label class="form-label">Order *</label><select name="order_id" required class="form-select"><option value="">Select order</option>
                    @foreach($orders as $o)<option value="{{ $o->id }}">{{ $o->order_number }} · {{ aa_currency($o->total) }}</option>@endforeach
                </select></div>
                <div class="mb-3"><label class="form-label">Amount (৳) *</label><input type="number" step="0.01" min="0" name="amount" required class="form-control"></div>
                <div class="mb-3"><label class="form-label">Method</label><input name="method" class="form-control" placeholder="bKash / Bank / Cash"></div>
                <div class="mb-3"><label class="form-label">Status *</label><select name="status" class="form-select">
                    <option value="pending">Pending</option><option value="processed">Processed</option><option value="failed">Failed</option>
                </select></div>
                <div class="mb-3"><label class="form-label">Reference</label><input name="reference" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" rows="2" class="form-control"></textarea></div>
                <button class="btn btn-aa btn-sm-aa">Record Refund</button>
            </form>
        </div>
    </div>
</div>
@endsection
