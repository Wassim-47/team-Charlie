<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',

        'subtitle',
        'marketing_badge',
        'description',
        'detailed_description',

        'name_fr',
        'subtitle_fr',
        'marketing_badge_fr',
        'description_fr',
        'detailed_description_fr',

        'name_ar',
        'subtitle_ar',
        'marketing_badge_ar',
        'description_ar',
        'detailed_description_ar',

        'name_vi',
        'subtitle_vi',
        'marketing_badge_vi',
        'description_vi',
        'detailed_description_vi',

        // Kept only for old database columns/data.
        'name_fil',
        'subtitle_fil',
        'marketing_badge_fil',
        'description_fil',
        'detailed_description_fil',

        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function packages(): HasMany
    {
        return $this->hasMany(TourPackage::class);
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
}