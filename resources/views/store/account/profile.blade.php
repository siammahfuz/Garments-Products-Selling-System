@extends('layouts.store')
@section('title', 'My Profile | ' . aa_setting('store_name'))
@section('content')
<div class="container py-4">
    <div class="eyebrow mb-1">My Account</div><h1 class="section-title mb-4">My Profile</h1>
    <div class="row g-4">
        <div class="col-lg-3">@include('store.account.partials.nav')</div>
        <div class="col-lg-9">
            <div class="admin-card p-4 mb-4">
                <h5 class="font-display mb-3" style="font-size:22px;">Personal Information</h5>
                <form method="POST" action="{{ route('account.profile.update') }}">@csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Full Name</label><input name="name" required value="{{ old('name', $user->name) }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email', $user->email) }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
                        <div class="col-12"><button class="btn btn-aa btn-sm-aa">Save Changes</button></div>
                    </div>
                </form>
            </div>
            <div class="admin-card p-4">
                <h5 class="font-display mb-3" style="font-size:22px;">Change Password</h5>
                <form method="POST" action="{{ route('account.password.update') }}">@csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Current Password</label><input type="password" name="current_password" required class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">New Password</label><input type="password" name="password" required minlength="8" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Confirm New Password</label><input type="password" name="password_confirmation" required class="form-control"></div>
                        <div class="col-12"><button class="btn btn-aa-outline btn-sm-aa">Update Password</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
