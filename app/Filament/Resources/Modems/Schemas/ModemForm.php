<?php

namespace App\Filament\Resources\Modems\Schemas;

use App\Models\Modem;
use App\Models\Package;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ModemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'sm' => 2,
                ])
                    ->schema([
                        TextInput::make('serial_number')
                            ->label('Serial Number')
                            ->placeholder('e.g., SN123456789')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        TextInput::make('mac_address')
                            ->label('MAC Address')
                            ->placeholder('e.g., AA:BB:CC:DD:EE:FF')
                            ->helperText('Format: AA:BB:CC:DD:EE:FF (case insensitive)')
                            ->maxLength(17)
                            ->regex('/\A(?:[0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}\z/')
                            ->unique(ignoreRecord: true)
                            ->default(null),
                        TextInput::make('model')
                            ->label('Model')
                            ->placeholder('e.g., Skyworth SK-D748')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('ip_address')
                            ->label('IP Address')
                            ->placeholder('e.g., 192.168.1.100')
                            ->ip()
                            ->maxLength(45)
                            ->default(null),
                        Select::make('status')
                            ->options(fn (?Modem $record): array => [
                                'Available' => 'Available',
                                'Damage' => 'Damage',
                                'Repair' => 'Repair',
                                'POD' => 'POD',
                                ...($record?->status === 'In Use' ? ['In Use' => 'In Use'] : []),
                            ])
                            ->default('Available')
                            ->live()
                            ->required()
                            ->disabled(fn (?Modem $record): bool => $record?->status === 'In Use')
                            ->dehydrated(),
                        TextInput::make('current_location')
                            ->label('Location')
                            ->maxLength(255)
                            ->default(null),
                        Textarea::make('notes')
                            ->label('Notes')
                            ->placeholder('Additional information about this modem...')
                            ->maxLength(5000)
                            ->default(null)
                            ->columnSpanFull(),
                        Select::make('packages')
                            ->label('Compatible packages')
                            ->options(fn (?Modem $record): array => Package::query()
                                ->where(fn (Builder $query): Builder => $query
                                    ->where('status', true)
                                    ->when($record, fn (Builder $query): Builder => $query->orWhereIn(
                                        'package_id',
                                        $record->packages()->pluck('packages.package_id'),
                                    )))
                                ->orderBy('name')
                                ->pluck('name', 'package_id')
                                ->all())
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->required(fn (Get $get): bool => $get('status') === 'Available')
                            ->minItems(fn (Get $get): ?int => $get('status') === 'Available' ? 1 : null)
                            ->maxItems(25)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
