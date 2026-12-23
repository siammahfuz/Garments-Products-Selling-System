<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ProductReview;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function reviews(Request $request): View
    {
        $q = ProductReview::with('product', 'user');
        if ($request->filled('status')) $q->where('status', $request->status);
        $reviews = $q->latest()->paginate(20)->withQueryString();
        return view('admin.content.reviews', compact('reviews'));
    }

    public function updateReview(Request $request, ProductReview $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);
        $wasApproved = $review->status === 'approved';
        $review->update($data);
        if ($review->product) {
            $approved = $review->product->approvedReviews();
            $avg = $approved->avg('rating') ?: 0;
            $count = $approved->count();
            $review->product->update(['rating_avg' => round($avg, 2), 'rating_count' => $count]);
        }
        aa_log('review_moderated', 'Review #' . $review->id . ' → ' . $data['status'], ProductReview::class, $review->id);
        return back()->with('success', 'Review status updated.');
    }

    public function messages(): View
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.content.messages', compact('messages'));
    }

    public function replyMessage(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:new,replied,archived',
            'reply' => 'nullable|string|max:3000',
        ]);
        $message->update($data);
        return back()->with('success', 'Message updated.');
    }
}
