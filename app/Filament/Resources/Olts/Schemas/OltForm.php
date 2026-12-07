<?php

namespace App\Filament\Resources\Olts\Schemas;

use App\Models\Device;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class OltForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('olt_name')
                    ->label('OLT Name')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                Select::make('device_id')
                    ->label('Device')
                    ->relationship('device', 'device_model', fn (Builder $query): Builder => $query
                        ->whereIn('device_code', ['OLT-X7', 'OLT-X2'])
                        ->where('status', 'ACTIVE'))
                    ->getOptionLabelFromRecordUsing(fn (Device $record): string => "{$record->manufacturer} {$record->device_model} ({$record->device_code})")
                    ->searchable(['manufacturer', 'device_model', 'device_code'])
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        $device = Device::query()->find($state);
                        $frames = $device?->default_total_frames ?? 1;
                        $slots = $device?->default_slots_per_frame ?? 2;
                        $ports = $device?->default_ports_per_slot ?? 16;

                        $set('total_frames', $frames);
                        $set('slots_per_frame', $slots);
                        $set('ports_per_slot', $ports);
                        $set('total_ports', $frames * $slots * $ports);
                    }),
                TextInput::make('olt_ip')
                    ->label('IP Address')
                    ->ip()
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),
                TextInput::make('location')
                    ->required()
                    ->maxLength(255),
                TextInput::make('latitude')
                    ->numeric()
                    ->minValue(-90)
                    ->maxValue(90)
                    ->default(null),
                TextInput::make('longitude')
                    ->numeric()
                    ->minValue(-180)
                    ->maxValue(180)
                    ->default(null),
                TextInput::make('total_frames')
                    ->label('Total Frames')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->default(1)
                    ->readOnly()
                    ->live()
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_ports', (int) $get('total_frames') * (int) $get('slots_per_frame') * (int) $get('ports_per_slot'))),
                TextInput::make('slots_per_frame')
                    ->label('Slots / Frame')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->default(2)
                    ->readOnly()
                    ->live()
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_ports', (int) $get('total_frames') * (int) $get('slots_per_frame') * (int) $get('ports_per_slot'))),
                TextInput::make('ports_per_slot')
                    ->label('Ports / Slot')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->default(16)
                    ->readOnly()
                    ->live()
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_ports', (int) $get('total_frames') * (int) $get('slots_per_frame') * (int) $get('ports_per_slot'))),
                TextInput::make('total_ports')
                    ->label('Total Ports')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->readOnly()
                    ->dehydrated()
                    ->helperText('Typically frames × slots per frame × ports per slot.')
                    ->default(32),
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
