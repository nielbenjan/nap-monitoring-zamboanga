<?php

namespace App\Filament\Resources\Modems\Tables;

use App\Filament\Resources\Modems\ModemInventoryWriter;
use App\Http\Controllers\ModemController;
use App\Models\Modem;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ModemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serial_number')
                    ->label('Serial number')
                    ->searchable(),
                TextColumn::make('model')
                    ->searchable(),
                TextColumn::make('mac_address')
                    ->label('MAC address')
                    ->searchable(),
                TextColumn::make('ip_address')
                    ->label('IP address')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Available' => 'success',
                        'In Use' => 'info',
                        'Damage' => 'danger',
                        'Repair' => 'warning',
                        'POD' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('current_location')
                    ->label('Current location')
                    ->searchable(),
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
                SelectFilter::make('status')
                    ->options([
                        'Available' => 'Available',
                        'In Use' => 'In use',
                        'Damage' => 'Damage',
                        'Repair' => 'Repair',
                        'POD' => 'POD',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(fn (array $data, Modem $record): array => [
                        ...$data,
                        'packages' => $record->packages()->pluck('packages.package_id')->all(),
                    ])
                    ->using(fn (array $data, Modem $record) => app(ModemInventoryWriter::class)->update($record, $data)),
                Action::make('archive')
                    ->label('Archive modem')
                    ->icon('heroicon-o-archive-box')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('The modem will be moved to the archive. Modems assigned to subscribers must be unassigned first.')
                    ->action(fn (Modem $record) => app(ModemController::class)->archiveRecord($record))
                    ->successNotificationTitle('Modem moved to archive.'),
            ])
            ->stackedOnMobile();
    }
}
