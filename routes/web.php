<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Middleware\PreventBackHistory;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

use App\Http\Controllers\WeatherController;
Route::get('/weather', [WeatherController::class, 'getWeather'])
    ->middleware(['auth', 'verified', PreventBackHistory::class]);


use App\Http\Controllers\DashboardController;
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware([ 'auth', 'verified', PreventBackHistory::class ])
    ->name('dashboard');


Route::middleware([ 'auth', 'verified', PreventBackHistory::class ])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\JournalController;
Route::middleware([ 'auth', PreventBackHistory::class ])->group(function () {
    Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
    
    // temp webpage
    Route::get('/journal/create', function() {
        return Inertia::render('Journal/PlaceholderCreate');
    })->name('journal.create');

    Route::get('/journal/{journal}', [JournalController::class, 'show'])->name('journal.show');
});


use App\Http\Controllers\PlanController;
Route::middleware([ 'auth', PreventBackHistory::class ])->group(function () {
    Route::get('/plan/create', [PlanController::class, 'create'])->name('plan.create');
    Route::post('/plan/day', [PlanController::class, 'store'])->name('plan.store');
    Route::post('/plan/weekly', [PlanController::class, 'storeWeekly'])->name('plan.weekly.store');
});

use App\Http\Controllers\MoodController;
Route::middleware(['auth', 'verified', PreventBackHistory::class])->group(function () {
    Route::post('/mood', [MoodController::class, 'store'])->name('mood.store');
    Route::get('/mood/today', [MoodController::class, 'today'])->name('mood.today');
    Route::get('/mood', [MoodController::class, 'index'])->name('mood.report');
    //optional for now
    Route::get('/mood/history.json', [MoodController::class, 'historyJson'])->name('mood.history.json');
});


require __DIR__.'/auth.php';
