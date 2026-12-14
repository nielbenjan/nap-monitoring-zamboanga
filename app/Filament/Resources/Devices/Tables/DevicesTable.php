<?php

namespace App\Filament\Resources\Devices\Tables;

use App\Models\Device;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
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
                    ->width('13%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('manufacturer')
                    ->width('12%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('device_model')
                    ->label('Model')
                    ->width('18%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('default_total_frames')
                    ->label('Frames')
                    ->width('8%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('default_slots_per_frame')
                    ->label('Slots / Frame')
                    ->width('10%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('default_ports_per_slot')
                    ->label('Ports / Slot')
                    ->width('10%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('slot_numbering')
                    ->label('Slot Numbering')
                    ->width('12%')
                    ->wrap(),
                TextColumn::make('status')
                    ->width('9%')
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
<<<<<<< Updated upstream
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit device'),
                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-no-symbol')
                    ->iconButton()
                    ->tooltip('Deactivate device')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Device $record) => $record->update(['status' => 'INACTIVE']))
                    ->visible(fn (Device $record): bool => $record->status === 'ACTIVE'),
                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Activate device')
                    ->color('success')
                    ->action(fn (Device $record) => $record->update(['status' => 'ACTIVE']))
                    ->visible(fn (Device $record): bool => $record->status === 'INACTIVE'),
=======
                ActionGroup::make([
                    ViewAction::make()->icon('heroicon-o-eye'),
                    EditAction::make()->icon('heroicon-o-pencil-square'),
                    Action::make('deactivate')
                        ->label('Deactivate')
                        ->icon('heroicon-o-no-symbol')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->action(fn (Device $record) => $record->update(['status' => 'INACTIVE']))
                        ->visible(fn (Device $record): bool => $record->status === 'ACTIVE'),
                    Action::make('activate')
                        ->label('Activate')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (Device $record) => $record->update(['status' => 'ACTIVE']))
                        ->visible(fn (Device $record): bool => $record->status === 'INACTIVE'),
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->iconButton(),
>>>>>>> Stashed changes
            ])
            ->recordActionsColumnLabel('Actions')
            ->stackedOnMobile();
    }
}
