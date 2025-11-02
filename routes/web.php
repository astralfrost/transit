<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // ✅ needed for logout
use App\Http\Livewire\Admin\{Routes, Buses, Drivers, BusTypes, Schedules, Fares};
use App\Http\Livewire\User\Schedules as UserSchedules;

// ----------------------------------------
// User-facing schedule (no auth required)
// ----------------------------------------
Route::get('/', UserSchedules::class)
    ->name('user.schedules'); // Livewire page component

// ----------------------------------------
// Auth routes (LoginForm)
// ----------------------------------------
// Instead of using the Livewire class as a page component, return the Blade view
Route::get('/login', function () {
    return view('auth.login'); // The wrapper Blade view for Livewire login-form
})->name('login')->middleware('guest');

// Optional: logout route
Route::post('/logout', function () {
    Auth::logout(); // ✅ use facade instead of auth() helper
    return redirect()->route('login');
})->name('logout');

// ----------------------------------------
// Admin section (requires authentication)
// ----------------------------------------
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/routes', Routes::class)->name('admin.routes');
    Route::get('/buses', Buses::class)->name('admin.buses');
    Route::get('/drivers', Drivers::class)->name('admin.drivers');
    Route::get('/schedules', Schedules::class)->name('admin.schedules');
    Route::get('/fares', Fares::class)->name('admin.fares');
});

// ----------------------------------------
// Dashboard & Profile (optional)
// ----------------------------------------
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::view('/profile', 'profile')->name('profile');
});

// ----------------------------------------
// Include other auth routes if needed
// ----------------------------------------
require __DIR__.'/auth.php';
