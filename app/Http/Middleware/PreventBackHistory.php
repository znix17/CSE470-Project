<?php

namespace App\Http\Middleware;

use Closure;
use Inertia\Inertia;

class PreventBackHistory
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        //prevent caching
        $response->header('Cache-Control','no-cache, no-store, max-age=0, must-revalidate')
                 ->header('Pragma','no-cache')
                 ->header('Expires','Sat, 01 Jan 2000 00:00:00 GMT');

        
        if (!auth()->check() && $request->isMethod('GET') && !$request->header('X-Inertia')) {
            return Inertia::location(route('login'));
        }

        return $response;
    }
}
