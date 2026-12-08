<?php

namespace App\Providers\Filament;

use App\Filament\PublicPages\PublicHome;
use App\Http\Middleware\RedirectAuthenticatedUsersToPortalHome;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PublicPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('public')
            ->path('')
            ->brandName('NAP Monitoring System')
            ->colors([
                'primary' => Color::Sky,
            ])
            ->topbar(false)
            ->navigation(false)
            ->maxContentWidth(Width::Full)
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): View => view('filament.partials.public-home-styles'),
            )
            ->pages([
                PublicHome::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                RedirectAuthenticatedUsersToPortalHome::class,
            ]);
    }
}
