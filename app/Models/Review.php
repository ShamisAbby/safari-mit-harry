<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'tour_id', 'reviewer_name', 'reviewer_email', 'reviewer_country',
        'reviewer_image', 'rating', 'title', 'content',
        'travel_date', 'is_approved', 'is_featured',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    protected static function booted(): void
    {
        static::saved(function ($review) {
            $review->tour->updateRating();
        });

        static::deleted(function ($review) {
            $review->tour->updateRating();
        });
    }
}
