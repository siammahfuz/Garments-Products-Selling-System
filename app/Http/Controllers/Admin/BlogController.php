<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(): View
    {
        $items = BlogPost::latest()->paginate(20);
        return view('admin.content.blog-index', compact('items'));
    }

    public function create(): View { return view('admin.content.blog-form', ['item' => null]); }
    public function edit(BlogPost $blogPost): View { return view('admin.content.blog-form', ['item' => $blogPost]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        if ($request->hasFile('image_file')) $data['image_path'] = $this->upload($request);
        BlogPost::create($data);
        return redirect()->route('admin.blog-posts.index')->with('success', 'Post published.');
    }

    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $data = $this->validateData($request, $blogPost->id);
        $data['published_at'] = $data['status'] === 'published' ? ($blogPost->published_at ?? now()) : null;
        if ($request->hasFile('image_file')) $data['image_path'] = $this->upload($request);
        $blogPost->update($data);
        return redirect()->route('admin.blog-posts.index')->with('success', 'Post updated.');
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        $blogPost->delete();
        return back()->with('success', 'Post deleted.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:191', 'slug' => 'nullable|string|max:191|unique:blog_posts,slug,' . $id,
            'category' => 'nullable|string|max:80', 'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string', 'image_path' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'status' => 'required|in:published,draft',
        ]);
    }

    private function upload(Request $request): string
    {
        $dir = public_path('uploads/blog');
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $file = $request->file('image_file');
        $name = 'blog-' . Str::random(12) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);
        return '/uploads/blog/' . $name;
    }
}
