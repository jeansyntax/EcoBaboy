<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthReportController;
use App\Http\Controllers\PenController;
use App\Http\Controllers\PigBatchController;
use App\Http\Controllers\SimulatorController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('welcome');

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
    Route::resource('health', HealthReportController::class)->only(['index', 'create', 'store']);
    Route::get('/asf-map', [\App\Http\Controllers\AsfMapController::class, 'index'])->name('asf.map');
    Route::get('/alerts', [\App\Http\Controllers\AlertController::class, 'index'])->name('alerts');
    Route::post('/alerts/read', [\App\Http\Controllers\AlertController::class, 'readAll'])->name('alerts.read');
    Route::get('/farm-location', [\App\Http\Controllers\FarmLocationController::class, 'edit'])->name('farm.location');
    Route::post('/farm-location', [\App\Http\Controllers\FarmLocationController::class, 'update'])->name('farm.location.save');
    Route::get('/biosecurity', [\App\Http\Controllers\BiosecurityController::class, 'index'])->name('biosecurity');
    Route::post('/biosecurity', [\App\Http\Controllers\BiosecurityController::class, 'store'])->name('biosecurity.save');
    Route::get('/pigs/{pig}', [\App\Http\Controllers\PigRecordController::class, 'show'])->name('pigs.show')->whereNumber('pig');
    Route::post('/pigs/{pig}/records', [\App\Http\Controllers\PigRecordController::class, 'store'])->name('pigs.records.store');
    Route::delete('/pigs/{pig}/records/{record}', [\App\Http\Controllers\PigRecordController::class, 'destroy'])->name('pigs.records.destroy');
    Route::resource('movements', \App\Http\Controllers\MovementController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/schedule', [\App\Http\Controllers\ScheduleController::class, 'index'])->name('schedule');
    Route::get('/schedule/create', [\App\Http\Controllers\ScheduleController::class, 'create'])->name('schedule.create');
    Route::post('/schedule', [\App\Http\Controllers\ScheduleController::class, 'store'])->name('schedule.store');
    Route::post('/schedule/template', [\App\Http\Controllers\ScheduleController::class, 'template'])->name('schedule.template');
    Route::post('/schedule/{task}/done', [\App\Http\Controllers\ScheduleController::class, 'done'])->name('schedule.done');
    Route::delete('/schedule/{task}', [\App\Http\Controllers\ScheduleController::class, 'destroy'])->name('schedule.destroy');
    Route::get('/asf-map/data', [\App\Http\Controllers\AsfMapController::class, 'data'])->name('asf.data');
});


Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/{report}/resolve', [AdminController::class, 'resolve'])->name('resolve');
    Route::post('/reports/{report}/asf', [AdminController::class, 'setAsf'])->name('asf.set');
    Route::post('/asf-settings', [AdminController::class, 'saveAsfSettings'])->name('asf.save');
    Route::get('/asf/report', [AdminController::class, 'asfReport'])->name('asf.report');
    Route::get('/asf/export', [AdminController::class, 'asfExport'])->name('asf.export');
    Route::get('/asf/{report}', [AdminController::class, 'asfCase'])->name('asf.case')->whereNumber('report');
    Route::get('/biosecurity', [AdminController::class, 'biosecurity'])->name('biosecurity');
    Route::get('/standards', [AdminController::class, 'standards'])->name('standards');
    Route::post('/standards', [AdminController::class, 'saveStandards'])->name('standards.save');
});
