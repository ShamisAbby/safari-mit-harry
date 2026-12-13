<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    /**
     * Company founding year  the single source of truth for "years of experience".
     * Stored as a setting so it can be corrected from the admin panel if needed.
     */
    private const FOUNDED_YEAR = 2017;

    /**
     * Site statistics shown on the home and about pages.
     *
     * `tours` and `years` are derived from live data rather than hand-maintained
     * numbers, so they can never drift out of date. `clients` and `countries`
     * cannot be derived reliably, so they stay editable settings.
     */
    private function siteStats(): array
    {
        $founded = (int) Setting::get('company_founded', self::FOUNDED_YEAR);
        $years   = max(1, (int) date('Y') - $founded);

        // Only figures we can actually stand behind.
        // `clients` and `countries` were removed: they were settings seeded with
        // invented defaults (500 guests, 5 countries) and displayed as fact.
        // There is deliberately no combined `reviews` total: Google and
        // TripAdvisor are separate profiles with different counts, and adding
        // them produced a figure that appears on neither platform.
        return [
            'tours'   => Tour::where('is_active', true)->count(),
            'years'   => $years,
            'founded' => $founded,
        ];
    }

    public function index()
    {
        $featuredTours = Tour::where('is_featured', true)->where('is_active', true)
            ->with('category', 'galleries')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $categories = TourCategory::where('is_active', true)->orderBy('sort_order')->get();

        $zanzibarTours = Tour::whereHas('category', fn($q) => $q->where('type', 'zanzibar'))
            ->where('is_active', true)
            ->with('category', 'galleries')
            ->take(4)
            ->get();

        $safariTours = Tour::whereHas('category', fn($q) => $q->where('type', 'safari'))
            ->where('is_active', true)
            ->with('category', 'galleries')
            ->take(4)
            ->get();

        $dayTrips = Tour::whereHas('category', fn($q) => $q->where('slug', 'tagesausfluege'))
            ->where('is_active', true)
            ->with('category')
            ->take(4)
            ->get();

        $featuredReviews = Review::where('is_approved', true)
            ->where('is_featured', true)
            ->with('tour')
            ->latest()
            ->take(6)
            ->get();

        $stats = $this->siteStats();

        $settings = [
            'hero_title' => Setting::get('hero_title', 'Entdecken Sie das Herz Afrikas'),
            'hero_subtitle' => Setting::get('hero_subtitle', 'Unvergessliche Safaris in Tansania & Sansibar'),
            'stats_tours' => $stats['tours'],
            'stats_years' => $stats['years'],
        ];

        // `$stats` is passed through so the homepage counters can render the real
        // figures server-side instead of relying on a JavaScript count-up, which
        // is what previously left visitors looking at "0+".
        return view('frontend.home', compact(
            'featuredTours', 'categories', 'zanzibarTours', 'safariTours',
            'dayTrips', 'featuredReviews', 'settings', 'stats'
        ));
    }

    public function about()
    {
        $stats = $this->siteStats();

        $featuredReviews = Review::where('is_approved', true)
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        // Imported Google / TripAdvisor reviews, featured ones first.
        $externalReviews = \App\Models\GoogleReview::visible()
            ->orderByDesc('is_featured')
            ->ordered()
            ->get();

        return view('frontend.about', compact('stats', 'featuredReviews', 'externalReviews'));
    }

    public function sitemap(): Response
    {
        $tours = Tour::where('is_active', true)
            ->with(['galleries' => fn ($q) => $q->orderBy('sort_order')->limit(10)])
            ->with('category:id,type')
            ->get();

        // Listing pages change whenever a tour on them changes.
        $lastTourUpdate = optional($tours->max('updated_at'))->toAtomString();

        $content = view('frontend.sitemap', compact('tours', 'lastTourUpdate'))->render();

        return response($content, 200, ['Content-Type' => 'application/xml']);
    }
}
