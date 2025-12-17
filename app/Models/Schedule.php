<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['user_id', 'title'];
    public function slots()
    {
        return $this->hasMany(ScheduleSlot::class);
    }
}
