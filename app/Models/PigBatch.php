<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PigBatch extends Model
{
    protected $fillable = ['user_id', 'pen_id', 'batch_name', 'stage', 'head_count', 'initial_head_count', 'avg_weight_kg', 'date_in', 'status', 'notes'];

    protected $casts = ['date_in' => 'date'];

    public function records()
    {
        return $this->hasMany(BatchRecord::class);
    }

    public function pen()
    {
        return $this->belongsTo(Pen::class);
    }
}
