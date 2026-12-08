<?php

namespace App\Filament\Resources\Devices\Tables;

use App\Models\Device;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DevicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('device_code')
                    ->label('Device code')
                    ->searchable(),
                TextColumn::make('manufacturer')
                    ->searchable(),
                TextColumn::make('device_model')
                    ->label('Model')
                    ->searchable(),
                TextColumn::make('default_total_frames')
                    ->label('Frames')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('default_slots_per_frame')
                    ->label('Slots / Frame')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('default_ports_per_slot')
                    ->label('Ports / Slot')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('slot_numbering')
                    ->label('Slot Numbering'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ACTIVE' => 'success',
                        'INACTIVE' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->emptyStateHeading('No Devices yet')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('deactivate')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Device $record) => $record->update(['status' => 'INACTIVE']))
                    ->visible(fn (Device $record): bool => $record->status === 'ACTIVE'),
                Action::make('activate')
                    ->color('success')
                    ->action(fn (Device $record) => $record->update(['status' => 'ACTIVE']))
                    ->visible(fn (Device $record): bool => $record->status === 'INACTIVE'),
            ])
            ->stackedOnMobile();
    }
}
