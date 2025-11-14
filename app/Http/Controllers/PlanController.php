<?php

namespace App\Http\Controllers;

use App\Models\DayPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PlanController extends Controller
{
    /**
     * Show the create plan page with monthly calendar
     */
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

    /**
     * Store or update a day's plan
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'notes' => 'nullable|string',
            'tasks' => 'nullable|array',
        ]);

        DayPlan::updateOrCreate(
            [
                
                'date' => $request->date,
            ],
            ['user_id' => Auth::id(),
                'notes' => $request->notes,
                'tasks' => $request->tasks ?? [],
            ]
        );

        return back()->with('success', 'Plan saved successfully!');
    }
}
