<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MoodController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required|string|max:50',
        ]);

        $date = Carbon::now()->toDateString();

        $mood = Mood::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'date' => $date,
            ],
            [
                'mood' => $request->mood,
            ]
        );

        // returning simple json for frontend convenience
        return response()->json([
            'ok' => true,
            'mood' => $mood->mood,
            'date' => $mood->date->toDateString(),
        ]);
    }

    // Return today's mood
    public function today()
    {
        $date = Carbon::now()->toDateString();

        $mood = Mood::where('user_id', Auth::id())
            ->where('date', $date)
            ->first();

        if (! $mood) {
            return response()->json(null);
        }

        return response()->json([
            'mood' => $mood->mood,
            'date' => $mood->date->toDateString(),
        ]);
    }

    // Optional: week history (if you later want it)
    public function week()
    {
        $from = Carbon::now()->subDays(6)->toDateString();

        $moods = Mood::where('user_id', Auth::id())
            ->where('date', '>=', $from)
            ->orderBy('date')
            ->get(['date', 'mood']);

        return response()->json($moods);
    }
}
