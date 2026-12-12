<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'booking_ref', 'tour_id', 'accommodation_id',
        'first_name', 'last_name', 'email', 'phone', 'nationality', 'passport_number',
        'travel_date', 'adults', 'children', 'special_requests',
        'adult_price', 'child_price', 'accommodation_price', 'total_amount', 'currency',
        'status', 'payment_status', 'payment_method', 'payment_transaction_id', 'admin_notes',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'adult_price' => 'decimal:2',
        'child_price' => 'decimal:2',
        'accommodation_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function accommodation(): BelongsTo
    {
        return $this->belongsTo(TourAccommodation::class, 'accommodation_id');
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getTotalPaxAttribute(): int
    {
        return $this->adults + $this->children;
    }

    protected static function booted(): void
    {
        static::creating(function ($booking) {
            if (empty($booking->booking_ref)) {
                $booking->booking_ref = 'SMH-' . strtoupper(substr(uniqid(), -6));
            }
        });

        static::created(function ($booking) {
            $booking->tour->increment('booking_count');
        });
    }
}
