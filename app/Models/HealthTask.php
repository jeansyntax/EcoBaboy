<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthTask extends Model
{
    protected $fillable = ['user_id', 'pig_batch_id', 'type', 'title', 'due_on', 'done_on', 'note'];

    protected $casts = ['due_on' => 'date', 'done_on' => 'date'];

    public const TYPES = ['vaccine' => 'Vaccination', 'deworming' => 'Deworming', 'iron' => 'Iron / vitamins', 'treatment' => 'Treatment', 'other' => 'Other'];

    public function batch()
    {
        return $this->belongsTo(PigBatch::class, 'pig_batch_id');
    }

    public function isOverdue(): bool
    {
        return $this->done_on === null && $this->due_on->lt(now()->startOfDay());
    }
}
