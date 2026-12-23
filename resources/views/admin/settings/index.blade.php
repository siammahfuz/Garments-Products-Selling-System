@extends('layouts.admin')
@section('title', 'Store Settings')
@section('page-title', 'Store Settings')
@section('content')
<div class="eyebrow mb-1">Configuration</div><h1 class="section-title mb-4">Store Settings</h1>
<form method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PATCH')
<div class="row g-4">
@foreach($settings as $group => $items)
    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h5 class="font-display mb-3" style="font-size:21px;">{{ ucwords(str_replace('_',' ',$group)) }}</h5>
            @foreach($items as $s)
            <div class="mb-3">
                <label class="form-label">{{ $s->label }}</label>
                @if($s->type === 'boolean')
                    <select name="settings[{{ $s->key }}]" class="form-select form-select-sm">
                        <option value="0" {{ !$s->value ? 'selected' : '' }}>Disabled / No</option>
                        <option value="1" {{ $s->value ? 'selected' : '' }}>Enabled / Yes</option>
                    </select>
                @elseif($s->type === 'textarea')
                    <textarea name="settings[{{ $s->key }}]" rows="3" class="form-control form-control-sm">{{ $s->value }}</textarea>
                @else
                    <input name="settings[{{ $s->key }}]" value="{{ $s->value }}" class="form-control form-control-sm">
                @endif
                <div class="form-text small" style="font-size:10px;">Key: <code>{{ $s->key }}</code></div>
            </div>
            @endforeach
        </div>
    </div>
@endforeach
</div>
<div class="mt-4"><button class="btn btn-aa btn-sm-aa">Save All Settings</button></div>
</form>
@endsection
