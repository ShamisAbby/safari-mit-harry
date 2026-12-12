<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourAccommodation extends Model
{
    protected $fillable = [
        'tour_id', 'name', 'image', 'min_pax', 'max_pax',
        'price_per_person', 'room_type', 'description', 'description_de', 'category',
    ];

    protected $casts = ['price_per_person' => 'decimal:2'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/placeholder-lodge.jpg');
    }
}
