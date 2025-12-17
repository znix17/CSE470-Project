<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ScheduleSlot;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScheduleController extends Controller
{
    public function create()
    {
        return Inertia::render('Schedule/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'slots' => 'array'
        ]);

        $schedule = Schedule::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
        ]);

        foreach ($request->slots as $slot) {
            ScheduleSlot::create([
                'schedule_id' => $schedule->id,
                'day' => $slot['day'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
                'label' => $slot['label'],
            ]);
        }

        return redirect()->route('schedule.show', $schedule);
    }

    public function show(Schedule $schedule)
    {
        $schedule->load('slots');

        return Inertia::render('Schedule/Show', [
            'schedule' => $schedule
        ]);
    }

    public function edit(Schedule $schedule)
    {
        #$this->authorize('update', $schedule);

        $schedule->load('slots');

        return Inertia::render('Schedule/Edit', [
            'schedule' => $schedule
        ]);
    }

    public function update(Request $request, Schedule $schedule)
    {
        #$this->authorize('update', $schedule);

        $request->validate([
            'title' => 'required|string|max:255',
            'slots' => 'array',
        ]);

        $schedule->update([
            'title' => $request->title,
        ]);

        $schedule->slots()->delete();

        foreach ($request->slots as $slot) {
            $schedule->slots()->create($slot);
        }

        return redirect()->route('schedule.show', $schedule);
    }
    public function destroy(Schedule $schedule)
    {
        #$this->authorize('delete', $schedule);

        $schedule->delete();

        return redirect()->route('schedule.index');
    }




    public function index()
    {
        $schedules = auth()->user()
            ->schedules()
            ->latest()
            ->get();

        return Inertia::render('Schedule/Index', [
            'schedules' => $schedules
        ]);
    }

}
