<?php

namespace App\Http\Controllers;

use App\Mail\StoreNotification;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function loginForm(): View { return view('store.auth.login'); }
    public function registerForm(): View { return view('store.auth.register'); }
    public function forgotForm(): View { return view('store.auth.forgot'); }
    public function resetForm(Request $request, string $token): View
    {
        return view('store.auth.reset', ['token' => $token, 'email' => $request->query('email', '')]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'is_active' => true], $request->boolean('remember'))) {
            return back()->withInput()->with('error', 'Invalid credentials or inactive account.');
        }
        $request->session()->regenerate();
        aa_log('customer_login', 'Customer logged in');
        return redirect()->intended(route('account.dashboard'))->with('success', 'Welcome back, ' . auth()->user()->name . '!');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30', 'password' => 'required|string|min:8|confirmed',
        ]);
        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']), 'role' => 'customer',
        ]);
        try {
            Mail::to($user->email)->send(new StoreNotification('Welcome to ' . aa_setting('store_name'), 'emails.generic', [
                'body' => 'Hello ' . $user->name . ', your account has been created successfully.',
            ]));
        } catch (\Throwable $e) { \Log::warning('Registration email failed: ' . $e->getMessage()); }
        Auth::login($user);
        aa_log('customer_registered', 'New customer registered', User::class, $user->id);
        return redirect()->route('account.dashboard')->with('success', 'Account created successfully. Welcome!');
    }

    public function forgot(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));
        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'We have emailed your password reset link (check logs if SMTP is not configured).')
            : back()->withInput()->with('error', __($status));
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required', 'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password reset successfully. Please sign in.')
            : back()->withInput()->with('error', __($status));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
}
