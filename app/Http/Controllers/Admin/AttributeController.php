<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    public function index(): View
    {
        $attributes = Attribute::with('values')->orderBy('type')->paginate(20);
        return view('admin.attributes.index', compact('attributes'));
    }

    public function create(): View { return view('admin.attributes.form', ['attribute' => null]); }
    public function edit(Attribute $attribute): View { return view('admin.attributes.form', compact('attribute')); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:attributes,slug',
            'type' => 'required|in:size,color,material,fabric,pattern,fit,gender,custom',
            'is_filterable' => 'sometimes|boolean', 'is_active' => 'sometimes|boolean',
        ]);
        Attribute::create($data);
        return redirect()->route('admin.attributes.index')->with('success', 'Attribute created. Add values to use it.');
    }

    public function update(Request $request, Attribute $attribute): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:attributes,slug,' . $attribute->id,
            'type' => 'required|in:size,color,material,fabric,pattern,fit,gender,custom',
            'is_filterable' => 'sometimes|boolean', 'is_active' => 'sometimes|boolean',
        ]);
        $attribute->update($data);
        return redirect()->route('admin.attributes.index')->with('success', 'Attribute updated.');
    }

    public function destroy(Attribute $attribute): RedirectResponse
    {
        if ($attribute->values()->whereHas('productVariants')->exists()) {
            // keep data integrity: only deactivate
            $attribute->update(['is_active' => false]);
            return back()->with('success', 'Attribute deactivated (in use by products).');
        }
        $attribute->delete();
        return back()->with('success', 'Attribute deleted.');
    }

    public function storeValue(Request $request, Attribute $attribute): RedirectResponse
    {
        $data = $request->validate([
            'value' => 'required|string|max:100|unique:attribute_values,value,NULL,id,attribute_id,' . $attribute->id,
            'label' => 'nullable|string|max:100', 'hex_code' => 'nullable|string|max:20', 'sort_order' => 'nullable|integer',
        ]);
        $attribute->values()->create($data + ['is_active' => true]);
        return back()->with('success', 'Attribute value added.');
    }

    public function updateValue(Request $request, AttributeValue $value): RedirectResponse
    {
        $data = $request->validate([
            'value' => 'required|string|max:100',
            'label' => 'nullable|string|max:100', 'hex_code' => 'nullable|string|max:20',
            'sort_order' => 'nullable|integer', 'is_active' => 'sometimes|boolean',
        ]);
        $value->update($data);
        return back()->with('success', 'Value updated.');
    }

    public function destroyValue(AttributeValue $value): RedirectResponse
    {
        if ($value->sizeVariants()->exists() || $value->colorVariants()->exists() || \App\Models\ProductAttribute::where('attribute_value_id', $value->id)->exists()) {
            $value->update(['is_active' => false]);
            return back()->with('success', 'Value deactivated (in use by products).');
        }
        $value->delete();
        return back()->with('success', 'Value deleted.');
    }
}
