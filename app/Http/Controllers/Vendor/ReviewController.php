<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewReply;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $vendorId = auth()->user()->vendor->id;
        $reviews = Review::where('vendor_id', $vendorId)
            ->with(['user', 'product'])
            ->when(request('status') === 'pending', fn($q) => $q->pending())
            ->when(request('status') === 'approved', fn($q) => $q->approved())
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('vendor.reviews.index', compact('reviews'));
    }

    public function reply(Request $request, $id)
    {
        $review = Review::where('vendor_id', auth()->user()->vendor->id)->findOrFail($id);

        $request->validate(['reply' => 'required|string|max:2000']);

        $review->update(['vendor_reply' => $request->reply, 'replied_at' => now()]);

        return back()->with('success', 'Reply submitted successfully');
    }
}
