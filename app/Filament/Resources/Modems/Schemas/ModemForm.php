<?php

namespace App\Filament\Resources\Modems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ModemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('serial_number')
                    ->label('Serial number')
                    ->required()
                    ->maxLength(255),
                TextInput::make('model')
                    ->required()
                    ->maxLength(255),
                TextInput::make('mac_address')
                    ->label('MAC address')
                    ->maxLength(255)
                    ->default(null),
                TextInput::make('ip_address')
                    ->label('IP address')
                    ->maxLength(255)
                    ->default(null),
                Select::make('packages')
                    ->label('Compatible packages')
                    ->relationship('packages', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'Available' => 'Available',
                        'In Use' => 'In use',
                        'Damage' => 'Damage',
                        'Repair' => 'Repair',
                        'POD' => 'POD',
                    ])
                    ->default('Available')
                    ->required(),
                TextInput::make('current_location')
                    ->label('Current location')
                    ->maxLength(255)
                    ->default(null),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
