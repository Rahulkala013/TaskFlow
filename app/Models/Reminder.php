<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
        'due_time',
        'is_completed',
    ];

    protected $casts = [
        'due_time'     => 'datetime',
        'is_completed' => 'boolean',
    ];
}
