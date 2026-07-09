<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourPackage extends Model
{
    use SoftDeletes;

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
        'title_fr',
        'title_fil', // Kept only for backward compatibility with old migrations/data.
        'title_vi',
        'title_ar',
        'subtitle_fr',
        'subtitle_fil', // Kept only for backward compatibility with old migrations/data.
        'subtitle_vi',
        'subtitle_ar',
        'description_fr',
        'description_fil', // Kept only for backward compatibility with old migrations/data.
        'description_vi',
        'description_ar',
        'long_description_fr',
        'long_description_fil', // Kept only for backward compatibility with old migrations/data.
        'long_description_vi',
        'long_description_ar',
        'destination_fr',
        'destination_fil', // Kept only for backward compatibility with old migrations/data.
        'destination_vi',
        'destination_ar',
        'highlights_fr',
        'highlights_fil', // Kept only for backward compatibility with old migrations/data.
        'highlights_vi',
        'highlights_ar',
        'itinerary_fr',
        'itinerary_fil', // Kept only for backward compatibility with old migrations/data.
        'itinerary_vi',
        'itinerary_ar',
        'inclusions_fr',
        'inclusions_fil', // Kept only for backward compatibility with old migrations/data.
        'inclusions_vi',
        'inclusions_ar',
        'exclusions_fr',
        'exclusions_fil', // Kept only for backward compatibility with old migrations/data.
        'exclusions_vi',
        'exclusions_ar',
    ];

    protected $casts = [
        'duration_days' => 'integer',
        'sort_order' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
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
        return $this->splitList($this->highlights);
    }

    public function itineraryList(): array
    {
        return $this->splitList($this->itinerary);
    }

    public function inclusionsList(): array
    {
        return $this->splitList($this->inclusions);
    }

    public function exclusionsList(): array
    {
        return $this->splitList($this->exclusions);
    }

    public function translated(string $field): ?string
    {
        $locale = app()->getLocale();

        if ($locale === 'en') {
            return $this->{$field};
        }

        $translatedField = $field . '_' . $locale;

        return $this->{$translatedField} ?: $this->{$field};
    }

    public function translatedList(string $field): array
    {
        return $this->splitList($this->translated($field));
    }

    public function activeLabel(): string
    {
        return $this->is_active ? 'Active' : 'Inactive';
    }

    public function activeBadgeClasses(): string
    {
        return $this->is_active
            ? 'bg-green-100 text-green-800 border-green-200'
            : 'bg-gray-100 text-gray-800 border-gray-200';
    }

    public function featuredLabel(): string
    {
        return $this->is_featured ? 'Featured' : 'Not Featured';
    }

    public function featuredBadgeClasses(): string
    {
        return $this->is_featured
            ? 'bg-yellow-100 text-yellow-800 border-yellow-200'
            : 'bg-gray-100 text-gray-800 border-gray-200';
    }

    private function splitList(?string $value): array
    {
        if (! $value) {
            return [];
        }

        return collect(explode('|', $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
