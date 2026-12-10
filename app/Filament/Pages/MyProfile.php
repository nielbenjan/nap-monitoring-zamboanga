<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

class MyProfile extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Profile';

    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $slug = 'my-profile';

    protected static ?string $title = 'My profile';

    protected string $view = 'filament.pages.my-profile';

    protected Width|string|null $maxContentWidth = Width::Full;

    protected ?string $subheading = 'View and update your personal and contact information.';

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null && $user->role !== 'SUBSCRIBER';
    }
}
