<?php

namespace App\Filament\Resources\Naps\Pages;

use App\Filament\Resources\Naps\NapResource;
use Filament\Resources\Pages\EditRecord;

class EditNap extends EditRecord
{
    protected static string $resource = NapResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return [...$data, 'updated_by' => auth()->id()];
    }
}
