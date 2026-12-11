<?php

namespace App\Filament\Resources\Olts\Schemas;

use App\Models\Device;
use App\Models\Olt;
use Closure;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class OltForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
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
                        $frames = min(10, max(1, $device?->default_total_frames ?? 1));
                        $slots = min(20, max(1, $device?->default_slots_per_frame ?? 2));
                        $ports = min(32, max(1, $device?->default_ports_per_slot ?? 16));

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
                    ->label('Physical location')
                    ->required()
                    ->maxLength(255),
                ViewField::make('location_picker')
                    ->label('Map location')
                    ->view('filament.forms.components.location-picker')
                    ->viewData(fn (Get $get): array => [
                        'locationPickerAddress' => $get('location'),
                        'locationPickerAddressField' => 'location',
                        'locationPickerLatitude' => $get('latitude'),
                        'locationPickerLongitude' => $get('longitude'),
                    ])
                    ->dehydrated(false)
                    ->columnSpanFull(),
                Hidden::make('latitude')
                    ->rules(['nullable', 'numeric', 'between:-90,90'])
                    ->default(null),
                Hidden::make('longitude')
                    ->rules(['nullable', 'numeric', 'between:-180,180'])
                    ->default(null),
                TextInput::make('total_frames')
                    ->label('Frame capacity')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(10)
                    ->default(1)
                    ->helperText('Maximum 10 frames. LCP frame numbering starts at 0.')
                    ->rules(fn (?Olt $record): array => [
                        function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                            if ($record?->lcps()->where('frame', '>=', (int) $value)->exists()) {
                                $fail('The frame capacity cannot be reduced below an existing LCP assignment.');
                            }
                        },
                    ])
                    ->live()
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_ports', (int) $get('total_frames') * (int) $get('slots_per_frame') * (int) $get('ports_per_slot'))),
                TextInput::make('slots_per_frame')
                    ->label('Slots per frame')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(20)
                    ->default(2)
                    ->helperText('Maximum 20 slots. LCP slot numbering starts at 0.')
                    ->rules(fn (?Olt $record): array => [
                        function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                            if ($record?->lcps()->where('slot', '>=', (int) $value)->exists()) {
                                $fail('The slot capacity cannot be reduced below an existing LCP assignment.');
                            }
                        },
                    ])
                    ->live()
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('total_ports', (int) $get('total_frames') * (int) $get('slots_per_frame') * (int) $get('ports_per_slot'))),
                TextInput::make('ports_per_slot')
                    ->label('Ports per slot')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(32)
                    ->default(16)
                    ->helperText('Maximum 32 ports per slot. OLT port numbers start at 0.')
                    ->rules(fn (?Olt $record): array => [
                        function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                            if ($record?->lcps()->where('port', '>=', (int) $value)->exists()) {
                                $fail('The port capacity cannot be reduced below an existing LCP assignment.');
                            }
                        },
                    ])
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
