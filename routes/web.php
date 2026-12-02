<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FirstAdminController;
use App\Http\Controllers\LcpController;
use App\Http\Controllers\NapController;
use App\Http\Controllers\NetworkMapController;
use App\Http\Controllers\OltController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/setup', [FirstAdminController::class, 'create'])->name('setup');
    Route::post('/setup', [FirstAdminController::class, 'store'])->middleware('throttle:3,1')->name('setup.store');
});

Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/network-map', [NetworkMapController::class, 'index'])->name('network-map');
    Route::get('/reports/download', [ReportController::class, 'download'])->name('reports.download');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
    Route::post('/archive/{type}/{record}/restore', [ArchiveController::class, 'restore'])->name('archive.restore');

    Route::resource('/olts', OltController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/lcps', LcpController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('/naps', NapController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::post('/packages/bulk-status', [PackageController::class, 'bulkStatus'])->name('packages.bulk-status');
    Route::post('/packages/{package}/restore', [PackageController::class, 'restore'])->name('packages.restore');
    Route::resource('/packages', PackageController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::post('/subscribers/{subscriber}/restore', [SubscriberController::class, 'restore'])->name('subscribers.restore');
    Route::resource('/subscribers', SubscriberController::class)->only(['index', 'store', 'update', 'destroy']);
});
