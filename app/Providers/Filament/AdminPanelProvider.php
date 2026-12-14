<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Pages\StaffLogin;
use App\Filament\Pages\AccountSettings;
use App\Filament\Pages\AuditLogs;
use App\Filament\Pages\MyProfile;
use App\Filament\Widgets\DashboardOverviewWidget;
use App\Http\Middleware\ApplySessionLifetime;
use App\Http\Middleware\EnforceSessionTimeout;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(StaffLogin::class)
            ->revealablePasswords()
            ->databaseNotifications()
            ->databaseNotificationsPollingInterval('5s')
            ->brandName('NAP Monitoring System')
            ->brandLogo(fn (): HtmlString => new HtmlString(
                view('filament.partials.brand-lockup', [
                    'logo' => asset('images/parasat-logo-black.png'),
                ])->render(),
            ))
            ->darkModeBrandLogo(fn (): HtmlString => new HtmlString(
                view('filament.partials.brand-lockup', [
                    'logo' => asset('images/parasat-logo-white.png'),
                ])->render(),
            ))
            ->brandLogoHeight('3.1rem')
            ->colors([
                'primary' => Color::Sky,
            ])
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): View => view('filament.partials.panel-styles'),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn (): View => view('filament.partials.topbar-location'),
            )
            ->renderHook(
                PanelsRenderHook::SCRIPTS_AFTER,
                fn (): View => view('filament.partials.panel-scripts'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->userMenuItems([
                Action::make('editProfile')
                    ->label('My profile')
                    ->icon('heroicon-o-user-circle')
                    ->url(fn (): string => MyProfile::getUrl(panel: 'admin')),
                Action::make('profileSettings')
                    ->label('Settings')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->url(fn (): string => AccountSettings::getUrl(panel: 'admin').'#admin-security-settings'),
<<<<<<< Updated upstream
                Action::make('auditLogs')
                    ->label('Audit logs')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->url(fn (): string => AuditLogs::getUrl(panel: 'admin')),
=======
                Action::make('logout')
                    ->label('Sign out')
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->url(fn (): string => route('logout'))
                    ->postToUrl(),
>>>>>>> Stashed changes
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                DashboardOverviewWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                ApplySessionLifetime::class,
                StartSession::class,
                EnforceSessionTimeout::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
