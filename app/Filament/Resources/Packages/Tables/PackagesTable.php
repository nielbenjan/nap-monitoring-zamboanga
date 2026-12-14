<?php

namespace App\Filament\Resources\Packages\Tables;

use App\Models\Package;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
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
                    ->width('30%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('speed')
                    ->width('20%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('price')
                    ->label('Reference price')
                    ->width('28%')
                    ->money('PHP')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->width('14%')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'ACTIVE' : 'INACTIVE')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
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
                    ->label('Status'),
            ])
            ->recordActions([
<<<<<<< Updated upstream
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit package')
                    ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                Action::make('archive')
                    ->label('Archive package')
                    ->icon('heroicon-o-archive-box')
                    ->iconButton()
                    ->tooltip('Archive package')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('The package will be moved to the archive and can be restored later.')
                    ->action(fn (Package $record) => $record->delete())
                    ->successNotificationTitle('Package moved to archive.'),
                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-no-symbol')
                    ->iconButton()
                    ->tooltip('Deactivate package')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Package $record) => $record->update(['status' => false, 'updated_by' => auth()->id()]))
                    ->visible(fn (Package $record): bool => (bool) $record->status),
                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Activate package')
                    ->color('success')
                    ->action(fn (Package $record) => $record->update(['status' => true, 'updated_by' => auth()->id()]))
                    ->visible(fn (Package $record): bool => ! (bool) $record->status),
=======
                ActionGroup::make([
                    ViewAction::make()->icon('heroicon-o-eye'),
                    EditAction::make()
                        ->icon('heroicon-o-pencil-square')
                        ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                    Action::make('archive')
                        ->label('Archive package')
                        ->icon('heroicon-o-archive-box')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->modalDescription('The package will be moved to the archive and can be restored later.')
                        ->action(fn (Package $record) => $record->delete())
                        ->successNotificationTitle('Package moved to archive.'),
                    Action::make('deactivate')
                        ->label('Deactivate')
                        ->icon('heroicon-o-no-symbol')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->action(fn (Package $record) => $record->update(['status' => false, 'updated_by' => auth()->id()]))
                        ->visible(fn (Package $record): bool => (bool) $record->status),
                    Action::make('activate')
                        ->label('Activate')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (Package $record) => $record->update(['status' => true, 'updated_by' => auth()->id()]))
                        ->visible(fn (Package $record): bool => ! (bool) $record->status),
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
