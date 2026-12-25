<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use Illuminate\Http\Request;               
use Illuminate\Support\Facades\Auth;   

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// Email verification notice page
Route::get('/email/verify', function () {
    return Inertia::render('Auth/VerifyEmail'); // Or Blade if not using Inertia
})->middleware('auth')->name('verification.notice');

// Handle the email verification link
Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['auth', 'signed'])
    ->name('verification.verify');

// Resend verification link
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
#logout route
Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->middleware('auth')->name('logout');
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
    ->middleware(['auth', 'verified']);


use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TodayTaskController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/today/tasks', [TodayTaskController::class, 'store'])->name('today.tasks.store');
    Route::patch('/today/tasks/{index}', [TodayTaskController::class, 'update'])->whereNumber('index')->name('today.tasks.update');
});
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware([ 'auth', 'verified' ])
    ->name('dashboard');


Route::middleware([ 'auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\JournalController;
use App\Http\Controllers\JournalEntryController;

Route::middleware(['auth', "verified"])->group(function () {
    Route::get('/journals', [JournalController::class, 'index'])->name('journals.index');
    Route::get('/journals/create', [JournalController::class, 'create'])->name('journals.create');
    Route::post('/journals', [JournalController::class, 'store'])->name('journals.store');
    Route::get('/journals/{journal}', [JournalController::class, 'show'])->name('journals.show');

    Route::get('/entries/{entry}/image', \App\Http\Controllers\JournalImageController::class)->name('entries.image');
    Route::post('/journals/{journal}/entries', [JournalEntryController::class, 'store'])->name('journals.entries.store');
    Route::post('/entries/{entry}/favorite', [\App\Http\Controllers\JournalEntryController::class, 'toggleFavorite'])
    ->name('entries.toggleFavorite');
    Route::post('/journals/{journal}/favorite', [JournalController::class, 'toggleFavorite'])
    ->name('journals.toggleFavorite');

});




use App\Http\Controllers\PlanController;
Route::middleware([ 'auth', 'verified' ])->group(function () {
    Route::get('/plan/create', [PlanController::class, 'create'])->name('plan.create');
    Route::patch('/plan/meetings/{meeting}', [\App\Http\Controllers\PlannerMeetingController::class, 'update'])
        ->whereUuid('meeting')->name('plan.meetings.update');
    Route::post('/plan/day', [PlanController::class, 'store'])->name('plan.store');
    Route::post('/plan/weekly', [PlanController::class, 'storeWeekly'])->name('plan.weekly.store');
});

use App\Http\Controllers\MoodController;
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/mood', [MoodController::class, 'store'])->name('mood.store');
    Route::get('/mood/today', [MoodController::class, 'today'])->name('mood.today');
    Route::get('/mood', [MoodController::class, 'index'])->name('mood.report');
    //optional for now
    Route::get('/mood/history.json', [MoodController::class, 'historyJson'])->name('mood.history.json');
});

use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ScheduleSlotController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/schedule', [ScheduleController::class, 'index']) ->name('schedule.index');
    Route::get('/schedule/create', [ScheduleController::class, 'create']);
    Route::post('/schedule', [ScheduleController::class, 'store']);
    Route::get('/schedule/{schedule}', [ScheduleController::class, 'show'])->can('manage', 'schedule')->name('schedule.show');
    Route::get('/schedule/{schedule}/edit', [ScheduleController::class, 'edit'])->can('manage', 'schedule')->name('schedule.edit');
    Route::put('/schedule/{schedule}', [ScheduleController::class, 'update'])->can('manage', 'schedule')->name('schedule.update');
    Route::delete('/schedule/{schedule}', [ScheduleController::class, 'destroy'])->can('manage', 'schedule')->name('schedule.destroy');
    Route::scopeBindings()->middleware('can:manage,schedule')->group(function () {
        Route::post('/schedule/{schedule}/slots', [ScheduleSlotController::class, 'store'])->name('schedule.slots.store');
        Route::patch('/schedule/{schedule}/slots/{slot}', [ScheduleSlotController::class, 'update'])->name('schedule.slots.update');
        Route::delete('/schedule/{schedule}/slots/{slot}', [ScheduleSlotController::class, 'destroy'])->name('schedule.slots.destroy');
    });

});

use App\Http\Controllers\PomodoroController;

Route::middleware(['auth'])->group(function () {
    Route::get('/pomodoro', [PomodoroController::class, 'index'])->name('pomodoro.index');
    Route::post('/pomodoros', [PomodoroController::class, 'store'])->name('pomodoro.store');
});


require __DIR__.'/auth.php';
