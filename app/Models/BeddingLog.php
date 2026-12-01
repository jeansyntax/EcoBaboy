<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeddingLog extends Model
{
    protected $fillable = ['user_id', 'pen_id', 'logged_at', 'depth_cm', 'moisture', 'temperature_c', 'action', 'notes'];

    protected $casts = ['logged_at' => 'date'];

    public function pen()
    {
        return $this->belongsTo(Pen::class);
    }
}
