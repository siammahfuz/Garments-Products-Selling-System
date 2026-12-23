@extends('layouts.store')
@section('title', 'Forgot Password | ' . aa_setting('store_name'))
@section('content')
<div class="container py-5" style="max-width:440px;">
    <div class="text-center mb-4"><div class="eyebrow mb-2">Account Recovery</div><h1 class="section-title">Forgot Password</h1></div>
    <div class="admin-card p-4">
        <p class="small text-muted-aa">Enter your email address and we will send you a password reset link.</p>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email') }}" class="form-control"></div>
            <button class="btn btn-aa w-100">Send Reset Link</button>
        </form>
        <p class="text-center small mt-3 mb-0"><a href="{{ route('login') }}" class="text-accent">Back to Sign In</a></p>
    </div>
</div>
@endsection
