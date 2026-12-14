<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Concerns\ArchiveHeaderAction;
use App\Filament\Resources\Roles\RoleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoles extends ListRecords
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ArchiveHeaderAction::make(),
            CreateAction::make()
                ->createAnother(false)
                ->modalWidth('2xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
