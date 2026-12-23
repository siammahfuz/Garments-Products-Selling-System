@extends('layouts.admin')
@section('title', 'Pages')
@section('page-title', 'Pages')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow mb-1">Storefront</div><h1 class="section-title mb-0">Content Pages</h1></div><a href="{{ route('admin.pages.create') }}" class="btn btn-aa btn-sm-aa"><i class="bi bi-plus-lg me-1"></i>New Page</a></div>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>Updated</th><th></th></tr></thead><tbody>
@forelse($items as $i)
<tr><td><strong>{{ $i->title }}</strong></td><td><code>{{ $i->slug }}</code></td><td>{!! aa_status_badge($i->is_active ? 'active' : 'inactive') !!}</td><td>{{ $i->updated_at->format('d M Y') }}</td>
<td class="text-end"><a href="{{ route('page.show', $i->slug) }}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
<a href="{{ route('admin.pages.edit', $i) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil"></i></a>
<form method="POST" action="{{ route('admin.pages.destroy', $i) }}" class="d-inline" onsubmit="return confirm('Delete page?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-muted-aa">No pages yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $items->links() }}</div></div>
@endsection
