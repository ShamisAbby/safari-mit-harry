<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'url', 'page_name', 'ip_address', 'user_agent', 'referer',
        'session_id', 'country', 'device', 'browser', 'is_unique', 'is_bot', 'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
        'is_unique' => 'boolean',
        'is_bot' => 'boolean',
    ];

    // ── Scopes ──────────────────────────────────────────────────────────────

    public function scopeReal(Builder $query): Builder
    {
        return $query->where('is_bot', false);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('visited_at', today());
    }

    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->where('visited_at', '>=', now()->startOfWeek());
    }

    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->where('visited_at', '>=', now()->startOfMonth());
    }

    public function scopeThisYear(Builder $query): Builder
    {
        return $query->where('visited_at', '>=', now()->startOfYear());
    }

    public function scopeLastDays(Builder $query, int $days): Builder
    {
        return $query->where('visited_at', '>=', now()->subDays($days));
    }

    // ── Static helpers ───────────────────────────────────────────────────────

    public static function stats(): array
    {
        $base = static::real();

        return [
            'today'        => (clone $base)->today()->count(),
            'today_unique' => (clone $base)->today()->where('is_unique', true)->count(),
            'week'         => (clone $base)->thisWeek()->count(),
            'week_unique'  => (clone $base)->thisWeek()->where('is_unique', true)->count(),
            'month'        => (clone $base)->thisMonth()->count(),
            'month_unique' => (clone $base)->thisMonth()->where('is_unique', true)->count(),
            'year'         => (clone $base)->thisYear()->count(),
            'year_unique'  => (clone $base)->thisYear()->where('is_unique', true)->count(),
            'total'        => (clone $base)->count(),
        ];
    }

    public static function topPages(int $days = 30, int $limit = 10): \Illuminate\Support\Collection
    {
        return static::real()
            ->lastDays($days)
            ->selectRaw('page_name, url, COUNT(*) as visits, SUM(CASE WHEN is_unique=1 THEN 1 ELSE 0 END) as unique_visits')
            ->groupBy('page_name', 'url')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get();
    }

    public static function dailyTrend(int $days = 30): \Illuminate\Support\Collection
    {
        return static::real()
            ->lastDays($days)
            ->selectRaw("STRFTIME('%Y-%m-%d', visited_at) as date, COUNT(*) as visits, SUM(CASE WHEN is_unique=1 THEN 1 ELSE 0 END) as unique_visits")
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public static function deviceBreakdown(): array
    {
        $rows = static::real()
            ->thisMonth()
            ->selectRaw('device, COUNT(*) as count')
            ->groupBy('device')
            ->pluck('count', 'device')
            ->toArray();

        return [
            'desktop' => $rows['desktop'] ?? 0,
            'mobile'  => $rows['mobile'] ?? 0,
            'tablet'  => $rows['tablet'] ?? 0,
        ];
    }

    public static function topReferers(int $days = 30, int $limit = 8): \Illuminate\Support\Collection
    {
        return static::real()
            ->lastDays($days)
            ->whereNotNull('referer')
            ->where('referer', '!=', '')
            ->selectRaw('referer, COUNT(*) as visits')
            ->groupBy('referer')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get();
    }

    public static function hourlyToday(): \Illuminate\Support\Collection
    {
        return static::real()
            ->today()
            ->selectRaw("STRFTIME('%H', visited_at) as hour, COUNT(*) as visits")
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->keyBy('hour');
    }
}
