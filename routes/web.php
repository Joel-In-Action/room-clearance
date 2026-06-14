<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', fn () => redirect()->route('dashboard'));
Route::middleware(['auth', 'role:admin, housekeeping'])->group(function () {


// Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard — all roles
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard.adminDashboard');

    // Reception: manage rooms page
    Route::get('/rooms', [RoomController::class, 'rooms'])
        ->name('rooms');

    Route::post('/new/room', [RoomController::class, 'store'])
    ->name('rooms.store');

    Route::get('/rooms/{room}', [RoomController::class, 'show'])
        ->name('rooms.show');

    // Reception: set room status
    Route::patch('/rooms/{room}/status', [RoomController::class, 'setStatus'])
        ->name('rooms.setStatus');

    // Department clearances
    Route::patch('/rooms/{room}/clear/{department}', [RoomController::class, 'clear'])
        ->name('rooms.clear');

    // Supervisor: confirm
    Route::patch('/rooms/{room}/confirm', [RoomController::class, 'confirm'])
        ->name('rooms.confirm');

    // Supervisor: confirmations page
    Route::get('/supervisor/confirmations', [RoomController::class, 'confirmations'])
        ->name('supervisor.confirmations');

    // All roles: clearance history
    Route::get('/clearances/history', [RoomController::class, 'history'])
        ->name('clearances.history');

});

Route::middleware(['auth', 'role:housekeeping'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

});