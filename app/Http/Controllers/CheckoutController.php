<?php

namespace App\Http\Controllers;

use App\Mail\StoreNotification;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private OrderService $orders) {}

    public function index(): View|RedirectResponse
    {
        $summary = $this->cart->summary();
        if ($summary['items']->isEmpty()) return redirect()->route('cart')->with('error', 'Your cart is empty.');
        $user = auth()->user();
        $addresses = $user?->addresses()->orderByDesc('is_default_shipping')->get() ?? collect();
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => 'Cart', 'url' => route('cart')], ['label' => 'Checkout']];
        return view('store.checkout', compact('summary', 'user', 'addresses', 'breadcrumb'));
    }

    public function place(Request $request): RedirectResponse
    {
        $rules = [
            'shipping_name' => 'required|string|max:120',
            'shipping_email' => 'required|email|max:120',
            'shipping_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:80',
            'shipping_district' => 'required|string|max:80',
            'shipping_postal_code' => 'nullable|string|max:20',
            'shipping_instructions' => 'nullable|string|max:500',
            'billing_same_as_shipping' => 'sometimes|boolean',
            'payment_method' => 'required|in:cod,bkash,nagad,bank_transfer,gateway',
            'transaction_reference' => 'nullable|required_if:payment_method,bkash,nagad,bank_transfer|string|max:120',
            'sender_number' => 'nullable|string|max:30',
        ];
        if (!$request->boolean('billing_same_as_shipping', true)) {
            $rules += [
                'billing_name' => 'required|string|max:120', 'billing_email' => 'required|email|max:120',
                'billing_phone' => 'required|string|max:30', 'billing_address' => 'required|string|max:500',
                'billing_city' => 'required|string|max:80', 'billing_district' => 'required|string|max:80',
            ];
        }
        $data = $request->validate($rules);

        if ($data['payment_method'] === 'gateway' && !aa_setting('gateway_enabled', false)) {
            return back()->withInput()->with('error', 'Online payment gateway is not active. Please choose another payment method.');
        }
        if ($request->boolean('billing_same_as_shipping', true)) {
            $data['billing_name'] = $data['shipping_name'];
            $data['billing_email'] = $data['shipping_email'];
            $data['billing_phone'] = $data['shipping_phone'];
            $data['billing_address'] = $data['shipping_address'];
            $data['billing_city'] = $data['shipping_city'];
            $data['billing_district'] = $data['shipping_district'];
            $data['billing_postal_code'] = $data['shipping_postal_code'] ?? null;
        }

        try {
            $order = $this->orders->place($data);
            return redirect()->route('order.confirmation', $order->order_number)->with('success', 'Order placed successfully!');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            \Log::error('Checkout failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'We could not complete your order. Please review your cart and try again.');
        }
    }

    public function confirmation(Order $order): View
    {
        abort_unless($order->user_id === null || $order->user_id === auth()->id() || auth()->user()?->isAdmin(), 403);
        $order->load(['items', 'payment', 'shipment']);
        return view('store.confirmation', compact('order'));
    }

    public function trackForm(): View
    {
        return view('store.track-order');
    }

    public function track(Request $request): View
    {
        $data = $request->validate(['order_number' => 'required|string', 'email' => 'required|email']);
        $order = Order::where('order_number', $data['order_number'])->where('shipping_email', $data['email'])->with('items', 'shipment')->first();
        return view('store.track-order', compact('order'))->with($order ? [] : ['error' => 'No order matched that order number and email.']);
    }
}
