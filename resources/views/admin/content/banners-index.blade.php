@extends('layouts.admin')
@section('title', $title)
@section('page-title', $title)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">{{ $title }}</h1></div><a href="{{ route('admin.banners.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>New Banner</a></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Preview</th><th>Title</th><th>Position</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($items as $i)
<tr><td><img src="{{ $i->image_path ? asset($i->image_path) : asset('images/banners/hero-1.svg') }}" alt="" style="width:80px;height:48px;object-fit:cover;background:var(--aa-cream);"></td>
<td><strong>{{ $i->title }}</strong><div class="small text-muted-aa">{{ $i->subtitle }}</div></td>
<td>{{ ucfirst($i->position) }}</td><td>{!! aa_status_badge($i->is_active ? 'active' : 'inactive') !!}</td>
<td class="text-end"><a href="{{ route('admin.banners.edit', $i) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.banners.destroy', $i) }}" class="d-inline" onsubmit="return confirm('Delete banner?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-muted-aa">No banners yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $items->links() }}</div></div>
@endsection
