<?php

namespace App\Filament\Resources\Naps\Schemas;

use App\Models\Lcp;
use App\Models\Nap;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class NapForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('lcp_id')
                    ->label('LCP')
                    ->relationship('lcp', 'lcp_name', fn ($query) => $query->where('status', 'ACTIVE'))
                    ->getOptionLabelFromRecordUsing(function (Lcp $record): string {
                        $oltName = $record->olt?->olt_name;

                        return $oltName
                            ? "{$record->lcp_name} — {$oltName}"
                            : $record->lcp_name;
                    })
                    ->searchable(['lcp_name'])
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('max_subscribers', $get('max_subscribers') ?: 32)),
                TextInput::make('nap_number')
                    ->label('NAP number')
                    ->helperText('Enter a NAP number from 1 to 8.')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(8)
                    ->rules([
                        fn (Get $get, ?Nap $record) => Rule::unique('naps', 'nap_number')
                            ->where('lcp_id', $get('lcp_id'))
                            ->ignore($record?->getKey(), 'nap_id'),
                    ]),
                TextInput::make('nap_name')
                    ->label('NAP name')
                    ->required()
                    ->maxLength(100),
                TextInput::make('lcp_port')
                    ->label('LCP port')
                    ->helperText('LCP port numbers start at 0.')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(fn (Get $get): int => max(0, (Lcp::query()->find($get('lcp_id'))?->max_naps ?? 1) - 1))
                    ->rules([
                        fn (Get $get, ?Nap $record) => Rule::unique('naps', 'lcp_port')
                            ->where('lcp_id', $get('lcp_id'))
                            ->ignore($record?->getKey(), 'nap_id'),
                    ]),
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
                TextInput::make('max_subscribers')
                    ->label('Maximum subscribers')
                    ->helperText('Set the subscriber port capacity, up to 32.')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->maxValue(32)
                    ->default(32)
                    ->rules(fn (?Nap $record): array => [
                        function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                            $hasAssignedPortsOutsideCapacity = $record?->subscribers()
                                ->whereNotNull('nap_port')
                                ->whereNull('port_freed_at')
                                ->where('status', '!=', 'DISCONNECTED')
                                ->where('nap_port', '>=', (int) $value)
                                ->exists();

                            if ($hasAssignedPortsOutsideCapacity) {
                                $fail('The capacity cannot be reduced below currently assigned subscriber ports.');
                            }
                        },
                    ]),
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
