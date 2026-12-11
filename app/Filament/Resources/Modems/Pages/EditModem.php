<?php

namespace App\Filament\Resources\Modems\Pages;

use App\Filament\Resources\Modems\ModemInventoryWriter;
use App\Filament\Resources\Modems\ModemResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditModem extends EditRecord
{
    protected static string $resource = ModemResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(ModemInventoryWriter::class)->update($record, $data);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return [
            ...$data,
            'packages' => $this->getRecord()->packages()->pluck('packages.package_id')->all(),
        ];
    }
}
