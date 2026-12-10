<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintExportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

/* ---------- Public ---------- */
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::post('/semak', [PortalController::class, 'quickTrack'])->name('track');
Route::post('/ai/tanya', [PortalController::class, 'askAi'])->name('ai.ask');
Route::post('/ai/reset', [PortalController::class, 'resetAi'])->name('ai.reset');

// The login form is a pop-up on the home page, so /login just reopens it
Route::get('/login', fn () => redirect()->route('home')->with('open_login', true))->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

/* ---------- Logged in ---------- */
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PDF export (access is checked inside the controller)
    Route::get('/export/complaints', [ComplaintExportController::class, 'list'])->name('complaints.export');
    Route::get('/complaints/{complaint}/pdf', [ComplaintExportController::class, 'single'])->name('complaints.pdf');

    // Student / staff
    Route::middleware('role:user')->group(function () {
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::resource('complaints', ComplaintController::class)
            ->only(['index', 'create', 'store', 'update', 'destroy']);
    });

    // Admin (head admin and unit workers)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/units', [AdminController::class, 'units'])->name('units');
        Route::post('/units/{complaint}/action', [AdminController::class, 'unitAction'])->name('units.action');

        // Head admin only
        Route::middleware('role:head')->group(function () {
            Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
            Route::get('/users', [AdminController::class, 'users'])->name('users');
            Route::patch('/complaints/{complaint}', [AdminController::class, 'update'])->name('complaints.update');
            Route::post('/complaints/{complaint}/complete', [AdminController::class, 'complete'])->name('complaints.complete');
        });
    });
});
