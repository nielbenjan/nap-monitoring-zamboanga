<?php

namespace App\Filament\Resources\Lcps\Tables;

use App\Models\Lcp;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LcpsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('lcp_name')
                    ->label('LCP name')
                    ->width('20%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('olt.olt_name')
                    ->label('OLT')
                    ->width('18%')
                    ->wrap()
                    ->placeholder('Not assigned')
                    ->searchable(),
                TextColumn::make('frame')
                    ->label('Frame')
                    ->numeric()
                    ->sortable()
                    ->hiddenFrom('lg'),
                TextColumn::make('slot')
                    ->label('Slot (0-based)')
                    ->numeric()
                    ->sortable()
                    ->hiddenFrom('lg'),
                TextColumn::make('port')
                    ->label('OLT port (0-based)')
                    ->numeric()
                    ->sortable()
                    ->hiddenFrom('lg'),
                TextColumn::make('address')
                    ->width('26%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('max_naps')
                    ->label('Maximum NAPs')
                    ->width('16%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->width('12%')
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
            ->emptyStateHeading('No LCPs yet')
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
                    ->tooltip('Edit LCP')
                    ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                Action::make('archive')
                    ->label('Archive LCP')
                    ->icon('heroicon-o-archive-box')
                    ->iconButton()
                    ->tooltip('Archive LCP')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('The LCP will be moved to the archive and can be restored later.')
                    ->action(fn (Lcp $record) => $record->delete())
                    ->successNotificationTitle('LCP moved to archive.'),
                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-no-symbol')
                    ->iconButton()
                    ->tooltip('Deactivate LCP')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Lcp $record) => $record->update(['status' => 'INACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Lcp $record): bool => $record->status === 'ACTIVE'),
                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Activate LCP')
                    ->color('success')
                    ->action(fn (Lcp $record) => $record->update(['status' => 'ACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Lcp $record): bool => $record->status === 'INACTIVE'),
=======
                ActionGroup::make([
                    ViewAction::make()->icon('heroicon-o-eye'),
                    EditAction::make()
                        ->icon('heroicon-o-pencil-square')
                        ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                    Action::make('archive')
                        ->label('Archive LCP')
                        ->icon('heroicon-o-archive-box')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->modalDescription('The LCP will be moved to the archive and can be restored later.')
                        ->action(fn (Lcp $record) => $record->delete())
                        ->successNotificationTitle('LCP moved to archive.'),
                    Action::make('deactivate')
                        ->label('Deactivate')
                        ->icon('heroicon-o-no-symbol')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->action(fn (Lcp $record) => $record->update(['status' => 'INACTIVE', 'updated_by' => auth()->id()]))
                        ->visible(fn (Lcp $record): bool => $record->status === 'ACTIVE'),
                    Action::make('activate')
                        ->label('Activate')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (Lcp $record) => $record->update(['status' => 'ACTIVE', 'updated_by' => auth()->id()]))
                        ->visible(fn (Lcp $record): bool => $record->status === 'INACTIVE'),
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->iconButton(),
>>>>>>> Stashed changes
            ])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([])
            ->stackedOnMobile();
    }
}
