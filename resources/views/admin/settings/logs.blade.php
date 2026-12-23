@extends('layouts.admin')
@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')
@section('content')
<div class="eyebrow mb-1">Configuration</div><h1 class="section-title mb-4">Activity Logs</h1>
<div class="admin-card p-3"><div class="table-responsive"><table class="table table-aa mb-0">
<thead><tr><th>Date</th><th>Event</th><th>Description</th><th>User</th><th>IP</th></tr></thead><tbody>
@forelse($logs as $log)
<tr><td class="text-nowrap small">{{ $log->created_at->format('d M Y, h:i A') }}</td><td><code>{{ $log->action }}</code></td>
<td>{{ $log->description }}</td><td>{{ $log->user?->name ?? 'System / Guest' }}</td><td class="small text-muted-aa">{{ $log->ip_address }}</td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-muted-aa">No activity logged yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $logs->links() }}</div></div>
@endsection
