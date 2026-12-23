@extends('layouts.admin')
@section('title', 'My Profile')
@section('page-title', 'Admin Profile')
@section('content')
<div class="row"><div class="col-lg-6">
    <div class="admin-card p-4">
        <h5 class="font-display mb-3" style="font-size:22px;">Profile & Password</h5>
        <form method="POST" action="{{ route('admin.profile.update') }}">@csrf @method('PATCH')
            <div class="mb-3"><label class="form-label">Name</label><input name="name" required value="{{ old('name', $user->name) }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email', $user->email) }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
            <hr>
            <div class="mb-3"><label class="form-label">New Password (leave blank to keep)</label><input type="password" name="password" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
            <button class="btn btn-aa btn-sm-aa">Save Changes</button>
        </form>
    </div>
</div></div>
@endsection
