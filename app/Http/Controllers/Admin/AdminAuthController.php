<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        if (auth()->check() && auth()->user()->isAdmin()) return redirect()->route('admin.dashboard');
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'is_active' => true], $request->boolean('remember'))) {
            return back()->withInput()->with('error', 'Invalid admin credentials.');
        }
        if (!auth()->user()->isAdmin()) {
            Auth::logout();
            return back()->with('error', 'This account does not have admin access.');
        }
        $request->session()->regenerate();
        aa_log('admin_login', 'Admin signed in');
        return redirect()->route('admin.dashboard')->with('success', 'Welcome to the admin dashboard.');
    }

    public function logout(Request $request): RedirectResponse
    {
        aa_log('admin_logout', 'Admin signed out');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Signed out.');
    }
}
