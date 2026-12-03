<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsfCaseEvent extends Model
{
    protected $fillable = ['health_report_id', 'user_id', 'stage', 'note'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
