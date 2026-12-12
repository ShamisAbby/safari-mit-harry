<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourCategory extends Model
{
    protected $fillable = [
        'name', 'name_de', 'slug', 'description', 'icon', 'image',
        'type', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class, 'category_id');
    }

    public function activeTours(): HasMany
    {
        return $this->hasMany(Tour::class, 'category_id')->where('is_active', true);
    }
}
