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
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SubscriberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(1)
                    ->schema([
                        TextInput::make('account_no')
                            ->label('Account Number (Optional)')
                            ->helperText('Optional. Enter exactly 6 digits (e.g., 123456). Leave empty if not needed.')
                            ->minLength(6)
                            ->maxLength(6)
                            ->rule('regex:/^[0-9]+$/')
                            ->prefixIcon(Heroicon::OutlinedIdentification)
                            ->extraInputAttributes([
                                'inputmode' => 'numeric',
                                'pattern' => '[0-9]*',
                                'onbeforeinput' => 'if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()',
                                'onkeydown' => 'if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0, 6)',
                            ])
                            ->default(null),
                        TextInput::make('green_tag')
                            ->label('Green Tag')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->prefixIcon(Heroicon::OutlinedTag)
                            ->helperText('Optional. Enter a numeric tag for tracking purposes.')
                            ->default(null),
                        TextInput::make('serial_no')
                            ->label('Serial Number')
                            ->maxLength(50)
                            ->prefixIcon(Heroicon::OutlinedCpuChip)
                            ->helperText('ONT/ONU serial number')
                            ->default(null),
                        DatePicker::make('activation_date')
                            ->label('Activation Date')
                            ->prefixIcon(Heroicon::OutlinedCalendarDays)
                            ->default(now()),
                        Select::make('nap_id')
                            ->label('NAP Location')
                            ->relationship('nap', 'nap_name', fn ($query) => $query->where('status', 'ACTIVE'))
                            ->getOptionLabelFromRecordUsing(fn (Nap $record): string => "{$record->nap_name} (NAP {$record->nap_number})")
                            ->searchable(['nap_name'])
                            ->preload()
                            ->required()
                            ->prefixIcon(Heroicon::OutlinedMapPin)
                            ->columnSpanFull(),
                        TextInput::make('nap_port')
                            ->label('NAP Port Number (LCP Port)')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(fn (Get $get): ?int => ($capacity = Nap::query()->find($get('nap_id'))?->max_subscribers) ? $capacity - 1 : null)
                            ->helperText('Ports are numbered from 0. Leave blank to assign the next available port.')
                            ->prefixIcon(Heroicon::OutlinedWifi)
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
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(11)
                            ->rule('regex:/^[0-9]{1,11}$/')
                            ->prefixIcon(Heroicon::OutlinedPhone)
                            ->helperText('Philippine mobile number (e.g., 09171234567)')
                            ->extraInputAttributes([
                                'inputmode' => 'numeric',
                                'pattern' => '[0-9]*',
                                'onbeforeinput' => 'if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()',
                                'onkeydown' => 'if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0, 11)',
                            ])
                            ->default(null),
                        TextInput::make('subscriber_email')
                            ->label('Email Address')
                            ->email()
                            ->maxLength(100)
                            ->prefixIcon(Heroicon::OutlinedEnvelope)
                            ->default(null),
                        Repeater::make('services')
                            ->label('Internet Package')
                            ->schema([
                                Select::make('modem_id')
                                    ->label('Search Serial or MAC Address')
                                    ->options(function (): array {
                                        $modems = Modem::query()
                                            ->where('status', 'Available')
                                            ->whereDoesntHave('assignments', fn ($query) => $query
                                                ->whereNull('released_at')
                                                ->whereHas('subscriber'))
                                            ->orderBy('serial_number')
                                            ->get();

                                        return $modems->mapWithKeys(fn (Modem $modem): array => [
                                            $modem->getKey() => "{$modem->serial_number} · {$modem->mac_address} · {$modem->model} · {$modem->status}",
                                        ])->all();
                                    })
                                    ->getOptionLabelUsing(function (mixed $value): ?string {
                                        if (blank($value)) {
                                            return null;
                                        }

                                        $modem = Modem::query()->find($value);

                                        return $modem
                                            ? "{$modem->serial_number} · {$modem->mac_address} · {$modem->model} · Currently assigned"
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
                                    ->helperText('Select an available modem. Packages are limited to those configured for the selected modem.'),
                            ])
                            ->columns(1)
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
                        Textarea::make('subscriber_address')
                            ->label('Address')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('House/Unit No., Street, Barangay, City/Municipality, Province')
                            ->columnSpanFull(),
                        Select::make('region')
                            ->label('Region')
                            ->placeholder('Select a region')
                            ->options(array_combine(array_keys(config('ph_locations')), array_keys(config('ph_locations'))))
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set): mixed => $set('province', null)),
                        Select::make('province')
                            ->label('Province')
                            ->options(fn (Get $get): array => collect(config('ph_locations.'.$get('region'), []))
                                ->mapWithKeys(fn (string $province): array => [$province => $province])
                                ->all())
                            ->required(fn (Get $get): bool => filled($get('region')) && $get('region') !== 'National Capital Region (NCR)')
                            ->disabled(fn (Get $get): bool => blank($get('region')) || config('ph_locations.'.$get('region'), []) === [])
                            ->placeholder(fn (Get $get): string => $get('region') === 'National Capital Region (NCR)' ? 'No province for this region' : 'Select a province'),
                        TextInput::make('latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->prefixIcon(Heroicon::OutlinedMapPin)
                            ->placeholder('e.g., 14.5995')
                            ->default(null),
                        TextInput::make('longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->prefixIcon(Heroicon::OutlinedMapPin)
                            ->placeholder('e.g., 120.9842')
                            ->default(null),
                    ]),
                Section::make('Billing Settings')
                    ->icon(Heroicon::OutlinedCurrencyDollar)
                    ->columns(1)
                    ->schema([
                        DatePicker::make('subscription_start_date')
                            ->label('Subscription Start Date')
                            ->default(now()),
                        Select::make('billing_frequency')
                            ->label('Billing Frequency')
                            ->options([
                                'monthly' => 'Monthly',
                                'quarterly' => 'Quarterly',
                                'semi_annual' => 'Semi-annual',
                                'annual' => 'Annual',
                            ])
                            ->default('monthly')
                            ->required(),
                        DatePicker::make('next_billing_date')
                            ->label('Next Billing Date')
                            ->helperText('Leave blank to auto-calculate based on start date and frequency.'),
                        Toggle::make('auto_invoice')
                            ->label('Auto-generate invoices')
                            ->helperText('When enabled, invoices will be generated automatically based on the billing cycle.')
                            ->default(false),
                        Select::make('payment_terms')
                            ->label('Payment Terms')
                            ->options(['prepaid' => 'Prepaid', 'postpaid' => 'Postpaid'])
                            ->default('prepaid')
                            ->required(),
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
                    ]),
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
