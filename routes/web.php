<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\FirstAdminController;
use App\Http\Controllers\LcpController;
use App\Http\Controllers\ModemController;
use App\Http\Controllers\NapController;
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
    Route::get('/login', fn () => redirect()->route('filament.admin.auth.login'))->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/setup', [FirstAdminController::class, 'create'])->name('setup');
    Route::post('/setup', [FirstAdminController::class, 'store'])->middleware('throttle:3,1')->name('setup.store');
});

Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::redirect('/landing', '/')->name('landing');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->middleware('throttle:5,1')->name('profile.password.update');

    Route::prefix('subscriber')->name('subscriber.')->middleware(EnsureSubscriber::class)->group(function (): void {
        Route::get('/dashboard', [SubscriberPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/packages', [SubscriberPortalController::class, 'packages'])->name('packages');
        Route::patch('/package', [SubscriberPortalController::class, 'updatePackage'])->name('package.update');
        Route::get('/profile', [SubscriberPortalController::class, 'profile'])->name('profile');
        Route::patch('/profile', [UserProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->middleware('throttle:5,1')->name('profile.password.update');
    });

    Route::middleware(EnsureAdministrator::class)->group(function (): void {
        Route::get('/dashboard', fn () => redirect()->route('filament.admin.pages.dashboard'))->name('dashboard');
        Route::get('/network-map', fn () => redirect()->route('filament.admin.pages.network-map'))->name('network-map');
        Route::get('/reports/download', [ReportController::class, 'download'])->name('reports.download');
        Route::get('/reports', fn () => redirect()->route('filament.admin.pages.reports', request()->query()))->name('reports.index');
        Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
        Route::post('/archive/{type}/{record}/restore', [ArchiveController::class, 'restore'])->name('archive.restore');

        Route::get('/packages', fn () => redirect()->route('filament.admin.resources.packages.index'))->name('packages.index');
        Route::resource('/packages', PackageController::class)->only(['store', 'update', 'destroy']);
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

    Route::get('/modems', fn () => redirect()->route('filament.admin.resources.modems.index'))->middleware(EnsureRolePermission::class.':lcps|naps|subscribers')->name('modems.index');
    Route::get('/modems/create', fn () => redirect()->route('filament.admin.resources.modems.index', ['action' => 'create']))->middleware(EnsureRolePermission::class.':lcps|naps|subscribers')->name('modems.create');
    Route::resource('/modems', ModemController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':lcps|naps|subscribers');

    Route::get('/olts', fn () => redirect()->route('filament.admin.resources.olts.index'))->middleware(EnsureRolePermission::class.':olts')->name('olts.index');
    Route::patch('/olts/{olt}/status', [OltController::class, 'toggleStatus'])->middleware(EnsureRolePermission::class.':olts')->name('olts.status');
    Route::resource('/olts', OltController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':olts');
    Route::get('/olts/{olt}/details', [OltController::class, 'details'])->middleware(EnsureRolePermission::class.':olts')->name('olts.details');
    Route::get('/lcps', fn () => redirect()->route('filament.admin.resources.lcps.index'))->middleware(EnsureRolePermission::class.':lcps')->name('lcps.index');
    Route::patch('/lcps/{lcp}/status', [LcpController::class, 'toggleStatus'])->middleware(EnsureRolePermission::class.':lcps')->name('lcps.status');
    Route::resource('/lcps', LcpController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':lcps');
    Route::get('/lcps/{lcp}/details', [LcpController::class, 'details'])->middleware(EnsureRolePermission::class.':lcps')->name('lcps.details');
    Route::get('/naps', fn () => redirect()->route('filament.admin.resources.naps.index'))->middleware(EnsureRolePermission::class.':naps')->name('naps.index');
    Route::resource('/naps', NapController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':naps');
    Route::get('/naps/{nap}/details', [NapController::class, 'details'])->middleware(EnsureRolePermission::class.':naps')->name('naps.details');
    Route::get('/subscribers/{subscriber}/details', [SubscriberController::class, 'details'])->middleware(EnsureRolePermission::class.':subscribers')->name('subscribers.details');
    Route::post('/subscribers/{subscriber}/restore', [SubscriberController::class, 'restore'])->middleware(EnsureRolePermission::class.':subscribers')->name('subscribers.restore');
    Route::get('/subscribers', fn () => redirect()->route('filament.admin.resources.subscribers.index'))->middleware(EnsureRolePermission::class.':subscribers')->name('subscribers.index');
    Route::resource('/subscribers', SubscriberController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureRolePermission::class.':subscribers');
});
