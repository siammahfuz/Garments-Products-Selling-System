<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $revenue = Order::whereNotIn('status', ['cancelled', 'returned', 'refunded'])->sum('total');
        $stats = [
            'revenue' => $revenue,
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'products' => Product::count(),
            'low_stock' => ProductVariant::where('is_active', true)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
            'out_of_stock' => ProductVariant::where('is_active', true)->where('stock_quantity', 0)->count(),
        ];
        $monthly = Order::whereNotIn('status', ['cancelled', 'returned', 'refunded'])
            ->get(['created_at', 'total'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'))
            ->map(fn ($group, $key) => [
                'label' => \Carbon\Carbon::createFromFormat('Y-m', $key)->format('M Y'),
                'total' => (float) $group->sum('total'), 'orders' => $group->count(),
            ])
            ->sortKeys()->values();
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as count'))->groupBy('status')->pluck('count', 'status');
        $bestSellers = Product::active()->orderByDesc('sold_count')->take(6)->get();
        $lowStockVariants = ProductVariant::with('product', 'sizeValue', 'colorValue')
            ->where('is_active', true)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')->take(8)->get();
        $recentOrders = Order::with('user')->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats', 'monthly', 'statusCounts', 'bestSellers', 'lowStockVariants', 'recentOrders'));
    }

    public function profile(): View { return view('admin.profile', ['user' => auth()->user()]); }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
        ]);
        $user->update($data);
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }
        aa_log('admin_profile_updated', 'Admin profile updated', User::class, $user->id);
        return back()->with('success', 'Profile updated.');
    }
}
