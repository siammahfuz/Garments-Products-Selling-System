<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [route('home'), route('products'), route('categories'), route('new-arrivals'),
            route('best-sellers'), route('featured-products'), route('about'), route('contact'),
            route('faq'), route('shipping.policy'), route('return.policy'), route('privacy.policy'),
            route('terms'), route('blog')];
        foreach (Category::active()->pluck('slug') as $slug) $urls[] = route('category.show', $slug);
        foreach (Product::active()->pluck('slug') as $slug) $urls[] = route('product.show', $slug);
        foreach (Page::where('is_active', true)->pluck('slug') as $slug) $urls[] = route('page.show', $slug);
        foreach (BlogPost::where('status', 'published')->pluck('slug') as $slug) $urls[] = route('blog.show', $slug);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (array_unique($urls) as $url) {
            $xml .= "  <url><loc>" . htmlspecialchars($url, ENT_XML1) . '</loc><lastmod>' . now()->toDateString() . "</lastmod></url>\n";
        }
        $xml .= '</urlset>';
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $txt = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /account\nDisallow: /cart\nDisallow: /checkout\n\nSitemap: " . route('sitemap');
        return response($txt, 200)->header('Content-Type', 'text/plain');
    }
}
