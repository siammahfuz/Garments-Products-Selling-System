<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::where('position', 'hero')->where('is_active', true)->orderBy('sort_order')->get();
        $promos = Banner::where('position', 'promo')->where('is_active', true)->orderBy('sort_order')->get();
        $featured = Product::active()->where('is_featured', true)->with('images', 'category')->latest()->take(8)->get();
        $newArrivals = Product::active()->where('is_new_arrival', true)->with('images', 'category')->latest()->take(8)->get();
        $bestSellers = Product::active()->where('is_best_seller', true)->with('images', 'category')->orderByDesc('sold_count')->take(4)->get();
        $categories = Category::active()->parents()->with('children')->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_active', true)->get();
        $posts = BlogPost::where('status', 'published')->orderByDesc('published_at')->take(3)->get();

        return view('store.home', compact('banners', 'promos', 'featured', 'newArrivals', 'bestSellers', 'categories', 'testimonials', 'posts'));
    }
}
