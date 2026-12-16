<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreEvent extends Model
{
    protected $fillable = [
        'ip_address',
        'rule_name',
        'points',
        'reason',
    ];
}
