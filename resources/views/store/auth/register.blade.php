@extends('layouts.store')
@section('title', 'Create Account | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5" style="max-width:520px;">
    <div class="text-center mb-4"><div class="eyebrow mb-2">Join Aurelia</div><h1 class="section-title">Create Account</h1></div>
    <div class="admin-card p-4">
        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Full Name</label><input name="name" required value="{{ old('name') }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email') }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone') }}" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" required minlength="8" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" required class="form-control"></div>
            <button class="btn btn-aa w-100">Register</button>
        </form>
        <p class="text-center small text-muted-aa mt-3 mb-0">Already have an account? <a href="{{ route('login') }}" class="text-accent fw-semibold">Sign in</a></p>
    </div>
</div>
@endsection
