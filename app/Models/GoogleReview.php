<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A review copied in from an external platform (Google Business Profile,
 * TripAdvisor). Business-level, not tied to a single tour.
 */
class GoogleReview extends Model
{
    protected $fillable = [
        'source', 'author_name', 'author_country', 'author_photo',
        'rating', 'content', 'review_date', 'review_url',
        'is_visible', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'review_date' => 'date',
        'is_visible'  => 'boolean',
        'is_featured' => 'boolean',
        'rating'      => 'integer',
    ];

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }

    /** Newest first, but respect an explicit sort_order when set. */
    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderByDesc('review_date')->orderByDesc('id');
    }

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    /** Display label for the platform badge. */
    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            'tripadvisor' => 'TripAdvisor',
            default       => 'Google',
        };
    }

    /** Initials fallback when no avatar is supplied. */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->author_name)) ?: [];
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($first . $last);
    }
}
