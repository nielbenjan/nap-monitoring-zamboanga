<?php

namespace App\Providers;

use App\Models\Device;
use App\Models\Lcp;
use App\Models\Modem;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Role;
use App\Models\Subscriber;
use App\Models\User;
use App\Observers\AuditableObserver;
use App\Services\LoginAttemptPolicy;
use App\Support\WindowsSafeFilesystem;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('files', WindowsSafeFilesystem::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Failed::class, function (Failed $event): void {
            app(LoginAttemptPolicy::class)->recordFailure($event->user instanceof User ? $event->user : null);
        });
        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User) {
                app(LoginAttemptPolicy::class)->recordSuccess($event->user);
            }
        });

        foreach ([Device::class, Lcp::class, Modem::class, Nap::class, Olt::class, Package::class, Role::class, Subscriber::class, User::class] as $model) {
            $model::observe(AuditableObserver::class);
        }
    }
}
