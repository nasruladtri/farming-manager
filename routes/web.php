<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class , 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

use App\Http\Controllers\FarmController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\EggProductionController;
use App\Http\Controllers\FeedUsageController;
use App\Http\Controllers\MortalityController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\FeedPriceController;
use App\Http\Controllers\EggPriceController;
use App\Http\Controllers\FeedStandardController;
use App\Http\Controllers\VaccineScheduleController;
use App\Http\Controllers\ReportController;

Route::middleware('auth')->group(function () {
    Route::resource('farms', FarmController::class);
    Route::resource('batches', BatchController::class);
    Route::resource('egg-productions', EggProductionController::class);
    Route::resource('feed-usages', FeedUsageController::class);
    Route::resource('mortalities', MortalityController::class);
    Route::resource('health-records', HealthRecordController::class);
    Route::resource('feed-prices', FeedPriceController::class);
    Route::resource('egg-prices', EggPriceController::class);

    Route::get('feed-standards', [FeedStandardController::class , 'index'])->name('feed-standards.index');
    Route::get('vaccine-schedules', [VaccineScheduleController::class , 'index'])->name('vaccine-schedules.index');

    Route::get('reports', [ReportController::class , 'index'])->name('reports.index');
    Route::get('reports/export', [ReportController::class , 'exportCsv'])->name('reports.export');

    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';