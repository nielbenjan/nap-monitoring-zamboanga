<?php

namespace App\Filament\PublicPages;

use Filament\Pages\Page;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;

class PublicHome extends Page
{
    protected static ?string $title = '';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.public-home';

    public static function getRoutePath(Panel $panel): string
    {
        return '/';
    }

    public function getHeading(): string|Htmlable|null
    {
        return null;
    }

    public static function canAccess(): bool
    {
        return true;
    }
}
