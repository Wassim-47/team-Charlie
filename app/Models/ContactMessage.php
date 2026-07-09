<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company_name',
        'service',
        'message',
        'status',
        'read_at',
    ];

    public function statusLabel(): string
    {
        return match ($this->status) {
            'new' => 'New',
            'viewed' => 'Viewed',
            'replied' => 'Replied',
            'archived' => 'Archived',
            default => ucfirst($this->status),
        };
    }
    protected $casts = [
    'read_at' => 'datetime',
];

public function isUnread(): bool
{
    return is_null($this->read_at);
}

public function statusBadgeClasses(): string
{
    return $this->isUnread()
        ? 'bg-yellow-100 text-yellow-800 border-yellow-200'
        : 'bg-green-100 text-green-800 border-green-200';
}
}