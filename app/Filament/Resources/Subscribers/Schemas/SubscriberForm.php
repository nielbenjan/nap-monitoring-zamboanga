<?php

namespace App\Filament\Resources\Subscribers\Schemas;

use App\Models\Modem;
use App\Models\Nap;
use App\Models\Package;
use App\Models\Subscriber;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SubscriberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('account_no')
                    ->label('Account number')
                    ->helperText('Enter six digits only.')
                    ->minLength(6)
                    ->maxLength(6)
                    ->rule('regex:/^[0-9]+$/')
                    ->extraInputAttributes([
                        'inputmode' => 'numeric',
                        'pattern' => '[0-9]*',
                        'onbeforeinput' => 'if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()',
                        'onkeydown' => 'if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()',
                        'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0, 6)',
                    ])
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

                            $nap = Nap::query()->find($get('nap_id'));
                            if (! $nap) {
                                $fail('Select a NAP before assigning a port.');

                                return;
                            }

                            if ((int) $value >= $nap->max_subscribers) {
                                $fail('This NAP only has ports 0 through '.($nap->max_subscribers - 1).'.');

                                return;
                            }

                            $occupied = $nap->subscribers()
                                ->where('nap_port', $value)
                                ->whereNull('port_freed_at')
                                ->where('status', '!=', 'DISCONNECTED')
                                ->when($record?->exists, fn ($query) => $query->where('subscriber_id', '!=', $record->getKey()))
                                ->exists();

                            if ($occupied) {
                                $fail('That port is already assigned to another subscriber.');
                            }
                        },
                    ])
                    ->default(null),
                TextInput::make('first_name')
                    ->label('First name')
                    ->required()
                    ->maxLength(32),
                TextInput::make('middle_name')
                    ->label('Middle name')
                    ->maxLength(32),
                TextInput::make('last_name')
                    ->label('Last name')
                    ->required()
                    ->maxLength(32),
                Select::make('name_suffix')
                    ->label('Name suffix')
                    ->options(config('name_suffixes'))
                    ->placeholder('None')
                    ->native(false),
                TextInput::make('subscriber_phone')
                    ->label('Phone number')
                    ->tel()
                    ->maxLength(11)
                    ->rule('regex:/^[0-9]{1,11}$/')
                    ->extraInputAttributes([
                        'inputmode' => 'numeric',
                        'pattern' => '[0-9]*',
                        'onbeforeinput' => 'if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()',
                        'onkeydown' => 'if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()',
                        'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0, 11)',
                    ])
                    ->default(null),
                TextInput::make('subscriber_email')
                    ->label('Email address')
                    ->email()
                    ->maxLength(100)
                    ->default(null),
                TextInput::make('subscriber_address')
                    ->label('Street / local address')
                    ->maxLength(255)
                    ->default(null),
                Select::make('region')
                    ->placeholder('Select a region')
                    ->options(array_combine(array_keys(config('ph_locations')), array_keys(config('ph_locations'))))
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set): mixed => $set('province', null)),
                Select::make('province')
                    ->options(fn (Get $get): array => collect(config('ph_locations.'.$get('region'), []))
                        ->mapWithKeys(fn (string $province): array => [$province => $province])
                        ->all())
                    ->required(fn (Get $get): bool => filled($get('region')) && $get('region') !== 'National Capital Region (NCR)')
                    ->disabled(fn (Get $get): bool => blank($get('region')) || config('ph_locations.'.$get('region'), []) === [])
                    ->placeholder(fn (Get $get): string => $get('region') === 'National Capital Region (NCR)' ? 'No province for this region' : 'Select a province'),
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
                Repeater::make('services')
                    ->label('Modems and packages')
                    ->schema([
                        Select::make('modem_id')
                            ->label('Modem')
                            ->options(function (): array {
                                $modems = Modem::query()
                                    ->where('status', 'Available')
                                    ->whereDoesntHave('assignments', fn ($query) => $query
                                        ->whereNull('released_at')
                                        ->whereHas('subscriber'))
                                    ->orderBy('serial_number')
                                    ->get();

                                return $modems->mapWithKeys(fn (Modem $modem): array => [
                                    $modem->getKey() => "{$modem->serial_number} · {$modem->model} · {$modem->status}",
                                ])->all();
                            })
                            ->getOptionLabelUsing(function (mixed $value): ?string {
                                if (blank($value)) {
                                    return null;
                                }

                                $modem = Modem::query()->find($value);

                                return $modem
                                    ? "{$modem->serial_number} · {$modem->model} · Currently assigned"
                                    : null;
                            })
                            ->searchable()
                            ->live()
                            ->hint(fn (Get $get): ?string => self::hasDuplicateModem($get)
                                ? 'This modem is already selected for another package. Choose a different modem.'
                                : null)
                            ->hintColor(fn (Get $get): string => self::hasDuplicateModem($get) ? 'danger' : 'gray')
                            ->rules([
                                fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                    if (filled($value) && self::hasDuplicateModem($get)) {
                                        $fail('This modem is already selected for another package. Choose a different modem.');
                                    }
                                },
                            ])
                            ->afterStateUpdated(fn (Set $set): mixed => $set('package_id', null))
                            ->default(null),
                        Select::make('package_id')
                            ->label('Compatible package')
                            ->options(function (Get $get): array {
                                $modemId = $get('modem_id');
                                if (blank($modemId)) {
                                    return [];
                                }

                                $modem = Modem::query()->with('packages')->find($modemId);
                                if (! $modem) {
                                    return [];
                                }

                                return $modem->packages
                                    ->where('status', true)
                                    ->sortBy('name')
                                    ->mapWithKeys(fn (Package $package): array => [
                                        $package->getKey() => "{$package->name} · {$package->speed}",
                                    ])
                                    ->all();
                            })
                            ->getOptionLabelUsing(function (mixed $value): ?string {
                                if (blank($value)) {
                                    return null;
                                }

                                $package = Package::query()->find($value);

                                return $package ? "{$package->name} · {$package->speed}" : null;
                            })
                            ->searchable()
                            ->disabled(fn (Get $get): bool => blank($get('modem_id')) || ! Modem::query()
                                ->where('status', 'Available')
                                ->whereDoesntHave('assignments', fn ($query) => $query
                                    ->whereNull('released_at')
                                    ->whereHas('subscriber'))
                                ->exists())
                            ->dehydrated()
                            ->required(fn (Get $get): bool => filled($get('modem_id')))
                            ->helperText('Selecting a modem limits this list to packages configured for that modem.'),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->minItems(0)
                    ->maxItems(25)
                    ->addActionLabel('Add another modem and package')
                    ->columnSpanFull()
                    ->afterStateHydrated(function (Repeater $component, ?Subscriber $record): void {
                        if (! $record?->exists) {
                            return;
                        }

                        $services = $record->packageAssignments()
                            ->with('package')
                            ->get()
                            ->map(fn ($assignment): array => [
                                'modem_id' => $assignment->modem_id,
                                'package_id' => $assignment->package_id,
                            ])
                            ->all();

                        if ($services === [] && ($record->package_id || $record->modem_id)) {
                            $services[] = [
                                'modem_id' => $record->modem_id,
                                'package_id' => $record->package_id,
                            ];
                        }

                        $assignedModemIds = collect($services)->pluck('modem_id')->filter()->all();
                        foreach ($record->modemAssignments()->whereNull('released_at')->pluck('modem_id') as $modemId) {
                            if (! in_array($modemId, $assignedModemIds, true)) {
                                $services[] = ['modem_id' => $modemId, 'package_id' => null];
                            }
                        }

                        $component->state($services);
                    }),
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

    private static function hasDuplicateModem(Get $get): bool
    {
        $modemId = $get('modem_id');
        if (blank($modemId)) {
            return false;
        }

        $services = collect($get('../') ?? []);

        return $services
            ->filter(fn (array $service): bool => (string) ($service['modem_id'] ?? '') === (string) $modemId)
            ->count() > 1;
    }
}
