<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    protected $fillable = [
        'enquiry_ref', 'tour_id', 'first_name', 'last_name', 'email', 'phone',
        'nationality', 'travel_date', 'adults', 'children', 'message', 'status', 'admin_notes',
    ];

    protected $casts = [
        'travel_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Enquiry $enquiry) {
            $enquiry->enquiry_ref = 'ENQ-' . strtoupper(substr(uniqid(), -6));
        });
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
