<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pen extends Model
{
    protected $fillable = ['user_id', 'name', 'length_m', 'width_m', 'stage', 'space_per_pig', 'notes'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batches()
    {
        return $this->hasMany(PigBatch::class);
    }

    public function beddingLogs()
    {
        return $this->hasMany(BeddingLog::class);
    }

    public function getAreaAttribute(): float
    {
        return round($this->length_m * $this->width_m, 2);
    }

    public function getPigCountAttribute(): int
    {
        return (int) $this->batches->where('status', 'active')->sum('head_count');
    }

    public function getCapacityAttribute(): int
    {
        return (int) floor($this->area / max((float) $this->space_per_pig, 0.1));
    }

    public function getFitStatusAttribute(): string
    {
        $count = $this->pig_count;
        $cap = max($this->capacity, 1);
        if ($count === 0) return 'empty';
        if ($count > $this->capacity) return 'overcrowded';
        if ($count / $cap > 0.85) return 'tight';
        return 'comfortable';
    }

    public function beddingAlert(): ?string
    {
        $last = $this->beddingLogs()->latest('logged_at')->latest('id')->first();
        if (!$last) return 'No bedding log yet';
        if ($last->moisture === 'wet') return 'Bedding is wet. Turn it or add dry rice hull.';

        $work = $this->beddingLogs()->whereIn('action', ['turned', 'added', 'replaced'])
            ->latest('logged_at')->first();
        if (!$work) return 'Bedding has not been turned or topped up yet';

        $days = (int) abs($work->logged_at->diffInDays(now()));
        return $days >= 7 ? "Bedding not turned for {$days} days" : null;
    }
}
