<?php

namespace App\Filament\Resources\Lcps\Pages;

use App\Filament\Resources\Lcps\LcpResource;
use Filament\Resources\Pages\EditRecord;

class EditLcp extends EditRecord
{
    protected static string $resource = LcpResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return [...$data, 'updated_by' => auth()->id()];
    }
}
