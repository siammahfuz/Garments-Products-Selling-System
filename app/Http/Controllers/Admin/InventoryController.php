<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $q = ProductVariant::with(['product', 'sizeValue', 'colorValue'])->where('is_active', true);
        if ($request->filled('q')) {
            $s = $request->q;
            $q->where(fn ($sub) => $sub->where('sku', 'like', "%{$s}%")->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$s}%")));
        }
        if ($request->input('stock') === 'low') $q->whereColumn('stock_quantity', '<=', 'low_stock_threshold');
        if ($request->input('stock') === 'out') $q->where('stock_quantity', 0);
        $variants = $q->orderBy('stock_quantity')->paginate(20)->withQueryString();
        $movements = InventoryMovement::with('variant.product', 'user')->latest()->take(15)->get();
        return view('admin.inventory.index', compact('variants', 'movements'));
    }

    public function updateStock(Request $request, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validate([
            'stock_quantity' => 'required|integer|min:0|max:100000',
            'low_stock_threshold' => 'nullable|integer|min:0|max:1000',
            'note' => 'nullable|string|max:255',
        ]);
        DB::transaction(function () use ($request, $variant, $data) {
            $old = $variant->stock_quantity;
            $variant->update([
                'stock_quantity' => (int) $data['stock_quantity'],
                'low_stock_threshold' => (int) ($data['low_stock_threshold'] ?? $variant->low_stock_threshold),
            ]);
            $diff = (int) $data['stock_quantity'] - $old;
            if ($diff !== 0) {
                InventoryMovement::create([
                    'product_variant_id' => $variant->id, 'type' => 'adjustment',
                    'quantity' => $diff, 'balance_after' => $variant->stock_quantity,
                    'note' => $data['note'] ?? 'Admin stock adjustment', 'user_id' => auth()->id(),
                ]);
            }
        });
        aa_log('inventory_updated', 'Stock adjusted for ' . $variant->sku . ' to ' . $data['stock_quantity'], ProductVariant::class, $variant->id);
        return back()->with('success', 'Inventory updated.');
    }
}
