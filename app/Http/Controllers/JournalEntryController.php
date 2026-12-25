<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use App\Models\Journal;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    public function store(Journal $journal, Request $request)
    {
        abort_unless($journal->user()->is($request->user()), 403);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $entry = $journal->entries()->create([
            'title' => $data['title'] ?? null,
            'content' => $data['content'] ?? null,
            'image_path' => $request->file('image')?->store('entries', 'local'),
        ]);

        $page = $journal->entries()->where('id', '<=', $entry->id)->count();

        return to_route('journals.show', [$journal, 'page' => $page]);
    }

    public function toggleFavorite(Entry $entry, Request $request)
    {
        abort_unless($entry->journal->user()->is($request->user()), 403);
        $entry->favorite = !$entry->favorite;
        $entry->save();

        return response()->json(['favorite' => $entry->favorite]);
    }
}
