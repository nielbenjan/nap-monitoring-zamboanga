<?php

namespace App\Filament\Resources\Packages\Tables;

use App\Models\Package;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Package name')
                    ->searchable(),
                TextColumn::make('speed')
                    ->searchable(),
                TextColumn::make('price')
                    ->label('Reference price')
                    ->money('PHP')
                    ->sortable(),
                IconColumn::make('status')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('status')
                    ->label('Active status'),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                Action::make('deactivate')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Package $record) => $record->update(['status' => false, 'updated_by' => auth()->id()]))
                    ->visible(fn (Package $record): bool => (bool) $record->status),
                Action::make('activate')
                    ->color('success')
                    ->action(fn (Package $record) => $record->update(['status' => true, 'updated_by' => auth()->id()]))
                    ->visible(fn (Package $record): bool => ! (bool) $record->status),
            ])
            ->stackedOnMobile();
    }
}
