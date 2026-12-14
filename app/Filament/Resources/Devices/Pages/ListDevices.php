<?php

namespace App\Filament\Resources\Devices\Pages;

use App\Filament\Resources\Concerns\ArchiveHeaderAction;
use App\Filament\Resources\Devices\DeviceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevices extends ListRecords
{
    protected static string $resource = DeviceResource::class;

    protected static ?string $breadcrumb = 'List';

    protected static ?string $title = 'Devices';

    protected function getHeaderActions(): array
    {
        return [
            ArchiveHeaderAction::make(),
            CreateAction::make()
                ->label('Add Device')
                ->createAnother(false)
                ->modalWidth('2xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
