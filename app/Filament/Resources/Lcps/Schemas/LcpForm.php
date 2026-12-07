<?php

namespace App\Filament\Resources\Lcps\Schemas;

use App\Models\Lcp;
use App\Models\Olt;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class LcpForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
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
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(fn (Get $get): int => max(0, (Olt::query()->find($get('olt_id'))?->total_frames ?? 1) - 1)),
                TextInput::make('slot')
                    ->label('Slot')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(fn (Get $get): int => Olt::query()->find($get('olt_id'))?->slots_per_frame ?? 7),
                TextInput::make('port')
                    ->label('Port')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(15)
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
