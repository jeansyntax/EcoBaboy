<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchRecord extends Model
{
    protected $fillable = ['pig_batch_id', 'user_id', 'recorded_on', 'type', 'quantity', 'amount', 'note'];

    protected $casts = ['recorded_on' => 'date', 'quantity' => 'float', 'amount' => 'float'];

    public const TYPES = [
        'feed' => 'Feed bought or used',
        'weight' => 'Weight check',
        'death' => 'Pigs died',
        'sale' => 'Pigs sold',
        'expense' => 'Other expense (medicine, labor...)',
    ];

    public function batch()
    {
        return $this->belongsTo(PigBatch::class, 'pig_batch_id');
    }
}
