<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntryBlockController extends Controller
{
    public function store(Entry $entry, Request $request)
    {
        abort_if($entry->journal->user_id !== Auth::id(), 403);

        $request->validate([
            'type' => 'required|in:text,image',
            'content' => 'required|string',
        ]);

        $position = ($entry->blocks()->max('position') ?? 0) + 1;

        $entry->blocks()->create([
            'type' => $request->type,
            'content' => $request->content,
            'position' => $position,
        ]);

        return redirect()->back();
    }
}
