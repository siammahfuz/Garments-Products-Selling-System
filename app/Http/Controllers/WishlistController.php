<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(private CartService $cart) {}

    private function wishlist(): ?Wishlist
    {
        if (!auth()->check()) return null;
        return Wishlist::firstOrCreate(['user_id' => auth()->id()]);
    }

    public function index(): View
    {
        $products = $this->wishlist()?->products()->with('images')->get() ?? collect();
        $breadcrumb = [['label' => 'Home', 'url' => route('home')], ['label' => 'Wishlist']];
        return view('store.wishlist', compact('products', 'breadcrumb'));
    }

    public function toggle(Request $request): JsonResponse|RedirectResponse
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) return response()->json(['ok' => false, 'message' => 'Please log in to save items to your wishlist.', 'login_required' => true], 401);
            return redirect()->route('login')->with('error', 'Please log in to use your wishlist.');
        }
        $data = $request->validate(['product_id' => 'required|exists:products,id']);
        $wishlist = $this->wishlist();
        $existing = WishlistItem::where('wishlist_id', $wishlist->id)->where('product_id', $data['product_id'])->first();
        if ($existing) {
            $existing->delete();
            $msg = 'Removed from wishlist.'; $active = false;
        } else {
            WishlistItem::create(['wishlist_id' => $wishlist->id, 'product_id' => $data['product_id']]);
            $msg = 'Added to wishlist.'; $active = true;
        }
        if ($request->expectsJson()) return response()->json(['ok' => true, 'message' => $msg, 'active' => $active]);
        return back()->with('success', $msg);
    }

    public function moveToCart(Request $request, Product $product): RedirectResponse
    {
        $variant = $product->activeVariants()->where('stock_quantity', '>', 0)->first();
        if (!$variant) return back()->with('error', 'This product is currently out of stock.');
        $res = $this->cart->add($product, $variant, 1);
        if ($res['ok']) {
            WishlistItem::where('wishlist_id', $this->wishlist()?->id)->where('product_id', $product->id)->delete();
        }
        return redirect()->route('cart')->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
