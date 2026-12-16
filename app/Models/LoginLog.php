<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    protected $fillable = [
        'user_id',
        'username_tried',
        'status',
        'ip_address',
        'user_agent',
        'failure_reason',
        'logged_at',
    ];
    protected $casts = [
        'logged_at' => 'datetime',
    ];
}
