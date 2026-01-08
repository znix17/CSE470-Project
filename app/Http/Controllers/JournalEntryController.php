<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JournalEntryController extends Controller
{
    public function store(Journal $journal, Request $request)
    {

        if ($journal->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:4096', // 4MB
        ]);

        $entry = $journal->entries()->create([
            'title' => $request->title ?? 'Untitled Entry',
            'content' => $request->content,
            'image_path' => $request->file('image')
                ? $request->file('image')->store('entries', 'public')
                : null,
        ]);

        
        return redirect()->route('journals.show', $journal);
    }
}
