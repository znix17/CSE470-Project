<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Auth::user()->journals()->latest()->get();

        return Inertia::render('Journal/Index', [
            'journals' => $journals,
        ]);
    }

    public function create()
    {
        return Inertia::render('Journal/PlaceholderCreate');
    }

    // public function store(Request $request)
    // {
    //     $journal = Journal::create([
    //         'user_id' => Auth::id(),
    //         'title' => $request->title ?? 'Untitled Journal',
    //     ]);

    //     // Return Inertia with the new journal data
    //     return Inertia::render('Journal/Show', [
    //         'journal' => $journal->load('entries'),
    //     ]);
    // }

    // public function show(Journal $journal)
    // {
    //     $this->authorize('view', $journal);

    //     return Inertia::render('Journal/Show', [
    //         'journal' => $journal,
    //     ]);
    // }
}
