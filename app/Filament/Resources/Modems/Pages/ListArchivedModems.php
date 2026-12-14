<?php

namespace App\Filament\Resources\Modems\Pages;

use App\Filament\Resources\Modems\ModemResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListArchivedModems extends ListRecords
{
    protected static string $resource = ModemResource::class;

    protected static ?string $title = 'Archived Modems';

    protected function getTableQuery(): Builder
    {
        return ModemResource::getEloquentQuery()->onlyTrashed();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToInventory')
                ->label('Back to Inventory')
                ->icon('heroicon-o-arrow-left')
                ->url(ModemResource::getUrl('index')),
        ];
    }
}
