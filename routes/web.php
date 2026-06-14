<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard — all roles
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('admin/dashboard', function () {
        return view('dashboard.adminDashboard');
    })->name('dashboard.adminDashboard');

    // Reception: manage rooms page
    Route::get('/rooms', [RoomController::class, 'manage'])
        ->name('rooms.manage')
        ->middleware('role:reception');

    // Reception: set room status
    Route::patch('/rooms/{room}/status', [RoomController::class, 'setStatus'])
        ->name('rooms.setStatus')
        ->middleware('role:reception');

    // Department clearances
    Route::patch('/rooms/{room}/clear/{department}', [RoomController::class, 'clear'])
        ->name('rooms.clear')
        ->middleware('role:housekeeping|maintenance|it');

    // Supervisor: confirm
    Route::patch('/rooms/{room}/confirm', [RoomController::class, 'confirm'])
        ->name('rooms.confirm')
        ->middleware('role:supervisor');

    // Supervisor: confirmations page
    Route::get('/supervisor/confirmations', [RoomController::class, 'confirmations'])
        ->name('supervisor.confirmations')
        ->middleware('role:supervisor');

    // All roles: clearance history
    Route::get('/clearances/history', [RoomController::class, 'history'])
        ->name('clearances.history');

        Route::get('/rooms', [RoomController::class,'index'])
    ->name('rooms.index');

Route::get('/rooms/{room}', [RoomController::class,'show'])
    ->name('rooms.show');

});