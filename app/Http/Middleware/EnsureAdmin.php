<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login')->with('error', 'Please sign in to access the admin panel.');
        }
        $user = auth()->user();
        if (!$user->isAdmin() || !$user->is_active) {
            abort(403, 'You are not authorized to access the admin panel.');
        }
        return $next($request);
    }
}
