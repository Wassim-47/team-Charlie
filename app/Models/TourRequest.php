<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TourRequest extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'tour_package_id',
        'name',
        'email',
        'phone',
        'company_name',
        'destination',
        'travelers_count',
        'preferred_dates',
        'budget_range',
        'message',
        'vip_desires',
        'needs_security',
        'needs_maids',
        'needs_private_cars',
        'needs_private_jet',
        'status',
        'admin_notes',
        'viewed_at',
        'completed_at',
    ];

    protected $casts = [
        'travelers_count' => 'integer',
        'needs_security' => 'boolean',
        'needs_maids' => 'boolean',
        'needs_private_cars' => 'boolean',
        'needs_private_jet' => 'boolean',
        'viewed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(TourReview::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'new' => 'New',
            'pending' => 'Pending',
            'viewed' => 'Viewed',
            'approved' => 'Approved',
            'completed' => 'Completed',
            'rejected' => 'Rejected',
            default => ucfirst($this->status),
        };
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'normal_package' => 'Package Request',
            'tailor_made' => 'Tailor-Made Request',
            'vip' => 'VIP Request',
            default => ucfirst(str_replace('_', ' ', $this->type)),
        };
    }
}