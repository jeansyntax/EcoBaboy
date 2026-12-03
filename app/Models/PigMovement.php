<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PigMovement extends Model
{
    protected $fillable = ['user_id', 'pig_batch_id', 'moved_on', 'direction', 'kind', 'quantity', 'party', 'barangay', 'vehicle', 'note'];

    protected $casts = ['moved_on' => 'date'];

    public const KINDS = ['pigs' => 'Live pigs', 'pork' => 'Pork / meat', 'other' => 'Other (feed, equipment...)'];

    public function batch()
    {
        return $this->belongsTo(PigBatch::class, 'pig_batch_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
