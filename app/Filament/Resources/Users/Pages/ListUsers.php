<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Concerns\ArchiveHeaderAction;
use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [ArchiveHeaderAction::make('users')];
    }
}
