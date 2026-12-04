<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FirstAdminController;
use App\Http\Controllers\LcpController;
use App\Http\Controllers\ModemController;
use App\Http\Controllers\NapController;
use App\Http\Controllers\NetworkMapController;
use App\Http\Controllers\OltController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\SubscriberPortalController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\UserProfileController;
use App\Http\Middleware\EnsureAdministrator;
use App\Http\Middleware\EnsureRolePermission;
use App\Http\Middleware\EnsureSubscriber;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/subscriber/login', [SubscriberPortalController::class, 'login'])->name('subscriber.login');
    Route::post('/subscriber/login', [SubscriberPortalController::class, 'authenticate'])->middleware('throttle:5,1')->name('subscriber.login.store');
    Route::get('/subscriber/register', [SubscriberPortalController::class, 'register'])->name('subscriber.register');
    Route::post('/subscriber/register', [SubscriberPortalController::class, 'store'])->middleware('throttle:3,1')->name('subscriber.register.store');
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/admin/login', [SessionController::class, 'createAdmin'])->name('admin.login');
    Route::post('/admin/login', [SessionController::class, 'storeAdmin'])->middleware('throttle:5,1')->name('admin.login.store');
    Route::get('/setup', [FirstAdminController::class, 'create'])->name('setup');
    Route::post('/setup', [FirstAdminController::class, 'store'])->middleware('throttle:3,1')->name('setup.store');
});

Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::view('/', 'landing')->name('landing');

Route::middleware('auth')->group(function (): void {
    Route::patch('/profile', [UserProfileController::class, 'update'])->name('profile.update');

    Route::prefix('subscriber')->name('subscriber.')->middleware(EnsureSubscriber::class)->group(function (): void {
        Route::get('/dashboard', [SubscriberPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/packages', [SubscriberPortalController::class, 'packages'])->name('packages');
        Route::patch('/package', [SubscriberPortalController::class, 'updatePackage'])->name('package.update');
        Route::get('/profile', [SubscriberPortalController::class, 'profile'])->name('profile');
        Route::patch('/profile', [SubscriberPortalController::class, 'updateProfile'])->name('profile.update');
    });

    Route::middleware(EnsureAdministrator::class)->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/network-map', [NetworkMapController::class, 'index'])->name('network-map');
        Route::get('/reports/download', [ReportController::class, 'download'])->name('reports.download');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
        Route::post('/archive/{type}/{record}/restore', [ArchiveController::class, 'restore'])->name('archive.restore');

        Route::resource('/packages', PackageController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::post('/packages/bulk-status', [PackageController::class, 'bulkStatus'])->name('packages.bulk-status');
        Route::post('/packages/{package}/restore', [PackageController::class, 'restore'])->name('packages.restore');

        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/active', [UserManagementController::class, 'toggleActive'])->name('users.active');

        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        Route::put('/roles/users/{user}', [RoleController::class, 'assign'])->name('roles.assign');
    });

    Route::patch('/olts/{olt}/status', [OltController::class, 'toggleStatus'])->middleware(EnsureRolePermission::class.':olts')->name('olts.status');
    Route::resource('/olts', OltController::class)->only(['index', 'store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':olts');
    Route::get('/olts/{olt}/details', [OltController::class, 'details'])->middleware(EnsureRolePermission::class.':olts')->name('olts.details');
    Route::patch('/lcps/{lcp}/status', [LcpController::class, 'toggleStatus'])->middleware(EnsureRolePermission::class.':lcps')->name('lcps.status');
    Route::resource('/lcps', LcpController::class)->only(['index', 'store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':lcps');
    Route::get('/lcps/{lcp}/details', [LcpController::class, 'details'])->middleware(EnsureRolePermission::class.':lcps')->name('lcps.details');
    Route::resource('/naps', NapController::class)->only(['index', 'store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':naps');
    Route::get('/naps/{nap}/details', [NapController::class, 'details'])->middleware(EnsureRolePermission::class.':naps')->name('naps.details');
    Route::get('/subscribers/{subscriber}/details', [SubscriberController::class, 'details'])->middleware(EnsureRolePermission::class.':subscribers')->name('subscribers.details');
    Route::resource('/modems', ModemController::class)->only(['index', 'create', 'store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':lcps|naps|subscribers');
    Route::post('/subscribers/{subscriber}/restore', [SubscriberController::class, 'restore'])->middleware(EnsureRolePermission::class.':subscribers')->name('subscribers.restore');
    Route::resource('/subscribers', SubscriberController::class)->only(['index', 'store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':subscribers');
});
