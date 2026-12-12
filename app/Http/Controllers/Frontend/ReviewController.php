<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, int $tourId)
    {
        $tour = Tour::findOrFail($tourId);

        $validated = $request->validate([
            'reviewer_name' => 'required|string|max:150',
            'reviewer_email' => 'required|email|max:255',
            'reviewer_country' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:200',
            'content' => 'required|string|max:2000',
        ]);

        Review::create(array_merge($validated, [
            'tour_id' => $tourId,
            'is_approved' => false,
        ]));

        return back()->with('review_success', 'Vielen Dank für Ihre Bewertung! Sie wird nach Prüfung veröffentlicht.');
    }
}
