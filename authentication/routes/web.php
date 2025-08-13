<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\GoogleAuthController; // Correct import

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

// Google OAuth routes
Route::get('auth/google/login', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('auth/google/callback', [GoogleAuthController::class, 'callbackGoogle'])->name('google.callback');

// Protected Google API routes
Route::middleware(['auth'])->group(function () {
    Route::get('/calendar', [GoogleAuthController::class, 'showCalendar'])->name('calendar');
    Route::get('/email', [GoogleAuthController::class, 'showEmails'])->name('email');
    Route::get('/todos', [GoogleAuthController::class, 'showTodos'])->name('todos');
});
