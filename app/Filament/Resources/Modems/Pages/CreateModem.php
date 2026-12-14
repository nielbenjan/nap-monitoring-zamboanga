<?php

namespace App\Filament\Resources\Modems\Pages;

use App\Filament\Resources\Modems\ModemInventoryWriter;
use App\Filament\Resources\Modems\ModemResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;

class CreateModem extends CreateRecord
{
    protected static string $resource = ModemResource::class;

    protected static ?string $title = 'Add Modem to Inventory';

    protected Width|string|null $maxContentWidth = Width::Full;

    public function getPageClasses(): array
    {
        return [
            ...parent::getPageClasses(),
            'modem-create-page',
        ];
    }

    public function getExtraBodyAttributes(): array
    {
        return [
            ...parent::getExtraBodyAttributes(),
            'class' => 'modem-create-page-body',
        ];
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('cancel')
                ->label('Cancel')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(ModemResource::getUrl('index')),
            Action::make('create')
                ->label('Save Modem')
                ->icon('heroicon-o-plus-circle')
                ->color('primary')
                ->action(fn () => $this->create(another: true)),
        ];
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app(ModemInventoryWriter::class)->create($data);
    }
}
