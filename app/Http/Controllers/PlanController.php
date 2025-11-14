<?php

namespace App\Http\Controllers;

use App\Models\DayPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PlanController extends Controller
{
   
    public function create(Request $request)
    {   
        $year  = $request->query('year', now()->year);
        $month = $request->query('month', now()->month - 1);
        $year  = (int)$year;
        $month = (int)$month;
        if ($month < 0) {
            $month = 11;
            $year--;
        }
        if ($month > 11) {
            $month = 0;
            $year++;
        }

        $plans = Auth::user()
            ->dayPlans()
            ->whereYear('date', $year)
            ->whereMonth('date', $month+1)
            ->get()
            ->keyBy(fn($plan) => $plan->date->format('Y-m-d'))
            ->map(function ($plan) {
                return [
                    'notes' => $plan->notes,
                    'tasks' => $plan->tasks,
                ];
            })
            ->toArray();

        return Inertia::render('Plan/Create', [
            'plans' => $plans,
            'currentYear' => (int)$year,
            'currentMonth' => (int)$month,
        ]);
    }


    public function storeWeekly(Request $request)
    {
        if ($request->has('weekly_goals')) {
            $request->validate([
                'weekly_goals' => 'present|array',
                'weekly_goals.*.text' => 'required|string|min:1',
                'weekly_goals.*.done' => 'sometimes|boolean',
            ]);
        }

        $goals = $request->input('weekly_goals', []);

        $cleanGoals = collect($goals)
            ->map(fn($g) => [
                'text' => trim($g['text'] ?? ''),
                'done' => (bool)($g['done'] ?? false)
            ])
            ->filter(fn($g) => $g['text'] !== '')
            ->values()
            ->all();

        Auth::user()->update(['weekly_goals' => $cleanGoals]);

        
        return back();
    }

 
    public function store(Request $request)
    {
        $request->validate([
            'date'   => 'required|date',
            'notes'  => 'nullable|string',
            'tasks'  => 'nullable|array',
            'tasks.*.text' => 'required|string',
            'tasks.*.done' => 'boolean',
        ]);

        DayPlan::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'date'    => $request->date,
            ],
            [
                'notes' => $request->notes,
                'tasks' => $request->tasks ?? [],
            ]
        );

        return back();
    }
}
