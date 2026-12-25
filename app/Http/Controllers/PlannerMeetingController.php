<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlannerMeetingController extends Controller
{
    public function update(Request $request, string $meeting)
    {
        $data = $request->validate([
            'source_date' => ['required', 'date_format:Y-m-d'],
            'date' => ['required', 'date_format:Y-m-d'],
            'title' => ['required', 'string', 'max:200'],
            'start' => ['required', 'date_format:H:i'],
            'end' => ['required', 'date_format:H:i', 'after:start'],
            'url' => ['nullable', 'url:https', 'max:2048'],
            'previous' => ['required', 'array:id,title,start,end,url,done'],
        ]);

        DB::transaction(function () use ($request, $meeting, $data) {
            $user = $request->user();
            $user->newQuery()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $source = $user->dayPlans()->whereDate('date', $data['source_date'])->lockForUpdate()->first();
            $meetings = collect($source?->meetings);
            $current = $meetings->firstWhere('id', $meeting);
            if (!$current || $current != $data['previous']) {
                throw ValidationException::withMessages(['conflict' => 'This meeting changed. Refresh the planner before editing it.']);
            }

            $updated = array_replace($current, $request->only('title', 'start', 'end', 'url'));
            $remaining = $meetings->where('id', '!=', $meeting)->values();
            $target = $source;
            if ($data['date'] !== $data['source_date']) {
                $source->update(['meetings' => $remaining->all()]);
                $target = $user->dayPlans()->where('date', $data['date'])->lockForUpdate()->firstOrNew(['date' => $data['date']]);
                $remaining = collect($target->meetings);
                if ($remaining->contains('id', $meeting)) {
                    throw ValidationException::withMessages(['conflict' => 'This meeting already exists on the selected date.']);
                }
            }

            $target->fill(['meetings' => $remaining->push($updated)->sortBy('start')->values()->all()])->save();
        });

        return back();
    }
}
