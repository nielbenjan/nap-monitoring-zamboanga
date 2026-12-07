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
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([Device::class, Lcp::class, Modem::class, Nap::class, Olt::class, Package::class, Role::class, Subscriber::class, User::class] as $model) {
            $model::observe(AuditableObserver::class);
        }
    }
}
