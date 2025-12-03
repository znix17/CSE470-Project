<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Get the currently logged-in user
        $user = Auth::user();

        // Pass it to the Inertia Dashboard page
        return Inertia::render('Dashboard', [
            'user' => $user,
        ]);
    }
}
