<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JournalController extends Controller
{
   public function index(Request $request)
    {
        $journals = Journal::where('user_id', auth()->id())
            ->withCount('entries')
            ->when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->favorites, fn($q) => $q->where('favorite', true))
            ->when($request->sort === 'oldest', fn($q) => $q->oldest())
            ->when($request->sort === 'favorites', fn($q) => $q->orderByDesc('favorite')->latest())
            ->when(!$request->sort || $request->sort === 'newest', fn($q) => $q->latest())
            ->get();

        return Inertia::render('Journal/Index', [
            'journals' => $journals,
            'filters' => $request->only(['search', 'favorites', 'sort']),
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

        $pages = $journal->entries()->reorder('id')->paginate(1);

        if ($pages->currentPage() > $pages->lastPage()) {
            return to_route('journals.show', [$journal, 'page' => $pages->lastPage()]);
        }

        return Inertia::render('Journal/Show', [
            'journal' => $journal,
            'entry' => $pages->items()[0] ?? null,
            'pageNumber' => $pages->currentPage(),
            'pageCount' => $pages->total(),
        ]);
    }
    public function toggleFavorite(Journal $journal)
    {
        // ensure user owns this journal
        if ($journal->user_id !== auth()->id()) {
            abort(403);
        }

        $journal->favorite = !$journal->favorite;
        $journal->save();

        return response()->json(['favorite' => $journal->favorite]);
    }

}
