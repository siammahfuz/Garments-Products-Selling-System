@extends('layouts.admin')
@section('title', 'Payments')
@section('page-title', 'Payments')
@section('content')
<div class="eyebrow mb-1">Sales</div><h1 class="section-title mb-4">Payment Verification</h1>
<div class="admin-card p-3 mb-4"><form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All</option>
        @foreach(['pending','awaiting_verification','paid','failed','refunded'] as $s)<option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach
    </select></div>
    <div class="col-md-4"><label class="form-label">Method</label><select name="method" class="form-select"><option value="">All</option>
        @foreach(array_keys(aa_payment_methods()) as $m)<option value="{{ $m }}" {{ request('method') === $m ? 'selected' : '' }}>{{ strtoupper(str_replace('_',' ',$m)) }}</option>@endforeach
    </select></div>
    <div class="col-md-4"><button class="btn btn-aa btn-sm-aa w-100">Filter</button></div>
</form></div>
<div class="admin-card p-3">
    <div class="table-responsive"><table class="table table-aa mb-0">
    <thead><tr><th>Order</th><th>Date</th><th>Method</th><th>Reference</th><th class="text-end">Amount</th><th>Status</th><th>Verify</th></tr></thead>
    <tbody>
    @forelse($payments as $pay)
        <tr><td><a href="{{ route('admin.orders.show', $pay->order->order_number) }}" class="fw-semibold text-dark">{{ $pay->order->order_number }}</a></td>
            <td>{{ $pay->created_at->format('d M Y') }}</td><td>{{ strtoupper(str_replace('_',' ',$pay->method)) }}</td>
            <td>{{ $pay->transaction_reference ?: '—' }}@if($pay->sender_number)<div class="small text-muted-aa">From: {{ $pay->sender_number }}</div>@endif</td>
            <td class="text-end fw-semibold">{{ aa_currency($pay->amount) }}</td><td>{!! aa_status_badge($pay->status) !!}</td>
            <td><form method="POST" action="{{ route('admin.payments.verify', $pay) }}" class="d-flex gap-1">@csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm"><option value="paid" {{ $pay->status === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="awaiting_verification" {{ $pay->status === 'awaiting_verification' ? 'selected' : '' }}>Awaiting</option>
                <option value="failed" {{ $pay->status === 'failed' ? 'selected' : '' }}>Failed</option>
                <option value="pending" {{ $pay->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="refunded" {{ $pay->status === 'refunded' ? 'selected' : '' }}>Refunded</option></select>
                <button class="btn btn-outline-dark btn-sm">Save</button>
            </form></td></tr>
    @empty<tr><td colspan="7" class="text-center py-4 text-muted-aa">No payments recorded.</td></tr>@endforelse
    </tbody></table></div>
    <div class="mt-3">{{ $payments->links() }}</div>
</div>
@endsection
