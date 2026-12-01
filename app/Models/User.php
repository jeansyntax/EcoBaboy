<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'farm_name', 'barangay', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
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

    public function healthReports()
    {
        return $this->hasMany(HealthReport::class);
    }
}
