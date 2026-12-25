<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveDayPlanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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
                    'tasks' => $plan->tasks ?? [],
                    'meetings' => $plan->meetings ?? [],
                ];
            })
            ->toArray();

        return Inertia::render('Plan/Create', [
            'plans' => $plans,
            'weeklyGoals' => Auth::user()->weekly_goals ?? [],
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

 
    public function store(SaveDayPlanRequest $request)
    {
        $user = $request->user();
        $date = $request->validated('date');
        $changes = $request->safe()->only(['tasks', 'notes', 'meetings']);

        DB::transaction(function () use ($request, $user, $date, $changes) {
            $user->newQuery()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $plan = $user->dayPlans()->where('date', $date)->lockForUpdate()->firstOrNew(['date' => $date]);

            // Today and Planner share a day. Reject stale edits to the same field.
            foreach ($request->validated('previous', []) as $field => $expected) {
                $current = $plan->$field ?? ($field === 'notes' ? null : []);
                if ($current != $expected) {
                    throw ValidationException::withMessages(['conflict' => 'This day changed in another tab. Refresh before saving.']);
                }
            }
            $plan->fill($changes)->save();
        });

        return back();
    }
}
