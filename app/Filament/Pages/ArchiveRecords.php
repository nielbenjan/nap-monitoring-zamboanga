<?php

namespace App\Filament\Pages;

use App\Http\Controllers\ArchiveController;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;

class ArchiveRecords extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'archive';

    protected static ?string $title = 'Archived records';

    protected string $view = 'filament.pages.archive-records';

    protected Width|string|null $maxContentWidth = Width::Full;

    protected function getViewData(): array
    {
        return [
            ...app(ArchiveController::class)->getArchiveData(request()),
            'archivePageUrl' => static::getUrl(panel: Filament::getCurrentPanel()->getId()),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn (): string => $this->getReturnUrl()),
        ];
    }

    private function getReturnUrl(): string
    {
        $previousUrl = url()->previous();
        $previousHost = parse_url($previousUrl, PHP_URL_HOST);
        $previousPath = parse_url($previousUrl, PHP_URL_PATH);
        $panelId = Filament::getCurrentPanel()->getId();
        $archivePath = parse_url(static::getUrl(panel: $panelId), PHP_URL_PATH);

        if (($previousHost !== null && $previousHost !== request()->getHost()) || in_array($previousPath, ['/archive', $archivePath], true)) {
            return Dashboard::getUrl(panel: $panelId);
        }

        return $previousUrl;
    }

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null && ($user->role === 'ADMIN' || $user->isStaff());
    }
}
