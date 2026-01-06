<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController; // Увери се, че това е тук
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
// use App\Http\Controllers\ProfileController; // Това НЕ ни трябва при Livewire Breeze

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Livewire използва Route::view за дашборда
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// === ТУК Е ПОПРАВКАТА ===
// Livewire версията на Breeze очаква маршрут с име 'profile', 
// който зарежда директно 'profile' view-то, без контролер.
Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Група за твоите курсове
Route::middleware(['auth'])->group(function () {
    // Твоят къстъм контролер за курсовете
    Route::resource('courses', CourseController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('courses', CourseController::class);
    Route::resource('instructors', InstructorController::class);
    Route::resource('organizations', OrganizationController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('users', UserController::class)->except(['edit', 'update']); // Само създаване и триене
});
require __DIR__.'/auth.php';