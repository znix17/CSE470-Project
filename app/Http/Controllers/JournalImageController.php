<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JournalImageController extends Controller
{
    public function __invoke(Request $request, Entry $entry)
    {
        abort_unless($entry->journal->user()->is($request->user()), 403);
        $path = $entry->image_path;
        abort_unless($path && str_starts_with($path, 'entries/') && !str_contains($path, '..'), 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
