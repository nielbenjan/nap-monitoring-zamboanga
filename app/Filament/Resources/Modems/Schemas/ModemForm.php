<?php

namespace App\Filament\Resources\Modems\Schemas;

use App\Models\Modem;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ModemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('serial_number')
                    ->label('Serial number')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),
                TextInput::make('model')
                    ->required()
                    ->maxLength(100),
                TextInput::make('mac_address')
                    ->label('MAC address')
                    ->maxLength(17)
                    ->regex('/\A(?:[0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}\z/')
                    ->unique(ignoreRecord: true)
                    ->default(null),
                TextInput::make('ip_address')
                    ->label('IP address')
                    ->ip()
                    ->maxLength(45)
                    ->default(null),
                Select::make('packages')
                    ->label('Compatible packages')
                    ->relationship('packages', 'name', fn (Builder $query): Builder => $query->where('status', true))
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required()
                    ->minItems(1)
                    ->maxItems(25)
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(fn (?Modem $record): array => [
                        'Available' => 'Available',
                        'Damage' => 'Damage',
                        'Repair' => 'Repair',
                        'POD' => 'POD',
                        ...($record?->status === 'In Use' ? ['In Use' => 'In Use'] : []),
                    ])
                    ->default('Available')
                    ->required()
                    ->disabled(fn (?Modem $record): bool => $record?->status === 'In Use')
                    ->dehydrated(),
                TextInput::make('current_location')
                    ->label('Current location')
                    ->maxLength(255)
                    ->default(null),
                Textarea::make('notes')
                    ->maxLength(5000)
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
