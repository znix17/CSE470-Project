<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PomodoroController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Pomodoro/Index', ['completedCount' => $request->user()->pomodoros()->count()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'duration' => ['required', 'integer', 'min:1'],
            'session_key' => ['sometimes', 'uuid'],
        ]);

        $sessions = $request->user()->pomodoros();
        $session = isset($data['session_key'])
            ? $sessions->firstOrCreate(['session_key' => $data['session_key']], $data)
            : $sessions->create($data);

        return response()->json($session);
    }
}
