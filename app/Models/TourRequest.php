<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourRequest extends Model
{
    use SoftDeletes;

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
        'client_deleted_at',
        'completed_at',
        'client_message',
    ];

    protected $casts = [
        'travelers_count' => 'integer',
        'needs_security' => 'boolean',
        'needs_maids' => 'boolean',
        'needs_private_cars' => 'boolean',
        'needs_private_jet' => 'boolean',
        'viewed_at' => 'datetime',
        'client_deleted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id')->withTrashed();
    }

    public function review(): HasOne
    {
        return $this->hasOne(TourReview::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Pending Review',
            'viewed' => 'Viewed by Randot',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'completed' => 'Completed',
            default => ucfirst(str_replace('_', ' ', $this->status ?? 'pending')),
        };
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'normal_package' => 'Package Request',
            'tailor_made' => 'Tailor-Made Corporate Tour',
            'vip' => 'VIP Tour',
            default => ucfirst(str_replace('_', ' ', $this->type ?? 'request')),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'viewed' => 'bg-blue-100 text-blue-800 border-blue-200',
            'approved' => 'bg-green-100 text-green-800 border-green-200',
            'rejected' => 'bg-red-100 text-red-800 border-red-200',
            'completed' => 'bg-purple-100 text-purple-800 border-purple-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }

    public function isClientEditable(): bool
    {
        return in_array($this->status, ['pending', 'viewed'], true);
    }
}
