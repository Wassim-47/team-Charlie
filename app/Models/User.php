<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'admin_private_badge',
        'admin_private_note',
        'client_badge',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'admin_private_badge' => 'encrypted',
            'admin_private_note' => 'encrypted',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function tourRequests(): HasMany
    {
        return $this->hasMany(TourRequest::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(TourReview::class);
    }

    public function clientBadgeLabel(): ?string
    {
        return match ($this->client_badge) {
            'trusted' => 'Trusted Client',
            'priority' => 'Priority Client',
            'elite' => 'Elite Partner',
            default => null,
        };
    }

    public function clientBadgeClasses(): string
    {
        return match ($this->client_badge) {
            'trusted' => 'bg-blue-100 text-blue-800 border-blue-200',
            'priority' => 'bg-purple-100 text-purple-800 border-purple-200',
            'elite' => 'bg-yellow-100 text-yellow-900 border-yellow-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}