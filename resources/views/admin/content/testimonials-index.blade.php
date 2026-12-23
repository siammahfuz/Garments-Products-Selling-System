@extends('layouts.admin')
@section('title', 'Testimonials')
@section('page-title', 'Testimonials')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">Testimonials</h1></div><a href="{{ route('admin.testimonials.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>Add Testimonial</a></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Name</th><th>Role</th><th>Rating</th><th>Content</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($items as $i)
<tr><td><strong>{{ $i->name }}</strong></td><td>{{ $i->role ?: '—' }}</td><td class="star-rating">{{ str_repeat('★', $i->rating) }}</td>
<td class="small" style="max-width:340px;">{{ $i->content }}</td><td>{!! aa_status_badge($i->is_active ? 'active' : 'inactive') !!}</td>
<td class="text-end"><a href="{{ route('admin.testimonials.edit', $i) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.testimonials.destroy', $i) }}" class="d-inline" onsubmit="return confirm('Delete testimonial?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="6" class="text-center py-4 text-muted-aa">No testimonials yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $items->links() }}</div></div>
@endsection
