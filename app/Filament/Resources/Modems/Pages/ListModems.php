<?php

namespace App\Filament\Resources\Modems\Pages;

use App\Filament\Resources\Modems\ModemInventoryWriter;
use App\Filament\Resources\Modems\ModemResource;
use App\Filament\Widgets\ModemInventoryOverview;
use Filament\Actions\CreateAction;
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
            CreateAction::make()
                ->label('Add Modem')
                ->modalHeading('Add Modem')
                ->modalSubmitActionLabel('Add')
                ->createAnother(false)
                ->using(fn (array $data) => app(ModemInventoryWriter::class)->create($data))
                ->modalWidth('2xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
