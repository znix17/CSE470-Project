<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'city',
        'password',
        'weekly_goals',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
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


