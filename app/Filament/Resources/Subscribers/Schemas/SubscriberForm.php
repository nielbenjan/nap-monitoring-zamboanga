<?php

namespace App\Filament\Resources\Subscribers\Schemas;

use App\Models\Modem;
use App\Models\Nap;
use App\Models\Package;
use App\Models\Subscriber;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SubscriberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('account_no')
                    ->label('Account number')
                    ->minLength(6)
                    ->maxLength(6)
                    ->default(null),
                TextInput::make('serial_no')
                    ->label('Serial number')
                    ->maxLength(50)
                    ->default(null),
                Select::make('nap_id')
                    ->label('NAP')
                    ->relationship('nap', 'nap_name', fn ($query) => $query->where('status', 'ACTIVE'))
                    ->getOptionLabelFromRecordUsing(fn (Nap $record): string => "{$record->nap_name} (NAP {$record->nap_number})")
                    ->searchable(['nap_name'])
                    ->preload(),
                TextInput::make('nap_port')
                    ->label('NAP port')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(fn (Get $get): ?int => ($capacity = Nap::query()->find($get('nap_id'))?->max_subscribers) ? $capacity - 1 : null)
                    ->helperText('Ports are numbered from 0. Leave blank to assign the next available port.')
                    ->rules([
                        fn (Get $get, ?Subscriber $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get, $record): void {
                            if (blank($value)) {
                                return;
                            }

                            $napId = $get('nap_id');

                            if (blank($napId)) {
                                $fail('Select a NAP before assigning a port.');

                                return;
                            }

                            $nap = Nap::query()->find($napId);

                            if (! $nap) {
                                $fail('The selected NAP could not be found.');

                                return;
                            }

                            if ((int) $value >= $nap->max_subscribers) {
                                $fail('This NAP only has ports 0 through '.($nap->max_subscribers - 1).'.');

                                return;
                            }

                            $otherSubscriber = Subscriber::query()
                                ->where('nap_id', $nap->getKey())
                                ->where('nap_port', $value)
                                ->whereNull('port_freed_at')
                                ->where('status', '!=', 'DISCONNECTED')
                                ->when(
                                    $record?->exists,
                                    fn ($query) => $query->where('subscriber_id', '!=', $record->getKey()),
                                )
                                ->exists();

                            if ($otherSubscriber) {
                                $fail('That port is already assigned to another subscriber on this NAP.');

                                return;
                            }

                            $occupiedPorts = $nap->subscribers()
                                ->whereNotNull('nap_port')
                                ->whereNull('port_freed_at')
                                ->where('status', '!=', 'DISCONNECTED')
                                ->when(
                                    $record?->exists,
                                    fn ($query) => $query->where('subscriber_id', '!=', $record->getKey()),
                                )
                                ->count();

                            if ($occupiedPorts >= $nap->max_subscribers) {
                                $fail('This NAP has reached its subscriber capacity.');
                            }
                        },
                    ])
                    ->default(null),
                TextInput::make('subscriber_name')
                    ->label('Subscriber name')
                    ->required()
                    ->maxLength(100),
                TextInput::make('subscriber_phone')
                    ->label('Phone number')
                    ->tel()
                    ->maxLength(20)
                    ->default(null),
                TextInput::make('subscriber_email')
                    ->label('Email address')
                    ->email()
                    ->maxLength(100)
                    ->default(null),
                TextInput::make('subscriber_address')
                    ->label('Address')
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
                Select::make('package_id')
                    ->label('Package')
                    ->relationship('package', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Package $record): string => "{$record->name} ({$record->speed})".($record->status ? '' : ' — Inactive'))
                    ->searchable(['name', 'speed'])
                    ->preload(),
                Select::make('modem_id')
                    ->label('Modem')
                    ->relationship('modem', 'serial_number')
                    ->getOptionLabelFromRecordUsing(fn (Modem $record): string => "{$record->serial_number} ({$record->model} — {$record->status})")
                    ->searchable(['serial_number', 'model'])
                    ->preload(),
                DatePicker::make('activation_date')
                    ->label('Activation date'),
                DatePicker::make('subscription_start_date')
                    ->label('Subscription start date'),
                Select::make('billing_frequency')
                    ->options([
                        'monthly' => 'Monthly',
                        'quarterly' => 'Quarterly',
                        'semi_annual' => 'Semi-annual',
                        'annual' => 'Annual',
                    ])
                    ->default('monthly')
                    ->required(),
                Select::make('payment_terms')
                    ->options(['prepaid' => 'Prepaid', 'postpaid' => 'Postpaid'])
                    ->default('prepaid')
                    ->required(),
                TextInput::make('green_tag')
                    ->label('Green tag')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(null),
                Select::make('status')
                    ->label('Connection status')
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                        'SUSPENDED' => 'Suspended',
                        'DISCONNECTED' => 'Disconnected',
                    ])
                    ->default('ACTIVE')
                    ->required(),
            ]);
    }
}
