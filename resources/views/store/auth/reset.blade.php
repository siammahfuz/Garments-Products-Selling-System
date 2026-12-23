@extends('layouts.store')
@section('title', 'Reset Password | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5" style="max-width:440px;">
    <div class="text-center mb-4"><div class="eyebrow mb-2">Account Recovery</div><h1 class="section-title">Reset Password</h1></div>
    <div class="admin-card p-4">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email', $email) }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="password" required minlength="8" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" required class="form-control"></div>
            <button class="btn btn-aa w-100">Reset Password</button>
        </form>
    </div>
</div>
@endsection
