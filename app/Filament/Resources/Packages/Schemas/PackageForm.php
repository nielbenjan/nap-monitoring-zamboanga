<?php

namespace App\Filament\Resources\Packages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->label('Package name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('speed')
                    ->required()
                    ->maxLength(255),
                TextInput::make('price')
                    ->label('Reference price')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('₱')
                    ->helperText('Catalog reference only; billing is not handled here.'),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                Toggle::make('status')
                    ->label('Active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
