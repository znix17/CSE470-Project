<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveScheduleSlotRequest;
use App\Models\Schedule;
use App\Models\ScheduleSlot;
use Illuminate\Http\RedirectResponse;

class ScheduleSlotController extends Controller
{
    public function store(SaveScheduleSlotRequest $request, Schedule $schedule): RedirectResponse
    {
        $schedule->slots()->create($request->validated());

        return to_route('schedule.show', $schedule);
    }

    public function update(SaveScheduleSlotRequest $request, Schedule $schedule, ScheduleSlot $slot): RedirectResponse
    {
        $slot->update($request->validated());

        return to_route('schedule.show', $schedule);
    }

    public function destroy(Schedule $schedule, ScheduleSlot $slot): RedirectResponse
    {
        $slot->delete();

        return to_route('schedule.show', $schedule);
    }
}
