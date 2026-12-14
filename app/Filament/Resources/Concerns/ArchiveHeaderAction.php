<?php

namespace App\Filament\Resources\Concerns;

use App\Filament\Pages\ArchiveRecords;
use Filament\Actions\Action;
use Filament\Facades\Filament;

class ArchiveHeaderAction
{
    public static function make(string $type = 'all'): Action
    {
        return Action::make('archive')
            ->label('Archive')
            ->icon('heroicon-o-archive-box')
            ->color('gray')
            ->url(ArchiveRecords::getUrl(
                parameters: ['type' => $type],
                panel: Filament::getCurrentPanel()->getId(),
            ));
    }
}
