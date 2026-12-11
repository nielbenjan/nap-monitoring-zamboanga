<?php

namespace App\Filament\Resources\Lcps\Schemas;

use App\Models\Lcp;
use App\Models\Olt;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class LcpForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('olt_id')
                    ->label('OLT')
                    ->relationship('olt', 'olt_name', fn ($query) => $query->where('status', 'ACTIVE'))
                    ->getOptionLabelFromRecordUsing(fn (Olt $record): string => $record->olt_ip
                        ? "{$record->olt_name} ({$record->olt_ip})"
                        : $record->olt_name)
                    ->searchable(['olt_name', 'olt_ip'])
                    ->preload()
                    ->required()
                    ->live(),
                TextInput::make('frame')
                    ->label('Frame')
                    ->helperText('Frame numbers start at 0 and follow the selected OLT capacity.')
                    ->default(0)
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(fn (Get $get): int => max(0, min(9, (Olt::query()->find($get('olt_id'))?->total_frames ?? 1) - 1))),
                TextInput::make('slot')
                    ->label('Slot')
                    ->helperText('Slot numbers start at 0 and follow the selected OLT capacity.')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(fn (Get $get): int => max(0, min(19, (Olt::query()->find($get('olt_id'))?->slots_per_frame ?? 1) - 1))),
                TextInput::make('port')
                    ->label('Port')
                    ->helperText('Port numbers start at 0 and follow the selected OLT capacity.')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(fn (Get $get): int => max(0, min(31, (Olt::query()->find($get('olt_id'))?->ports_per_slot ?? 1) - 1)))
                    ->rules([
                        fn (Get $get, ?Lcp $record) => Rule::unique('lcps', 'port')
                            ->where('olt_id', $get('olt_id'))
                            ->where('frame', $get('frame'))
                            ->where('slot', $get('slot'))
                            ->ignore($record?->getKey(), 'lcp_id'),
                    ]),
                TextInput::make('lcp_name')
                    ->label('LCP name')
                    ->required()
                    ->maxLength(100),
                TextInput::make('address')
                    ->maxLength(255)
                    ->default(null),
                ViewField::make('location_picker')
                    ->label('Map location')
                    ->view('filament.forms.components.location-picker')
                    ->viewData(fn (Get $get): array => [
                        'locationPickerAddress' => $get('address'),
                        'locationPickerAddressField' => 'address',
                        'locationPickerLatitude' => $get('latitude'),
                        'locationPickerLongitude' => $get('longitude'),
                    ])
                    ->dehydrated(false)
                    ->columnSpanFull(),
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
                Select::make('max_naps')
                    ->label('Maximum NAPs')
                    ->required()
                    ->options([4 => '4 NAP ports', 8 => '8 NAP ports'])
                    ->default(8),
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
