<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'product', 'vendor'])
            ->when(request('status') === 'pending', fn($q) => $q->pending())
            ->when(request('status') === 'approved', fn($q) => $q->approved())
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('admin.reviews.index', compact('reviews'));
    }

    public function show($id)
    {
        $review = Review::with(['user', 'product', 'vendor', 'order'])->findOrFail($id);
        return view('admin.reviews.show', compact('review'));
    }

    public function approve($id)
    {
        Review::findOrFail($id)->update(['is_approved' => true]);
        return back()->with('success', 'Review approved successfully');
    }

    public function reject($id)
    {
        Review::findOrFail($id)->update(['is_approved' => false]);
        return back()->with('success', 'Review rejected');
    }

    public function destroy($id)
    {
        Review::findOrFail($id)->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully');
    }
}
