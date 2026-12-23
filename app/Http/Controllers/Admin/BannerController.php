<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('position')->orderBy('sort_order')->paginate(20);
        return view('admin.content.banners-index', ['items' => $banners, 'entity' => 'banners', 'title' => 'Banners & Sliders']);
    }

    public function create(): View { return view('admin.content.banners-form', ['item' => null]); }
    public function edit(Banner $banner): View { return view('admin.content.banners-form', ['item' => $banner]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image_file')) $data['image_path'] = $this->upload($request);
        Banner::create($data);
        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image_file')) $data['image_path'] = $this->upload($request);
        $banner->update($data);
        return redirect()->route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        return back()->with('success', 'Banner deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:191', 'subtitle' => 'nullable|string|max:300',
            'eyebrow' => 'nullable|string|max:100', 'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255', 'image_path' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'position' => 'required|in:hero,promo', 'sort_order' => 'nullable|integer', 'is_active' => 'sometimes|boolean',
        ]);
    }

    private function upload(Request $request): string
    {
        $dir = public_path('uploads/banners');
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $file = $request->file('image_file');
        $name = 'banner-' . Str::random(12) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);
        return '/uploads/banners/' . $name;
    }
}
