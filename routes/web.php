<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeddingLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthReportController;
use App\Http\Controllers\PenController;
use App\Http\Controllers\PigBatchController;
use App\Http\Controllers\SimulatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/simulator', [SimulatorController::class, 'index'])->name('simulator');

    Route::resource('pens', PenController::class);
    Route::resource('pigs', PigBatchController::class)->except('show');
    Route::resource('bedding', BeddingLogController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('health', HealthReportController::class)->only(['index', 'create', 'store']);
});


Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/{report}/resolve', [AdminController::class, 'resolve'])->name('resolve');
    Route::get('/standards', [AdminController::class, 'standards'])->name('standards');
    Route::post('/standards', [AdminController::class, 'saveStandards'])->name('standards.save');
});
