<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with('tour')->latest();

        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }
        if ($request->filled('tour')) {
            $query->where('tour_id', $request->tour);
        }

        $reviews = $query->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => !$review->is_approved]);

        return back()->with('success', $review->is_approved ? 'Review approved!' : 'Review hidden!');
    }

    public function feature(Review $review)
    {
        $review->update(['is_featured' => !$review->is_featured]);

        return back()->with('success', $review->is_featured ? 'Review featured!' : 'Review unfeatured!');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review deleted!');
    }
}
