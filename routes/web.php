<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController as StoreCatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController as AccountController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// ---------------- STOREFRONT ----------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [StoreCatalogController::class, 'index'])->name('shop');
Route::get('/products', [StoreCatalogController::class, 'index'])->name('products');
Route::get('/collections/men', [StoreCatalogController::class, 'collection'])->defaults('gender', 'men')->name('collection.men');
Route::get('/collections/women', [StoreCatalogController::class, 'collection'])->defaults('gender', 'women')->name('collection.women');
Route::get('/collections/kids', [StoreCatalogController::class, 'collection'])->defaults('gender', 'kids')->name('collection.kids');
Route::get('/new-arrivals', [StoreCatalogController::class, 'index'])->defaults('preset', 'new')->name('new-arrivals');
Route::get('/best-sellers', [StoreCatalogController::class, 'index'])->defaults('preset', 'best')->name('best-sellers');
Route::get('/featured-products', [StoreCatalogController::class, 'index'])->defaults('preset', 'featured')->name('featured-products');
Route::get('/categories', [StoreCatalogController::class, 'categories'])->name('categories');
Route::get('/category/{category:slug}', [StoreCatalogController::class, 'category'])->name('category.show');
Route::get('/search', [StoreCatalogController::class, 'search'])->name('search');
Route::get('/products/{product:slug}', [StoreCatalogController::class, 'show'])->name('product.show');

// Cart & wishlist (guest + customer)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::post('/wishlist/{product}/move-to-cart', [WishlistController::class, 'moveToCart'])->name('wishlist.move');

// Checkout & order confirmation
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');
Route::get('/order-confirmation/{order:order_number}', [CheckoutController::class, 'confirmation'])->name('order.confirmation');
Route::get('/track-order', [CheckoutController::class, 'trackForm'])->name('track.order');
Route::post('/track-order', [CheckoutController::class, 'track'])->name('track.order.submit');

// Customer auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/forgot-password', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer dashboard
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{order:order_number}', [AccountController::class, 'orderDetail'])->name('orders.show');
    Route::get('/orders/{order:order_number}/invoice', [AccountController::class, 'invoice'])->name('orders.invoice');
    Route::post('/orders/{order:order_number}/return', [AccountController::class, 'requestReturn'])->name('orders.return');
    Route::post('/reviews', [AccountController::class, 'storeReview'])->name('reviews.store');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::patch('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/password', [AccountController::class, 'updatePassword'])->name('password.update');
    Route::get('/addresses', [AccountController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::patch('/addresses/{address}', [AccountController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AccountController::class, 'deleteAddress'])->name('addresses.delete');
    Route::post('/addresses/{address}/default', [AccountController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
});

// Information & content pages
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::post('/contact-us', [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/shipping-policy', [PageController::class, 'shippingPolicy'])->name('shipping.policy');
Route::get('/return-refund-policy', [PageController::class, 'returnPolicy'])->name('return.policy');
Route::get('/privacy-policy', [PageController::class, 'page'])->defaults('slug', 'privacy-policy')->name('privacy.policy');
Route::get('/terms-and-conditions', [PageController::class, 'page'])->defaults('slug', 'terms-and-conditions')->name('terms');
Route::get('/page/{page:slug}', [PageController::class, 'showPage'])->name('page.show');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{post:slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter');

// SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// ---------------- ADMIN ----------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:web')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'loginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['admin'])->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::patch('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

        // Catalog
        Route::resource('products', ProductController::class)->except(['show'])->middleware('permission:products.manage');
        Route::resource('categories', CategoryController::class)->except(['show'])->middleware('permission:categories.manage');
        Route::resource('brands', BrandController::class)->except(['show'])->middleware('permission:categories.manage');
        Route::resource('attributes', AttributeController::class)->except(['show'])->middleware('permission:attributes.manage');
        Route::post('attributes/{attribute}/values', [AttributeController::class, 'storeValue'])->name('attributes.values.store')->middleware('permission:attributes.manage');
        Route::patch('attribute-values/{value}', [AttributeController::class, 'updateValue'])->name('attribute-values.update')->middleware('permission:attributes.manage');
        Route::delete('attribute-values/{value}', [AttributeController::class, 'destroyValue'])->name('attribute-values.destroy')->middleware('permission:attributes.manage');
        Route::get('inventory', [InventoryController::class, 'index'])->name('inventory')->middleware('permission:inventory.manage');
        Route::patch('inventory/{variant}', [InventoryController::class, 'updateStock'])->name('inventory.update')->middleware('permission:inventory.manage');

        // Orders & Sales
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index')->middleware('permission:orders.manage');
        Route::get('orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show')->middleware('permission:orders.manage');
        Route::patch('orders/{order:order_number}/status', [OrderController::class, 'updateStatus'])->name('orders.status')->middleware('permission:orders.manage');
        Route::get('orders/{order:order_number}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice')->middleware('permission:orders.manage');
        Route::get('payments', [SalesController::class, 'payments'])->name('payments.index')->middleware('permission:payments.manage');
        Route::patch('payments/{payment}/verify', [SalesController::class, 'verifyPayment'])->name('payments.verify')->middleware('permission:payments.manage');
        Route::get('returns', [SalesController::class, 'returns'])->name('returns.index')->middleware('permission:returns.manage');
        Route::patch('returns/{returnRequest}/status', [SalesController::class, 'updateReturn'])->name('returns.status')->middleware('permission:returns.manage');
        Route::get('refunds', [SalesController::class, 'refunds'])->name('refunds.index')->middleware('permission:returns.manage');
        Route::post('refunds', [SalesController::class, 'storeRefund'])->name('refunds.store')->middleware('permission:returns.manage');
        Route::resource('coupons', CouponController::class)->except(['show'])->middleware('permission:coupons.manage');

        // Customers
        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index')->middleware('permission:customers.manage');
        Route::get('customers/{user}', [CustomerController::class, 'show'])->name('customers.show')->middleware('permission:customers.manage');
        Route::patch('customers/{user}/status', [CustomerController::class, 'toggleStatus'])->name('customers.status')->middleware('permission:customers.manage');

        // Store: shipping & settings
        Route::get('shipping', [SettingController::class, 'shipping'])->name('shipping.index')->middleware('permission:shipping.manage');
        Route::post('shipping/zones', [SettingController::class, 'storeZone'])->name('shipping.zones.store')->middleware('permission:shipping.manage');
        Route::patch('shipping/zones/{zone}', [SettingController::class, 'updateZone'])->name('shipping.zones.update')->middleware('permission:shipping.manage');
        Route::delete('shipping/zones/{zone}', [SettingController::class, 'deleteZone'])->name('shipping.zones.delete')->middleware('permission:shipping.manage');
        Route::post('shipping/rates', [SettingController::class, 'storeRate'])->name('shipping.rates.store')->middleware('permission:shipping.manage');
        Route::patch('shipping/rates/{rate}', [SettingController::class, 'updateRate'])->name('shipping.rates.update')->middleware('permission:shipping.manage');
        Route::delete('shipping/rates/{rate}', [SettingController::class, 'deleteRate'])->name('shipping.rates.delete')->middleware('permission:shipping.manage');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index')->middleware('permission:settings.manage');
        Route::patch('settings', [SettingController::class, 'update'])->name('settings.update')->middleware('permission:settings.manage');
        Route::get('activity-logs', [SettingController::class, 'activityLogs'])->name('logs.index')->middleware('permission:logs.view');

        // Content
        Route::resource('banners', BannerController::class)->except(['show'])->middleware('permission:content.manage');
        Route::resource('pages', AdminPageController::class)->except(['show'])->middleware('permission:content.manage');
        Route::resource('blog-posts', BlogController::class)->except(['show'])->middleware('permission:content.manage');
        Route::resource('testimonials', TestimonialController::class)->except(['show'])->middleware('permission:content.manage');
        Route::resource('faqs', FaqController::class)->except(['show'])->middleware('permission:content.manage');
        Route::get('reviews', [ContentController::class, 'reviews'])->name('reviews.index')->middleware('permission:content.manage');
        Route::patch('reviews/{review}', [ContentController::class, 'updateReview'])->name('reviews.update')->middleware('permission:content.manage');
        Route::get('contact-messages', [ContentController::class, 'messages'])->name('messages.index')->middleware('permission:content.manage');
        Route::patch('contact-messages/{message}', [ContentController::class, 'replyMessage'])->name('messages.reply')->middleware('permission:content.manage');

        // Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:reports.view');
    });
});
