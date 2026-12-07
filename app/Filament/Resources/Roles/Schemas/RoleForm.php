<?php

namespace App\Filament\Resources\Roles\Schemas;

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
                    ->options([
                        'olts' => 'OLT management',
                        'lcps' => 'LCP management',
                        'naps' => 'NAP management',
                        'subscribers' => 'Subscribers',
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Active and available for assignment')
                    ->default(true)
                    ->required(),
            ]);
    }
}
