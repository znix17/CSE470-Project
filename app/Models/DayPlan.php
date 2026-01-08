<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DayPlan extends Model
{
    protected $fillable = [ 'user_id', 'date', 'notes', 'tasks'];

    protected $casts = [
        'tasks' => 'array',
        'date' => 'date',
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}