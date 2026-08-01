<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    Route::middleware('role:manager')->group(function () {
        Route::patch('/rooms/{room}/comment', [RoomController::class, 'updateComment'])->name('rooms.updateComment');
        Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
        Route::get('/rooms/{room}', [RoomController::class, 'show'])
        ->name('rooms.show');

    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::get('user', [ProfileController::class, 'index'])->name('users.index');
        Route::post('user', [ProfileController::class, 'store'])->name('users.store');
        Route::get('user/edit/{user}', [ProfileController::class, 'edit'])->name('users.edit');
        Route::put('user/{user}', [ProfileController::class, 'update'])->name('users.update');
        Route::delete('user/{user}', [ProfileController::class, 'destroy'])->name('users.destroy');

        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard.adminDashboard');

        Route::post('/new/room', [RoomController::class, 'store'])
        ->name('rooms.store');

    });

    Route::middleware('role:admin,reception,manager')->group(function () {

        // Reception: set room status
        Route::patch('/rooms/{room}/status', [RoomController::class, 'setStatus'])
            ->name('rooms.setStatus'); 
    });

    Route::middleware('role:admin,it,housekeeping,maintenance,manager')->group(function () {
        // Department clearances
        Route::patch('/rooms/{room}/clear/{department}', [RoomController::class, 'clear'])
            ->name('rooms.clear');
    });

    Route::middleware('role:admin,supervisor,manager')->group(function () {

        // Supervisor: confirm
        Route::patch('/rooms/{room}/confirm', [RoomController::class, 'confirm'])
            ->name('rooms.confirm');

        // Supervisor: confirmations page
        Route::get('/supervisor/confirmations', [RoomController::class, 'confirmations'])
            ->name('supervisor.confirmations');
    });

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/rooms', [RoomController::class, 'rooms'])
        ->name('rooms');

    // Common: room details
    // Route::get('/rooms/{room}', [RoomController::class, 'show'])
    //     ->name('rooms.show');

    // All roles: clearance history
    Route::get('/clearances/history', [RoomController::class, 'history'])
        ->name('clearances.history');
});