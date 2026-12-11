<?php

namespace App\Filament\Resources\Olts\Tables;

use App\Models\Olt;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OltsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('olt_name')
                    ->label('OLT Name')
                    ->searchable(),
                TextColumn::make('device.device_model')
                    ->label('Device Model')
                    ->placeholder('Not assigned')
                    ->searchable()
                    ->hiddenFrom('2xl'),
                TextColumn::make('olt_ip')
                    ->label('IP Address')
                    ->searchable()
                    ->hiddenFrom('2xl'),
                TextColumn::make('location')
                    ->label('Location')
                    ->searchable()
                    ->hiddenFrom('2xl'),
                TextColumn::make('total_frames')
                    ->label('Frames')
                    ->numeric()
                    ->sortable()
                    ->hiddenFrom('lg'),
                TextColumn::make('slots_per_frame')
                    ->label('Slots / frame')
                    ->numeric()
                    ->sortable()
                    ->hiddenFrom('lg'),
                TextColumn::make('ports_per_slot')
                    ->label('Ports / slot')
                    ->numeric()
                    ->sortable()
                    ->hiddenFrom('lg'),
                TextColumn::make('total_ports')
                    ->label('Ports')
                    ->numeric()
                    ->sortable(),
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
            ->emptyStateHeading('No OLTs yet')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                Action::make('archive')
                    ->label('Archive OLT')
                    ->icon('heroicon-o-archive-box')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('The OLT will be moved to the archive and can be restored later.')
                    ->action(fn (Olt $record) => $record->delete())
                    ->successNotificationTitle('OLT moved to archive.'),
                Action::make('deactivate')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Olt $record) => $record->update(['status' => 'INACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Olt $record): bool => $record->status === 'ACTIVE'),
                Action::make('activate')
                    ->color('success')
                    ->action(fn (Olt $record) => $record->update(['status' => 'ACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Olt $record): bool => $record->status === 'INACTIVE'),
            ])
            ->stackedOnMobile();
    }
}
