<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ReturnRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function dashboard(): View
    {
        $user = auth()->user();
        $orders = $user->orders()->latest()->take(5)->get();
        $stats = [
            'total_orders' => $user->orders()->count(),
            'delivered' => $user->orders()->where('status', 'delivered')->count(),
            'pending' => $user->orders()->whereIn('status', ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'out_for_delivery'])->count(),
            'total_spent' => $user->orders()->whereNotIn('status', ['cancelled', 'returned', 'refunded'])->sum('total'),
            'wishlist' => $user->wishlist?->products()->count() ?? 0,
        ];
        return view('store.account.dashboard', compact('user', 'orders', 'stats'));
    }

    public function orders(): View
    {
        $orders = auth()->user()->orders()->with('items')->latest()->paginate(10);
        return view('store.account.orders', compact('orders'));
    }

    public function orderDetail(Order $order): View
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
        $order->load(['items', 'payment', 'shipment', 'returnRequests', 'refunds']);
        $reviewableProducts = $order->items->filter(function ($item) {
            return $item->product_id && !ProductReview::where('product_id', $item->product_id)
                ->where('user_id', auth()->id())->exists();
        })->unique('product_id');
        return view('store.account.order-detail', compact('order', 'reviewableProducts'));
    }

    public function invoice(Order $order): View
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
        $order->load('items', 'payment');
        return view('store.invoice', compact('order'));
    }

    public function requestReturn(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless($order->status === 'delivered', 403, 'Only delivered orders can be returned.');
        $data = $request->validate([
            'reason' => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
        ]);
        ReturnRequest::create([
            'order_id' => $order->id, 'user_id' => auth()->id(), 'reason' => $data['reason'],
            'description' => $data['description'] ?? null, 'requested_amount' => $order->total,
        ]);
        return back()->with('success', 'Return request submitted. Our team will review it shortly.');
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:120',
            'comment' => 'required|string|min:10|max:1500',
        ]);
        $product = Product::active()->findOrFail($data['product_id']);
        $purchased = \App\Models\OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn ($o) => $o->where('user_id', auth()->id())->whereIn('status', ['confirmed', 'processing', 'packed', 'shipped', 'out_for_delivery', 'delivered']))
            ->exists();
        if (!$purchased) return back()->with('error', 'Only customers who purchased this product can submit a verified review.');

        $existing = ProductReview::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
        if ($existing) return back()->with('error', 'You have already submitted a review for this product.');

        ProductReview::create([
            'product_id' => $product->id, 'user_id' => auth()->id(),
            'rating' => $data['rating'], 'title' => $data['title'] ?? null, 'comment' => $data['comment'],
            'is_verified_purchase' => true, 'status' => 'pending',
        ]);
        return back()->with('success', 'Thank you! Your review has been submitted for moderation.');
    }

    public function profile(): View { return view('store.account.profile', ['user' => auth()->user()]); }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:30',
        ]);
        auth()->user()->update($data);
        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);
        if (!Hash::check($data['current_password'], auth()->user()->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }
        auth()->user()->update(['password' => Hash::make($data['password'])]);
        return back()->with('success', 'Password changed successfully.');
    }

    public function addresses(): View
    {
        $addresses = auth()->user()->addresses()->latest()->get();
        return view('store.account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate($this->addressRules()) + ['user_id' => auth()->id()];
        if (!empty($data['is_default_shipping'])) auth()->user()->addresses()->update(['is_default_shipping' => false]);
        if (!empty($data['is_default_billing'])) auth()->user()->addresses()->update(['is_default_billing' => false]);
        Address::create($data);
        return back()->with('success', 'Address saved.');
    }

    public function updateAddress(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 403);
        $data = $request->validate($this->addressRules());
        if (!empty($data['is_default_shipping'])) auth()->user()->addresses()->update(['is_default_shipping' => false]);
        if (!empty($data['is_default_billing'])) auth()->user()->addresses()->update(['is_default_billing' => false]);
        $address->update($data);
        return back()->with('success', 'Address updated.');
    }

    public function deleteAddress(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 403);
        $address->delete();
        return back()->with('success', 'Address removed.');
    }

    public function setDefaultAddress(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 403);
        auth()->user()->addresses()->update(['is_default_shipping' => false, 'is_default_billing' => false]);
        $address->update(['is_default_shipping' => true, 'is_default_billing' => true]);
        return back()->with('success', 'Default address updated.');
    }

    private function addressRules(): array
    {
        return [
            'label' => 'required|string|max:50', 'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30', 'address_line_1' => 'required|string|max:300',
            'address_line_2' => 'nullable|string|max:300', 'city' => 'required|string|max:80',
            'district' => 'required|string|max:80', 'postal_code' => 'nullable|string|max:20',
            'is_default_shipping' => 'sometimes|boolean', 'is_default_billing' => 'sometimes|boolean',
        ];
    }
}
