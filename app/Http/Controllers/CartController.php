<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): View
    {
        $summary = $this->cart->summary();
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => 'Shopping Cart']];
        return view('store.cart', compact('summary', 'breadcrumb'));
    }

    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1|max:20',
        ]);
        $product = Product::active()->findOrFail($data['product_id']);
        $variant = ProductVariant::findOrFail($data['variant_id']);
        $result = $this->cart->add($product, $variant, (int) ($data['quantity'] ?? 1));

        if ($request->expectsJson()) {
            return response()->json(array_merge($result, ['count' => $this->cart->count()]));
        }
        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function update(Request $request, int $item): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['quantity' => 'required|integer|min:0|max:50']);
        $result = $this->cart->update($item, (int) $data['quantity']);
        if ($request->expectsJson()) return response()->json(array_merge($result, ['count' => $this->cart->count()]));
        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function remove(Request $request, int $item): JsonResponse|RedirectResponse
    {
        $result = $this->cart->remove($item);
        if ($request->expectsJson()) return response()->json(array_merge($result, ['count' => $this->cart->count()]));
        return back()->with('success', $result['message']);
    }

    public function applyCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['code' => 'required|string|max:50']);
        $result = $this->cart->setCoupon($data['code']);
        if ($request->expectsJson()) return response()->json($result);
        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $result = $this->cart->setCoupon(null);
        if ($request->expectsJson()) return response()->json($result);
        return back()->with('success', $result['message']);
    }
}
