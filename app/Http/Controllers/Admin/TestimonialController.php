<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $items = Testimonial::latest()->paginate(20);
        return view('admin.content.testimonials-index', compact('items'));
    }

    public function create(): View { return view('admin.content.testimonials-form', ['item' => null]); }
    public function edit(Testimonial $testimonial): View { return view('admin.content.testimonials-form', ['item' => $testimonial]); }

    public function store(Request $request): RedirectResponse
    {
        Testimonial::create($this->validateData($request));
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added.');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->validateData($request));
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:120', 'role' => 'nullable|string|max:120',
            'content' => 'required|string|max:1000', 'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'sometimes|boolean',
        ]);
    }
}
