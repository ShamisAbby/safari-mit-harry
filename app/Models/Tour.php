<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    protected $fillable = [
        'category_id', 'title', 'title_de', 'slug', 'overview', 'overview_de',
        'duration', 'duration_de', 'location', 'location_de', 'featured_image',
        'video_url', 'min_pax', 'max_pax', 'guide_language', 'tour_type',
        'adult_price', 'child_price', 'price_hidden', 'currency',
        'highlights', 'tour_map_url', 'is_featured', 'is_active', 'sort_order',
        'rating', 'review_count', 'booking_count',
        'seo_title', 'seo_title_de', 'seo_description', 'seo_description_de', 'seo_keywords',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price_hidden' => 'boolean',
        'adult_price' => 'decimal:2',
        'child_price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        // Tell Bing & co. about new or changed tour pages (after the response is sent).
        static::saved(function (Tour $tour) {
            if (! $tour->is_active) {
                return;
            }
            $urls = ['https://'.\App\Support\IndexNow::HOST.'/tour/'.$tour->slug];
            dispatch(fn () => \App\Support\IndexNow::submit($urls))->afterResponse();
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class, 'category_id');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(TourGallery::class)->orderBy('sort_order');
    }

    public function inclusions(): HasMany
    {
        return $this->hasMany(TourInclusion::class);
    }

    public function exclusions(): HasMany
    {
        return $this->hasMany(TourExclusion::class);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TourItinerary::class)->orderBy('day_number');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(TourFaq::class)->orderBy('sort_order');
    }

    public function accommodations(): HasMany
    {
        return $this->hasMany(TourAccommodation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return asset('images/placeholder-safari.jpg');
    }

    public function updateRating(): void
    {
        $reviews = $this->approvedReviews();
        $count = $reviews->count();
        $avg = $count > 0 ? $reviews->avg('rating') : 0;
        $this->update(['rating' => $avg, 'review_count' => $count]);
    }

    /**
     * German label for the guide language of THIS tour.
     *
     * Returns null when the language has not been confirmed yet. Callers must
     * treat null as "say nothing" rather than defaulting to German — advertising
     * an English-guided departure as German-speaking is exactly the problem this
     * field exists to prevent.
     */
    public function getGuideLanguageLabelAttribute(): ?string
    {
        return match ($this->guide_language) {
            'de'    => 'Deutsch',
            'en'    => 'Englisch',
            'de_en' => 'Deutsch oder Englisch (auf Anfrage)',
            default => null,
        };
    }

    /** Compact version of the guide language, for tour cards in listings. */
    public function getGuideLanguageShortAttribute(): ?string
    {
        return match ($this->guide_language) {
            'de'    => 'Guide: Deutsch',
            'en'    => 'Guide: Englisch',
            'de_en' => 'Guide: Deutsch/Englisch',
            default => null,
        };
    }

    /** German label for private vs. shared departures, or null if unconfirmed. */
    public function getTourTypeLabelAttribute(): ?string
    {
        return match ($this->tour_type) {
            'private' => 'Private Tour (nur Ihre Reisegruppe)',
            'shared'  => 'Gruppentour (gemeinsam mit anderen Gästen)',
            default   => null,
        };
    }
}
