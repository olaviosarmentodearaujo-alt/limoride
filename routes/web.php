<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Regular users
    Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');

    // Manager and Admin
    Route::middleware(['role:admin,manager'])->prefix('manager')->name('manager.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'manager'])->name('dashboard');
        Route::get('/reports',   [DashboardController::class, 'reports'])->name('reports');
    });

    // Admin only
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard',         [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/users',             [DashboardController::class, 'manageUsers'])->name('users');
        Route::get('/users/create',      [DashboardController::class, 'createUser'])->name('users.create');
        Route::post('/users/store',      [DashboardController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [DashboardController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}',      [DashboardController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}',   [DashboardController::class, 'destroyUser'])->name('users.destroy');
    });

});