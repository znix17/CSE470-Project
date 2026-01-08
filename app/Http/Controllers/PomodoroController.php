<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pomodoro;
use Inertia\Inertia;

class PomodoroController extends Controller
{
    public function index()
    {
        $pomodoros = auth()->user()->pomodoros()->latest()->get();

        return Inertia::render('Pomodoro/Index', [
            'completedPomodoros' => $pomodoros,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'duration' => 'required|integer|min:1',
        ]);

        $pomodoro = Pomodoro::create([
            'user_id' => auth()->id(),
            'duration' => $request->duration,
        ]);

        return response()->json($pomodoro);
    }
}
