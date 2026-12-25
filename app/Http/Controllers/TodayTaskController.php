<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TodayTaskController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'text' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $user = $request->user();
            $user->newQuery()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $plan = $user->dayPlans()->firstOrCreate(['date' => $data['date']]);
            $tasks = $plan->tasks ?? [];
            $tasks[] = ['text' => $data['text'], 'done' => false];
            $plan->update(['tasks' => $tasks]);
        });

        return to_route('dashboard', ['date' => $data['date']]);
    }

    public function update(Request $request, int $index)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'text' => ['required', 'string'],
            'done' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $index, $data) {
            $plan = $request->user()->dayPlans()->where('date', $data['date'])->lockForUpdate()->firstOrFail();
            $tasks = $plan->tasks;
            if (($tasks[$index]['text'] ?? null) !== $data['text']) {
                throw ValidationException::withMessages(['task' => 'Your plan changed. Refresh Today to see the latest tasks.']);
            }
            $tasks[$index]['done'] = $data['done'];
            $plan->update(['tasks' => $tasks]);
        });

        return to_route('dashboard', ['date' => $data['date']]);
    }
}
