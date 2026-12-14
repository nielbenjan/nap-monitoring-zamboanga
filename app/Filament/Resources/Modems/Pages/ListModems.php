<?php

namespace App\Filament\Resources\Modems\Pages;

use App\Filament\Resources\Concerns\ArchiveHeaderAction;
use App\Filament\Resources\Modems\ModemResource;
use App\Filament\Widgets\ModemInventoryOverview;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListModems extends ListRecords
{
    protected static string $resource = ModemResource::class;

    protected function getHeaderWidgets(): array
    {
        return [ModemInventoryOverview::class];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    protected function getHeaderActions(): array
    {
        return [
            ArchiveHeaderAction::make('modems'),
            Action::make('addModem')
                ->label('Add Modem')
                ->icon('heroicon-o-plus')
                ->url(ModemResource::getUrl('create')),
        ];
    }
}
