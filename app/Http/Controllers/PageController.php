<?php

namespace App\Http\Controllers;

use App\Mail\StoreNotification;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about(): View
    {
        $page = Page::where('slug', 'about-us')->where('is_active', true)->first();
        return view('store.page', ['page' => $page, 'title' => 'About Us', 'breadcrumb' => [['label' => 'Home', 'url' => route('home')], ['label' => 'About Us']]]);
    }

    public function contact(): View
    {
        return view('store.contact', ['breadcrumb' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Contact Us']]]);
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'email' => 'required|email|max:120',
            'phone' => 'nullable|string|max:30', 'subject' => 'required|string|max:180',
            'message' => 'required|string|max:3000',
        ]);
        $msg = ContactMessage::create($data);
        try {
            Mail::to(aa_setting('store_email', 'hello@aurelia-atelier.local'))->send(
                new StoreNotification('New Contact Message: ' . $msg->subject, 'emails.generic', [
                    'body' => "From: {$msg->name} <{$msg->email}>\nPhone: {$msg->phone}\n\n{$msg->message}",
                ])
            );
        } catch (\Throwable $e) { \Log::warning('Contact email failed: ' . $e->getMessage()); }
        return back()->with('success', 'Thank you for contacting us. We will reply soon.');
    }

    public function faq(): View
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category');
        return view('store.faq', ['faqs' => $faqs, 'title' => 'Frequently Asked Questions', 'breadcrumb' => [['label' => 'Home', 'url' => route('home')], ['label' => 'FAQ']]]);
    }

    public function shippingPolicy(): View { return $this->policy('shipping-policy', 'Shipping Policy'); }
    public function returnPolicy(): View { return $this->policy('return-refund-policy', 'Return & Refund Policy'); }
    public function page(?string $slug = null): View { return $this->policy($slug, ''); }
    public function showPage(Page $page): View
    {
        abort_unless($page->is_active, 404);
        return view('store.page', ['page' => $page, 'title' => $page->title,
            'breadcrumb' => [['label' => 'Home', 'url' => route('home')], ['label' => $page->title]]]);
    }

    private function policy(?string $slug, string $title): View
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->first();
        return view('store.page', [
            'page' => $page, 'title' => $title ?: ($page?->title ?? 'Information'),
            'breadcrumb' => [['label' => 'Home', 'url' => route('home')], ['label' => $title ?: ($page?->title ?? 'Information')]],
        ]);
    }

    public function blog(): View
    {
        $posts = BlogPost::where('status', 'published')->orderByDesc('published_at')->paginate(9);
        return view('store.blog', compact('posts'));
    }

    public function blogShow(BlogPost $post): View
    {
        abort_unless($post->status === 'published', 404);
        return view('store.blog-post', compact('post'));
    }

    public function newsletter(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email|max:120']);
        NewsletterSubscriber::updateOrCreate(['email' => $data['email']], ['is_active' => true]);
        return back()->with('success', 'You are subscribed to our newsletter.');
    }
}
