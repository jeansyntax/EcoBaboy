<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmAlert extends Model
{
    protected $fillable = ['user_id', 'report_id', 'type', 'title', 'body', 'url', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];
}
