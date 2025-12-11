<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Mood;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MoodController extends Controller
{
    protected $moodScoreMap = [
        'angry' => 1,
        'sad' => 2,
        'anxious' => 2,
        'indifferent' => 3,
        'normal' => 3,
        'relaxed' => 5,
        'happy' => 5,
    ];


    public function store(Request $request)
    {
        $request->validate([
            'mood' => ['required', Rule::in(array_keys($this->moodScoreMap))],
            'note' => ['nullable', 'string', 'max:800'],
        ]);

        $user = $request->user();
        $today = now()->toDateString();

        $mood = Mood::updateOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['mood' => $request->mood, 'note' => $request->note]
        );
       
        return response()->json([
            'ok' => true,
            'mood' => $mood->mood,
            'date' => $mood->date,
        ]);

       

    }


    public function today(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();

        $mood = Mood::where('user_id', $user->id)->whereDate('date', $today)->first();

        if (! $mood) {
            return response()->json(null, 200);
        }

        return response()->json([
            'mood' => $mood->mood,
            'date' => $mood->date->toDateString(),
            'note' => $mood->note,
        ]);
    }


    public function index(Request $request)
    {
        $user = $request->user();


        $days = 30;
        $start = now()->subDays($days - 1)->startOfDay();


        $rows = Mood::where('user_id', $user->id)
            ->whereDate('date', '>=', $start->toDateString())
            ->orderBy('date', 'asc')
            ->get();

        $dates = collect(range(0, $days - 1))->map(function ($i) use ($start) {
            return $start->copy()->addDays($i)->toDateString();
        });

        $rowsByDate = $rows->keyBy(fn($r) => $r->date->toDateString());

        $history = $dates->map(function ($d) use ($rowsByDate) {
            if (isset($rowsByDate[$d])) {
                $r = $rowsByDate[$d];
                return [
                    'date' => $d,
                    'mood' => $r->mood,
                    'note' => $r->note,
                ];
            }
            return [
                'date' => $d,
                'mood' => null,
                'note' => null,
            ];
        });

        $filled = $history->filter(fn($h) => $h['mood'] !== null);

        // most repeated mood
        $mostCommon = $filled->count()
            ? $filled->groupBy('mood')->map->count()->sortDesc()->keys()->first()
            : null;

        // last mood
        $last = $filled->last();
        $lastMood = $last['mood'] ?? null;

        //average score
        $scores = $filled->map(fn($h) => $this->moodScoreMap[$h['mood']] ?? null)->filter();
        $avgScore = $scores->count() ? round($scores->avg(), 2) : null;

        //mood streak 
        $streak = 0;
        $streakMood = null;
        $reversed = $history->reverse();
        foreach ($reversed as $h) {
            if ($h['mood'] === null) break;
            if ($streak === 0) {
                $streak = 1;
                $streakMood = $h['mood'];
            } else {
                if ($h['mood'] === $streakMood) $streak++; else break;
            }
        }
        $series = $history->map(fn($h) => $h['mood'] ? ($this->moodScoreMap[$h['mood']] ?? 3) : null)->toArray();

        $sparkline = $this->buildSparklineArray($series);

        $emojiMap = [
            'sad' => '😢',
            'angry' => '😠',
            'anxious' => '😟',
            'normal' => '😐',
            'indifferent' => '🤷',
            'happy' => '😊',
            'relaxed' => '😌',
        ];

        $historyOut = $history->map(fn($h) => [
            'date' => $h['date'],
            'mood' => $h['mood'],
            'emoji' => $h['mood'] ? ($emojiMap[$h['mood']] ?? '🙂') : null,
            'note' => $h['note'],
        ])->values();

        $summary = [
            'most_common' => $mostCommon,
            'last_mood' => $lastMood,
            'avg_score' => $avgScore,
            'streak' => $streak,
            'streak_mood' => $streakMood,
        ];

        return Inertia::render('Mood/Report', [
            'history' => $historyOut,
            'sparkline' => $sparkline,
            'summary' => $summary,
        ]);
    }

    
    public function historyJson(Request $request)
    {
        $user = $request->user();
        $days = $request->get('days', 30);
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = Mood::where('user_id', $user->id)
            ->whereDate('date', '>=', $start->toDateString())
            ->orderBy('date', 'asc')
            ->get();

        return response()->json($rows);
    }

   
    protected function buildSparklineArray(array $series)
    {
        //
        $out = [];
        $last = 3;
        foreach ($series as $v) {
            if ($v === null) {
                $out[] = $last;
            } else {
                $out[] = $v;
                $last = $v;
            }
        }
        return $out;
    }
}
