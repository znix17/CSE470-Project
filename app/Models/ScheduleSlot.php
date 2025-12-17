<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleSlot extends Model
{
    protected $fillable = [
        'schedule_id',
        'day',
        'start_time',
        'end_time',
        'label',
    ];
}
