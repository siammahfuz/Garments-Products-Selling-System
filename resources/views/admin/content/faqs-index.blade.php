@extends('layouts.admin')
@section('title', 'FAQs')
@section('page-title', 'FAQs')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">Frequently Asked Questions</h1></div><a href="{{ route('admin.faqs.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>Add FAQ</a></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Category</th><th>Question</th><th>Answer</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($items as $i)
<tr><td>{{ $i->category }}</td><td><strong>{{ $i->question }}</strong></td><td class="small" style="max-width:360px;">{{ \Illuminate\Support\Str::limit($i->answer, 120) }}</td>
<td>{!! aa_status_badge($i->is_active ? 'active' : 'inactive') !!}</td>
<td class="text-end"><a href="{{ route('admin.faqs.edit', $i) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.faqs.destroy', $i) }}" class="d-inline" onsubmit="return confirm('Delete FAQ?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-muted-aa">No FAQs yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $items->links() }}</div></div>
@endsection
