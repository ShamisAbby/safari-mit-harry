<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\PageVisit;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tours'        => Tour::count(),
            'active_tours'       => Tour::where('is_active', true)->count(),
            'total_bookings'     => Booking::count(),
            'pending_bookings'   => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'total_revenue'      => Booking::where('payment_status', 'paid')->sum('total_amount'),
            'pending_reviews'    => Review::where('is_approved', false)->count(),
            'unread_messages'    => ContactMessage::where('is_read', false)->count(),
            'total_users'        => User::count(),
            'categories'         => TourCategory::count(),
        ];

        // Visitor stats
        $visitorStats = PageVisit::stats();

        $recentBookings = Booking::with('tour')->latest()->take(8)->get();

        $recentReviews = Review::with('tour')
            ->where('is_approved', false)
            ->latest()
            ->take(5)
            ->get();

        $revenueByMonth = Booking::where('payment_status', 'paid')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->selectRaw('STRFTIME("%Y-%m", created_at) as month, SUM(total_amount) as revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topTours = Tour::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Last 14 days trend for mini chart
        $visitTrend = PageVisit::dailyTrend(14);

        $bookingsByStatus = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $topPages = PageVisit::topPages(30, 6);

        return view('admin.dashboard', compact(
            'stats', 'visitorStats', 'recentBookings', 'recentReviews',
            'revenueByMonth', 'topTours', 'visitTrend', 'bookingsByStatus', 'topPages'
        ));
    }

    public function analytics()
    {
        // ── Booking stats ──────────────────────────────────────────────────
        $bookingsByStatus = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $revenueByMonth = Booking::where('payment_status', 'paid')
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->selectRaw('STRFTIME("%Y-%m", created_at) as month, SUM(total_amount) as revenue, COUNT(*) as bookings')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topTours = Tour::withCount('bookings')
            ->with('category')
            ->orderBy('bookings_count', 'desc')
            ->take(10)
            ->get();

        $categoryStats = TourCategory::withCount('tours')->get();

        // ── Visitor stats ──────────────────────────────────────────────────
        $visitorStats   = PageVisit::stats();
        $topPages       = PageVisit::topPages(30, 10);
        $dailyTrend30   = PageVisit::dailyTrend(30);
        $deviceBreakdown = PageVisit::deviceBreakdown();
        $topReferers    = PageVisit::topReferers(30, 8);
        $hourlyToday    = PageVisit::hourlyToday();

        // Weekly comparison (this week vs last week)
        $thisWeekVisits = PageVisit::real()->thisWeek()->count();
        $lastWeekVisits = PageVisit::real()
            ->where('visited_at', '>=', now()->subWeeks(2)->startOfWeek())
            ->where('visited_at', '<', now()->startOfWeek())
            ->count();

        $weeklyChange = $lastWeekVisits > 0
            ? round((($thisWeekVisits - $lastWeekVisits) / $lastWeekVisits) * 100, 1)
            : 0;

        return view('admin.analytics', compact(
            'bookingsByStatus', 'revenueByMonth', 'topTours', 'categoryStats',
            'visitorStats', 'topPages', 'dailyTrend30', 'deviceBreakdown',
            'topReferers', 'hourlyToday', 'thisWeekVisits', 'lastWeekVisits', 'weeklyChange'
        ));
    }
}
