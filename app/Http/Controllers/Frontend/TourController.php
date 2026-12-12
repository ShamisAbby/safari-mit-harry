<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function zanzibar(Request $request)
    {
        $category = TourCategory::where('slug', 'sansibar-touren')->first();

        $query = Tour::where('is_active', true)
            ->whereHas('category', fn($q) => $q->where('type', 'zanzibar'))
            ->with('category', 'galleries', 'approvedReviews');

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('adult_price', 'asc'),
                'price_desc' => $query->orderBy('adult_price', 'desc'),
                'rating' => $query->orderBy('rating', 'desc'),
                'newest' => $query->latest(),
                default => $query->orderBy('sort_order'),
            };
        } else {
            $query->orderBy('sort_order');
        }

        $tours = $query->paginate(9);

        return view('frontend.zanzibar', compact('tours', 'category'));
    }

    public function safaris(Request $request)
    {
        $categories = TourCategory::where('type', 'safari')->where('is_active', true)->get();

        $query = Tour::where('is_active', true)
            ->whereHas('category', fn($q) => $q->where('type', 'safari'))
            ->with('category', 'galleries');

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('adult_price', 'asc'),
                'price_desc' => $query->orderBy('adult_price', 'desc'),
                'rating' => $query->orderBy('rating', 'desc'),
                'duration' => $query->orderBy('duration'),
                default => $query->orderBy('sort_order'),
            };
        } else {
            $query->orderBy('sort_order');
        }

        $tours = $query->paginate(9);

        return view('frontend.safaris', compact('tours', 'categories'));
    }

    public function dayTrips(Request $request)
    {
        $category = TourCategory::where('slug', 'tagesausfluege')->firstOrFail();

        $tours = Tour::where('is_active', true)
            ->where('category_id', $category->id)
            ->with('category', 'galleries')
            ->orderBy('sort_order')
            ->paginate(9);

        return view('frontend.day-trips', compact('tours', 'category'));
    }

    public function multiDay(Request $request)
    {
        $category = TourCategory::where('slug', 'mehrtaegige-safaris')->firstOrFail();

        $tours = Tour::where('is_active', true)
            ->where('category_id', $category->id)
            ->with('category', 'galleries')
            ->orderBy('sort_order')
            ->paginate(9);

        return view('frontend.multi-day', compact('tours', 'category'));
    }

    public function show(string $slug)
    {
        $tour = Tour::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'category', 'galleries', 'inclusions', 'exclusions',
                'itineraries', 'faqs', 'accommodations', 'approvedReviews',
            ])
            ->firstOrFail();

        $relatedTours = Tour::where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('frontend.tour-detail', compact('tour', 'relatedTours'));
    }

    public function search(Request $request)
    {
        $query    = $request->get('q', '');
        $adults   = (int) $request->get('adults', 0);
        $children = (int) $request->get('children', 0);
        $date     = $request->get('date', '');

        $q = Tour::where('is_active', true)->with('category', 'galleries');

        // Text search (only when a query is given)
        if ($query !== '') {
            $q->where(function ($sq) use ($query) {
                $sq->where('title_de', 'like', "%{$query}%")
                   ->orWhere('overview_de', 'like', "%{$query}%")
                   ->orWhere('location_de', 'like', "%{$query}%");
            });
        }

        // Filter by total group size (adults + children)
        $totalPax = $adults + $children;
        if ($totalPax > 0) {
            $q->where('min_pax', '<=', $totalPax)
              ->where('max_pax', '>=', $totalPax);
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'  => $q->orderBy('adult_price', 'asc'),
                'price_desc' => $q->orderBy('adult_price', 'desc'),
                'rating'     => $q->orderBy('rating', 'desc'),
                'newest'     => $q->latest(),
                default      => $q->orderBy('sort_order'),
            };
        } else {
            $q->orderBy('sort_order');
        }

        $tours = $q->paginate(12);

        return view('frontend.search', compact('tours', 'query', 'adults', 'children', 'date'));
    }

    public function toggleWishlist(Request $request, int $tourId)
    {
        $wishlist = session('wishlist', []);

        if (in_array($tourId, $wishlist)) {
            $wishlist = array_filter($wishlist, fn($id) => $id !== $tourId);
            $added = false;
        } else {
            $wishlist[] = $tourId;
            $added = true;
        }

        session(['wishlist' => array_values($wishlist)]);

        return response()->json(['added' => $added, 'count' => count($wishlist)]);
    }

    public function wishlist()
    {
        $wishlistIds = session('wishlist', []);
        $tours = Tour::whereIn('id', $wishlistIds)->where('is_active', true)->with('category', 'galleries')->get();

        return view('frontend.wishlist', compact('tours'));
    }
}
