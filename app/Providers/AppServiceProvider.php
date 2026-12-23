<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Helpers/aa.php');
    }

    public function boot(): void
    {
        // Compatible with MySQL configurations using 767/1000-byte index prefixes (WAMP & cPanel)
        Builder::defaultStringLength(191);

        if (config('app.env') === 'production' && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.store', function ($view) {
            $view->with([
                'navCategories' => Category::active()->parents()->with('children')->orderBy('sort_order')->get(),
                'cartCount' => app(CartService::class)->count(),
                'wishlistCount' => auth()->check()
                    ? (auth()->user()->wishlist?->products()->count() ?? 0) : 0,
            ]);
        });
    }
}
