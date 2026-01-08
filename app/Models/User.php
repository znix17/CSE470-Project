<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail 
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'city',
        'password',
        'weekly_goals',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'weekly_goals' => 'array',
        ];
    }

    public function dayPlans()
    {
        return $this->hasMany(\App\Models\DayPlan::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function journals()
    {
        return $this->hasMany(Journal::class);
    }

    public function pomodoros()
    {
        return $this->hasMany(Pomodoro::class);
    }
}

