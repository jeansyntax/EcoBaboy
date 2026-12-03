<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'farm_name', 'barangay', 'phone', 'latitude', 'longitude', 'farm_code'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'latitude' => 'float', 'longitude' => 'float'];
    }

    protected static function booted(): void
    {
        // every account gets an anonymous public code (EBF-001...) used on the public ASF map
        static::creating(function (self $u) {
            if (blank($u->farm_code)) {
                $max = static::whereNotNull('farm_code')->pluck('farm_code')
                    ->map(fn ($c) => (int) substr($c, 4))->max() ?? 0;
                $u->farm_code = sprintf('EBF-%03d', $max + 1);
            }
        });
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

        return mb_strtoupper(collect($parts)->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('')) ?: 'U';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function pens()
    {
        return $this->hasMany(Pen::class);
    }

    public function batches()
    {
        return $this->hasMany(PigBatch::class);
    }

    public function farmAlerts()
    {
        return $this->hasMany(FarmAlert::class);
    }

    public function hasLocation(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function healthReports()
    {
        return $this->hasMany(HealthReport::class);
    }
}
