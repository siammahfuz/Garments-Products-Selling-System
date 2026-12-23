@extends('layouts.admin')
@section('title', 'Contact Messages')
@section('page-title', 'Contact Messages')
@section('content')
<div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-4">Contact Messages</h1>
@forelse($messages as $m)
<div class="admin-card p-4 mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
        <div><strong>{{ $m->subject }}</strong> <span class="small text-muted-aa ms-2">{{ $m->created_at->format('d M Y, h:i A') }}</span>
            <div class="small">{{ $m->name }} · <a href="mailto:{{ $m->email }}">{{ $m->email }}</a> @if($m->phone)· {{ $m->phone }}@endif</div></div>
        <div>{!! aa_status_badge($m->status) !!}</div>
    </div>
    <p class="small mb-3" style="white-space:pre-line;">{{ $m->message }}</p>
    <form method="POST" action="{{ route('admin.messages.reply', $m) }}" class="row g-2 align-items-end">@csrf @method('PATCH')
        <div class="col-md-8"><label class="form-label">Internal Reply / Note</label><textarea name="reply" rows="2" class="form-control">{{ $m->reply }}</textarea></div>
        <div class="col-md-2"><label class="form-label">Status</label><select name="status" class="form-select">
            @foreach(['new','replied','archived'] as $s)<option value="{{ $s }}" {{ $m->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>@endforeach
        </select></div>
        <div class="col-md-2"><button class="btn btn-aa btn-sm-aa w-100">Save</button></div>
    </form>
</div>
@empty
<div class="admin-card p-4 text-center text-muted-aa">No contact messages yet.</div>
@endforelse
<div class="mt-3">{{ $messages->links() }}</div>
@endsection
