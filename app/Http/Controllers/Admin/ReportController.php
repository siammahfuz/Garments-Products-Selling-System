<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->input('from', now()->subDays(30)->toDateString());
        $to = $request->input('to', now()->toDateString());
        $dateRange = [now()->parse($from)->startOfDay(), now()->parse($to)->endOfDay()];

        $orders = Order::whereBetween('created_at', $dateRange);
        $summary = [
            'orders' => (clone $orders)->count(),
            'revenue' => (clone $orders)->whereNotIn('status', ['cancelled', 'returned', 'refunded'])->sum('total'),
            'units' => OrderItem::whereHas('order', fn ($o) => $o->whereBetween('created_at', $dateRange)
                ->whereNotIn('status', ['cancelled', 'returned', 'refunded']))->sum('quantity'),
            'avg_order' => (clone $orders)->whereNotIn('status', ['cancelled', 'returned', 'refunded'])->avg('total') ?? 0,
        ];
        $byStatus = (clone $orders)->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))->groupBy('status')->get();
        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as units'), DB::raw('SUM(line_total) as revenue'))
            ->whereHas('order', fn ($o) => $o->whereBetween('created_at', $dateRange)->whereNotIn('status', ['cancelled', 'returned', 'refunded']))
            ->groupBy('product_name')->orderByDesc('units')->take(10)->get();
        $byCategory = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereBetween('orders.created_at', $dateRange)
            ->whereNotIn('orders.status', ['cancelled', 'returned', 'refunded'])
            ->select('categories.name', DB::raw('SUM(order_items.quantity) as units'), DB::raw('SUM(order_items.line_total) as revenue'))
            ->groupBy('categories.id', 'categories.name')->orderByDesc('revenue')->get();
        $inventory = ProductVariant::with('product', 'sizeValue', 'colorValue')
            ->where('is_active', true)->orderBy('stock_quantity')->take(15)->get();
        $customerTotals = User::where('role', 'customer')->withCount('orders')
            ->withSum(['orders as total_spent' => fn ($o) => $o->whereNotIn('status', ['cancelled', 'returned', 'refunded'])], 'total')
            ->orderByDesc('total_spent')->take(10)->get();

        return view('admin.reports.index', compact('from', 'to', 'summary', 'byStatus', 'topProducts', 'byCategory', 'inventory', 'customerTotals'));
    }
}
