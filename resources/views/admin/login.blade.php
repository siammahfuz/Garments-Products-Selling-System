<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Sign In | {{ aa_setting('store_name') }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>body { background: var(--aa-ink); min-height: 100vh; display: flex; align-items: center; justify-content: center; }</style>
</head><body>
<div class="container" style="max-width:420px;">
    <div class="bg-white p-4 p-md-5 border" style="border-color:var(--aa-line);">
        <div class="text-center mb-4">
            <div class="brand-logo">{{ aa_setting('store_name', 'Aurelia Atelier') }}<small>ADMIN CONSOLE</small></div>
            <div class="eyebrow mt-3"></div>
        </div>
        @if(session('error')) <div class="alert alert-danger py-2 small">{{ session('error') }}</div> @endif
        @if(session('success')) <div class="alert alert-success py-2 small">{{ session('success') }}</div> @endif
        <form method="POST" action="{{ route('admin.login.submit') }}">@csrf
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" required value="{{ old('email') }}" class="form-control" placeholder="admin@aurelia-atelier.local"></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" required class="form-control"></div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label small" for="remember">Remember me</label></div>
            <button class="btn btn-aa w-100">Sign In to Admin</button>
        </form>
        <div class="text-center mt-4"><a href="{{ route('home') }}" class="small text-muted-aa">← Back to Storefront</a></div>
        <div class="border-top border-line pt-3 mt-3 small text-muted-aa">Demo: <code>admin@aurelia-atelier.local</code> / <code>Admin@123</code></div>
    </div>
</div>
</body></html>
