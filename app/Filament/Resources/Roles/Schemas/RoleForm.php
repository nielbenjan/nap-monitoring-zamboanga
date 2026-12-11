<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Role;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('role_key')
                    ->label('Role key')
                    ->required()
                    ->maxLength(50)
                    ->regex('/^[A-Z][A-Z0-9_]*$/')
                    ->unique(ignoreRecord: true)
                    ->dehydrateStateUsing(fn (?string $state): string => strtoupper((string) $state))
                    ->disabled(fn ($record): bool => $record !== null)
                    ->dehydrated(fn ($record): bool => $record === null)
                    ->helperText('Use uppercase letters, numbers, and underscores.'),
                TextInput::make('name')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->maxLength(255)
                    ->columnSpanFull(),
                CheckboxList::make('permissions')
                    ->options(fn (?Role $record): array => $record?->role_key === 'SUBSCRIBER'
                        ? [
                            'subscriber_dashboard' => 'Subscriber dashboard',
                            'subscriber_packages' => 'Subscriber packages',
                            'subscriber_profile' => 'Subscriber profile and settings',
                        ]
                        : [
                            'olts' => 'OLT management',
                            'lcps' => 'LCP management',
                            'naps' => 'NAP management',
                            'subscribers' => 'Subscribers',
                        ])
                    ->disabled(fn (?Role $record): bool => $record?->role_key === 'ADMIN')
                    ->helperText('Access changes apply to every user assigned to this role.')
                    ->columns(1)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Active and available for assignment')
                    ->default(true)
                    ->disabled(fn (?Role $record): bool => $record?->is_system ?? false)
                    ->required(),
            ]);
    }
}
