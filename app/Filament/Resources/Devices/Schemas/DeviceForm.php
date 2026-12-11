<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('device_code')
                    ->label('Device Code')
                    ->required()
                    ->maxLength(50),
                TextInput::make('manufacturer')
                    ->label('Manufacturer')
                    ->required()
                    ->default('Huawei')
                    ->maxLength(100),
                TextInput::make('device_model')
                    ->label('Device Model')
                    ->required()
                    ->maxLength(100),
                Textarea::make('description')
                    ->label('Description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('default_total_frames')
                    ->label('Default Frames')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(10)
                    ->default(1),
                TextInput::make('default_slots_per_frame')
                    ->label('Default Slots / Frame')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(20),
                TextInput::make('default_ports_per_slot')
                    ->label('Default Ports / Slot')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(32)
                    ->default(16),
                Select::make('slot_numbering')
                    ->label('Slot Numbering')
                    ->options([
                        'zero-based' => 'Starts at 0',
                        'one-based' => 'Starts at 1',
                    ])
                    ->required()
                    ->default('0-based'),
                Select::make('status')
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                    ])
                    ->default('ACTIVE')
                    ->required(),
            ]);
    }
}
