<?php

namespace App\Filament\Resources\Naps\Pages;

use App\Filament\Resources\Concerns\ArchiveHeaderAction;
use App\Filament\Resources\Naps\NapResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNaps extends ListRecords
{
    protected static string $resource = NapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ArchiveHeaderAction::make('naps'),
            CreateAction::make()
                ->createAnother(false)
                ->mutateDataUsing(fn (array $data): array => [...$data, 'user_id' => auth()->id()])
                ->modalWidth('2xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
