<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(): View
    {
        $items = Page::latest()->paginate(20);
        return view('admin.content.pages-index', compact('items'));
    }

    public function create(): View { return view('admin.content.pages-form', ['item' => null]); }
    public function edit(Page $page): View { return view('admin.content.pages-form', ['item' => $page]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        Page::create($data);
        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validateData($request, $page->id);
        $page->update($data);
        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();
        return back()->with('success', 'Page deleted.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:pages,slug,' . $id,
            'content' => 'nullable|string', 'meta_title' => 'nullable|string|max:191',
            'meta_description' => 'nullable|string|max:500', 'is_active' => 'sometimes|boolean',
        ]);
    }
}
