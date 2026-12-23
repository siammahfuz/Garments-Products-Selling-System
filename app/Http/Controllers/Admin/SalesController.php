<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\RefundRecord;
use App\Models\ReturnRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function payments(Request $request): View
    {
        $q = Payment::with('order', 'verifier')->latest();
        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('method')) $q->where('method', $request->method);
        $payments = $q->paginate(15)->withQueryString();
        return view('admin.sales.payments', compact('payments'));
    }

    public function verifyPayment(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate(['status' => 'required|in:paid,failed,pending,awaiting_verification,refunded']);
        return DB::transaction(function () use ($payment, $data) {
            $payment->update([
                'status' => $data['status'],
                'verified_by' => auth()->id(),
                'verified_at' => $data['status'] === 'paid' ? now() : null,
            ]);
            if ($data['status'] === 'paid') {
                $payment->order()->update(['payment_status' => 'paid']);
                if ($payment->order->status === 'pending') $payment->order()->update(['status' => 'confirmed']);
            } elseif ($data['status'] === 'failed') {
                $payment->order()->update(['payment_status' => 'failed']);
            }
            aa_log('payment_verified', 'Payment for ' . $payment->order->order_number . ' marked ' . $data['status'], Payment::class, $payment->id);
            return back()->with('success', 'Payment status updated.');
        });
    }

    public function returns(): View
    {
        $returns = ReturnRequest::with('order', 'user')->latest()->paginate(15);
        return view('admin.sales.returns', compact('returns'));
    }

    public function updateReturn(Request $request, ReturnRequest $returnRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
            'admin_note' => 'nullable|string|max:1000',
        ]);
        $returnRequest->update($data + ['admin_note' => $data['admin_note'] ?? null]);
        if ($data['status'] === 'approved' && in_array($returnRequest->order->status, ['delivered'], true)) {
            $returnRequest->order->update(['status' => 'returned']);
        }
        aa_log('return_updated', 'Return #' . $returnRequest->id . ' → ' . $data['status']);
        return back()->with('success', 'Return request updated.');
    }

    public function refunds(): View
    {
        $refunds = RefundRecord::with('order', 'returnRequest', 'processor')->latest()->paginate(15);
        $orders = Order::whereIn('status', ['delivered', 'returned', 'refunded'])->latest()->take(100)->get();
        return view('admin.sales.refunds', compact('refunds', 'orders'));
    }

    public function storeRefund(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'return_request_id' => 'nullable|exists:return_requests,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:100',
            'status' => 'required|in:pending,processed,failed',
            'reference' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:500',
        ]);
        $refund = RefundRecord::create($data + ['processed_by' => auth()->id()]);
        if ($data['status'] === 'processed') {
            $refund->order->update(['status' => 'refunded', 'payment_status' => 'refunded']);
            $refund->order->payment?->update(['status' => 'refunded']);
        }
        aa_log('refund_recorded', 'Refund of ' . $data['amount'] . ' for order ' . $refund->order->order_number);
        return back()->with('success', 'Refund recorded.');
    }
}
