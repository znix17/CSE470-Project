<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JournalController extends Controller
{
    public function index()
    {
        $journals = auth()->user()->journals()->latest()->get();

        return Inertia::render('Journal/Index', [
            'journals' => $journals,
        ]);
    }

    public function create()
    {
        return Inertia::render('Journal/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $journal = auth()->user()->journals()->create($validated);

        return redirect()->route('journals.show', $journal);
    }

    public function show(Journal $journal)
    {
        // Ensure user owns the journal
        if ($journal->user_id !== auth()->id()) {
            abort(403);
        }

        // Load entries with newest first
        $journal->load('entries');

        return Inertia::render('Journal/Show', [
            'journal' => $journal,
        ]);
    }
}
