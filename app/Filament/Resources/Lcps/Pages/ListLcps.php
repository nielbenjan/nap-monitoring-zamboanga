<?php

namespace App\Filament\Resources\Lcps\Pages;

use App\Filament\Resources\Lcps\LcpResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLcps extends ListRecords
{
    protected static string $resource = LcpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->createAnother(false)
                ->mutateDataUsing(fn (array $data): array => [...$data, 'user_id' => auth()->id()])
                ->modalWidth('2xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
