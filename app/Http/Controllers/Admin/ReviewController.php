<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product', 'vendor'])
            ->when($request->status === 'pending', fn($q) => $q->pending())
            ->when($request->status === 'approved', fn($q) => $q->approved());

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['rating', 'is_approved', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        $reviews = $query->paginate(config('marketplace.pagination.admin_per_page'));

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
        return $this->tryCatch(function () use ($id) {
            Review::findOrFail($id)->delete();
            return $this->successResponse(null, 'Review deleted successfully');
        });
    }
}
