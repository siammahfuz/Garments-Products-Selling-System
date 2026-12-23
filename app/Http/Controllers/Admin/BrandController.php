<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(): View
    {
        $brands = Brand::withCount('products')->paginate(20);
        return view('admin.brands.index', compact('brands'));
    }

    public function create(): View { return view('admin.brands.form', ['brand' => null]); }
    public function edit(Brand $brand): View { return view('admin.brands.form', compact('brand')); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:brands,slug',
            'description' => 'nullable|string', 'is_active' => 'sometimes|boolean',
        ]);
        Brand::create($data);
        return redirect()->route('admin.brands.index')->with('success', 'Brand created.');
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:brands,slug,' . $brand->id,
            'description' => 'nullable|string', 'is_active' => 'sometimes|boolean',
        ]);
        $brand->update($data);
        return redirect()->route('admin.brands.index')->with('success', 'Brand updated.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();
        return back()->with('success', 'Brand deleted.');
    }
}
