<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourExclusion extends Model
{
    protected $fillable = ['tour_id', 'item', 'item_de'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
