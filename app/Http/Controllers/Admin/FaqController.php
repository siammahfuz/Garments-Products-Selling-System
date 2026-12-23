<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(): View
    {
        $items = Faq::orderBy('sort_order')->paginate(20);
        return view('admin.content.faqs-index', compact('items'));
    }

    public function create(): View { return view('admin.content.faqs-form', ['item' => null]); }
    public function edit(Faq $faq): View { return view('admin.content.faqs-form', ['item' => $faq]); }

    public function store(Request $request): RedirectResponse
    {
        Faq::create($this->validateData($request));
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ added.');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validateData($request));
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();
        return back()->with('success', 'FAQ deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'category' => 'required|string|max:80', 'question' => 'required|string|max:300',
            'answer' => 'required|string', 'sort_order' => 'nullable|integer', 'is_active' => 'sometimes|boolean',
        ]);
    }
}
