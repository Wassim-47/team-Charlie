<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourPackage extends Model
{
    protected $fillable = [
        'service_id',
        'title',
        'slug',
        'subtitle',
        'description',
        'long_description',
        'duration_days',
        'destination',
        'price_range',
        'highlights',
        'itinerary',
        'inclusions',
        'exclusions',
        'image',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'duration_days' => 'integer',
        'sort_order' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(TourRequest::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(TourReview::class);
    }

    public function highlightsList(): array
    {
        if (! $this->highlights) {
            return [];
        }

        return array_filter(array_map('trim', explode('|', $this->highlights)));
    }

    public function itineraryList(): array
    {
        if (! $this->itinerary) {
            return [];
        }

        return array_filter(array_map('trim', explode('|', $this->itinerary)));
    }

    public function inclusionsList(): array
    {
        if (! $this->inclusions) {
            return [];
        }

        return array_filter(array_map('trim', explode('|', $this->inclusions)));
    }

    public function exclusionsList(): array
    {
        if (! $this->exclusions) {
            return [];
        }

        return array_filter(array_map('trim', explode('|', $this->exclusions)));
    }
}