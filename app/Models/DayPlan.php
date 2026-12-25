<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DayPlan extends Model
{
    protected $fillable = [ 'user_id', 'date', 'notes', 'tasks', 'meetings'];

    protected $casts = [
        'tasks' => 'array',
        'meetings' => 'array',
        'date' => 'date',
        
    ];

    // Store the calendar day without a time on both SQLite and MySQL.
    public function setDateAttribute($value): void
    {
        $this->attributes['date'] = $this->asDateTime($value)->toDateString();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}