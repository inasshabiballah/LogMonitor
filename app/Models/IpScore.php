<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpScore extends Model
{
    protected $fillable = [
        'ip_address',
        'score',
        'status',
        'blocked_at',
        'last_event_at',
    ];

    protected $casts = [
        'blocked_at' => 'datetime',
        'last_event_at' => 'datetime',
    ];
}