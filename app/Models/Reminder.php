<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'reminder_datetime',
        'table_data',
        'attachment_path',
        'alarm_id'
    ];

    protected $casts = [
        'table_data' => 'array',
        'attachment_path' => 'array',
        'reminder_datetime' => 'datetime',
    ];
}
