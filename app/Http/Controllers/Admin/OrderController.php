<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function index(Request $request): View
    {
        $q = Order::with('user')->latest();
        if ($request->filled('q')) {
            $s = $request->q;
            $q->where(fn ($sub) => $sub->where('order_number', 'like', "%{$s}%")
                ->orWhere('shipping_name', 'like', "%{$s}%")->orWhere('shipping_phone', 'like', "%{$s}%")
                ->orWhere('shipping_email', 'like', "%{$s}%"));
        }
        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('payment_status')) $q->where('payment_status', $request->payment_status);
        $orders = $q->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'user', 'payment', 'payments', 'shipment', 'shipments', 'returnRequests', 'refunds']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => 'required|in:' . implode(',', Order::STATUSES)]);
        try {
            $this->orders->updateStatus($order, $data['status']);
            return back()->with('success', 'Order status updated to ' . str_replace('_', ' ', $data['status']) . '.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function invoice(Order $order): View
    {
        $order->load('items', 'payment');
        return view('store.invoice', compact('order'));
    }
}
