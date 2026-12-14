<?php

namespace App\Filament\Resources\Olts\Pages;

use App\Filament\Resources\Concerns\ArchiveHeaderAction;
use App\Filament\Resources\Olts\OltResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOlts extends ListRecords
{
    protected static string $resource = OltResource::class;

    protected static ?string $breadcrumb = 'Inventory';

    protected static ?string $title = 'OLT Inventory';

    protected function getHeaderActions(): array
    {
        return [
            ArchiveHeaderAction::make('olts'),
            CreateAction::make()
                ->label('Add OLT')
                ->createAnother(false)
                ->mutateDataUsing(fn (array $data): array => [...$data, 'user_id' => auth()->id()])
                ->modalWidth('2xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
