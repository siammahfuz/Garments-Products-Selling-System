<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $q = User::where('role', 'customer');
        if ($request->filled('q')) {
            $s = $request->q;
            $q->where(fn ($sub) => $sub->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%"));
        }
        $customers = $q->withCount('orders')->latest()->paginate(15)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'customer', 404);
        $user->load('addresses');
        $orders = $user->orders()->with('items')->latest()->paginate(10);
        return view('admin.customers.show', compact('user', 'orders'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        abort_unless($user->role === 'customer', 404);
        $user->update(['is_active' => !$user->is_active]);
        aa_log('customer_status', 'Customer ' . $user->name . ' ' . ($user->is_active ? 'activated' : 'deactivated'), User::class, $user->id);
        return back()->with('success', 'Customer status updated.');
    }
}
