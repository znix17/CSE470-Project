<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['date' => ['sometimes', 'date_format:Y-m-d']]);
        $date = Carbon::parse($request->query('date', today()->toDateString()));
        $user = $request->user();

        $plan = $user->dayPlans()->where('date', $date->toDateString())->first();

        return Inertia::render('Dashboard', [
            'date' => $date->toDateString(),
            'todayMood' => Mood::where('user_id', $user->id)->whereDate('date', today())->value('mood'),
            'tasks' => $plan?->tasks ?? [],
            'meetings' => $plan?->meetings ?? [],
            'schedules' => $user->schedules()->withWhereHas('slots',
                fn ($slots) => $slots->where('day', $date->englishDayOfWeek)
            )->get(['id', 'title']),
            'completedCount' => $user->pomodoros()->count(),
        ]);
    }
}
