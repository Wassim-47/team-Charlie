<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourReview extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'tour_request_id',
        'tour_package_id',
        'title',
        'rating',
        'comment',
        'is_approved',
        'client_photo',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tourRequest(): BelongsTo
    {
        return $this->belongsTo(TourRequest::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id')->withTrashed();
    }
}