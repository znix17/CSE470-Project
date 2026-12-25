<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Schedule/Index', [
            'schedules' => $request->user()->schedules()->withCount('slots')->latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Schedule/Create');
    }

    public function store(SaveScheduleRequest $request)
    {
        $schedule = DB::transaction(function () use ($request) {
            $schedule = $request->user()->schedules()->create($request->safe()->only('title'));
            $schedule->slots()->createMany($request->validated('slots'));
            return $schedule;
        });

        return to_route('schedule.show', $schedule);
    }

    public function show(Schedule $schedule)
    {
        return Inertia::render('Schedule/Show', ['schedule' => $schedule->load('slots')]);
    }

    public function edit(Schedule $schedule)
    {
        return Inertia::render('Schedule/Edit', ['schedule' => $schedule->load('slots')]);
    }

    public function update(SaveScheduleRequest $request, Schedule $schedule)
    {
        DB::transaction(function () use ($request, $schedule) {
            $schedule->update($request->safe()->only('title'));
            $schedule->slots()->delete();
            $schedule->slots()->createMany($request->validated('slots'));
        });

        return to_route('schedule.show', $schedule);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return to_route('schedule.index');
    }
}
