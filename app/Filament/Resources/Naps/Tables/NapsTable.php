<?php

namespace App\Filament\Resources\Naps\Tables;

use App\Models\Nap;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class NapsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nap_name')
                    ->label('NAP name')
                    ->width('15%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('nap_number')
                    ->label('NAP number')
                    ->width('9%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('lcp.lcp_name')
                    ->label('LCP')
                    ->wrap()
                    ->placeholder('Not assigned')
                    ->searchable()
                    ->hiddenFrom('xl'),
                TextColumn::make('lcp.olt.olt_name')
                    ->label('OLT')
                    ->width('14%')
                    ->wrap()
                    ->placeholder('Not assigned')
                    ->searchable(),
                TextColumn::make('lcp_port')
                    ->label('Port (0-based)')
                    ->numeric()
                    ->sortable()
                    ->hiddenFrom('lg'),
                TextColumn::make('address')
                    ->width('24%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('max_subscribers')
                    ->label('Capacity')
                    ->width('9%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('subscribers_count')
                    ->label('Port usage')
                    ->width('13%')
                    ->counts([
                        'subscribers' => fn (Builder $query) => $query
                            ->whereNotNull('nap_port')
                            ->whereNull('port_freed_at')
                            ->where('status', '!=', 'DISCONNECTED'),
                    ])
                    ->formatStateUsing(fn (int|string $state, Nap $record): string => "{$state} / {$record->max_subscribers} used · ".max(0, $record->max_subscribers - (int) $state).' available')
                    ->badge()
                    ->color(fn (int|string $state, Nap $record): string => (int) $state >= $record->max_subscribers ? 'danger' : 'gray'),
                TextColumn::make('status')
                    ->width('8%')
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
            ->emptyStateHeading('No NAPs yet')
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
                    ->tooltip('Edit NAP')
                    ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                Action::make('archive')
                    ->label('Archive NAP')
                    ->icon('heroicon-o-archive-box')
                    ->iconButton()
                    ->tooltip('Archive NAP')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('The NAP will be moved to the archive and can be restored later.')
                    ->action(fn (Nap $record) => $record->delete())
                    ->successNotificationTitle('NAP moved to archive.'),
                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-no-symbol')
                    ->iconButton()
                    ->tooltip('Deactivate NAP')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Nap $record) => $record->update(['status' => 'INACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Nap $record): bool => $record->status === 'ACTIVE'),
                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Activate NAP')
                    ->color('success')
                    ->action(fn (Nap $record) => $record->update(['status' => 'ACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Nap $record): bool => $record->status === 'INACTIVE'),
=======
                ActionGroup::make([
                    ViewAction::make()->icon('heroicon-o-eye'),
                    EditAction::make()
                        ->icon('heroicon-o-pencil-square')
                        ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                    Action::make('archive')
                        ->label('Archive NAP')
                        ->icon('heroicon-o-archive-box')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->modalDescription('The NAP will be moved to the archive and can be restored later.')
                        ->action(fn (Nap $record) => $record->delete())
                        ->successNotificationTitle('NAP moved to archive.'),
                    Action::make('deactivate')
                        ->label('Deactivate')
                        ->icon('heroicon-o-no-symbol')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->action(fn (Nap $record) => $record->update(['status' => 'INACTIVE', 'updated_by' => auth()->id()]))
                        ->visible(fn (Nap $record): bool => $record->status === 'ACTIVE'),
                    Action::make('activate')
                        ->label('Activate')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (Nap $record) => $record->update(['status' => 'ACTIVE', 'updated_by' => auth()->id()]))
                        ->visible(fn (Nap $record): bool => $record->status === 'INACTIVE'),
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
