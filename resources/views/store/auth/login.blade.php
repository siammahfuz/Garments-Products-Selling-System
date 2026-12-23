@extends('layouts.store')
@section('title', 'Sign In | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5" style="max-width:440px;">
    <div class="text-center mb-4"><div class="eyebrow mb-2">Welcome Back</div><h1 class="section-title">Sign In</h1></div>
    <div class="admin-card p-4">
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email') }}" class="form-control" autofocus></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" required class="form-control"></div>
            <div class="d-flex justify-content-between align-items-center mb-3 small">
                <label><input type="checkbox" name="remember" class="form-check-input me-1"> Remember me</label>
                <a href="{{ route('password.request') }}" class="text-accent">Forgot password?</a>
            </div>
            <button class="btn btn-aa w-100">Sign In</button>
        </form>
        <p class="text-center small text-muted-aa mt-3 mb-0">New here? <a href="{{ route('register') }}" class="text-accent fw-semibold">Create an account</a></p>
        <hr class="my-3">
        <div class="small text-muted-aa">Demo customer: <code>customer@example.com</code> / <code>Customer@123</code></div>
    </div>
</div>
@endsection
