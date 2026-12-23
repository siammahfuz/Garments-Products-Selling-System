<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with('parent')->withCount('products')->orderBy('sort_order')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => null, 'parents' => Category::parents()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:categories,slug',
            'parent_id' => 'nullable|exists:categories,id', 'gender' => 'required|in:men,women,kids,all',
            'description' => 'nullable|string', 'sort_order' => 'nullable|integer', 'is_active' => 'sometimes|boolean',
        ]);
        Category::create($data);
        aa_log('category_created', 'Created category ' . $data['name']);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category, 'parents' => Category::parents()->where('id', '!=', $category->id)->get()]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id', 'gender' => 'required|in:men,women,kids,all',
            'description' => 'nullable|string', 'sort_order' => 'nullable|integer', 'is_active' => 'sometimes|boolean',
        ]);
        $category->update($data);
        aa_log('category_updated', 'Updated category ' . $category->name);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) return back()->with('error', 'Cannot delete a category with products. Reassign products first.');
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
