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
                    ->width('18%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('device.device_model')
                    ->label('Device Model')
                    ->width('16%')
                    ->wrap()
                    ->placeholder('Not assigned')
                    ->searchable(),
                TextColumn::make('olt_ip')
                    ->label('IP Address')
                    ->width('15%')
                    ->searchable(),
                TextColumn::make('location')
                    ->label('Location')
                    ->width('23%')
                    ->wrap()
                    ->searchable(),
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
                    ->width('10%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->width('10%')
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
                Action::make('viewPortLayout')
                    ->label('View port layout')
                    ->icon('heroicon-o-table-cells')
                    ->iconButton()
                    ->tooltip('View OLT port layout')
                    ->modalHeading(fn (Olt $record): string => 'Port layout · '.$record->olt_name)
                    ->modalWidth('7xl')
                    ->modalContent(function (Olt $record) {
                        $record->loadMissing('device');
                        $slotCount = max(0, min(20, (int) $record->slots_per_frame));
                        $portCount = max(0, min(32, (int) $record->ports_per_slot));
                        $usedPorts = [];
                        $outsideCapacityCount = 0;

                        foreach ($record->lcps()->get(['frame', 'slot', 'port', 'lcp_name']) as $lcp) {
                            $slot = (int) $lcp->slot;
                            $port = (int) $lcp->port;

                            if ((int) $lcp->frame !== 0 || $slot < 0 || $slot >= $slotCount || $port < 0 || $port >= $portCount) {
                                $outsideCapacityCount++;

                                continue;
                            }

                            $usedPorts[$slot.':'.$port] = $lcp->lcp_name;
                        }

                        $version = match ($record->device?->device_code) {
                            'OLT-X2' => 'X2',
                            'OLT-X7' => 'X7',
                            default => $record->device?->device_model ?? 'Custom configuration',
                        };
                        $hardwareLabel = $record->device
                            ? trim($record->device->manufacturer.' '.$version)
                            : 'Custom configuration';

                        return view('filament.resources.olts.port-layout', [
                            'olt' => $record,
                            'hardwareLabel' => $hardwareLabel,
                            'slotCount' => $slotCount,
                            'portCount' => $portCount,
                            'usedPorts' => $usedPorts,
                            'usedCount' => count($usedPorts),
                            'outsideCapacityCount' => $outsideCapacityCount,
                        ]);
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit OLT')
                    ->mutateDataUsing(fn (array $data): array => [...$data, 'updated_by' => auth()->id()]),
                Action::make('archive')
                    ->label('Archive OLT')
                    ->icon('heroicon-o-archive-box')
                    ->iconButton()
                    ->tooltip('Archive OLT')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('The OLT will be moved to the archive and can be restored later.')
                    ->action(fn (Olt $record) => $record->delete())
                    ->successNotificationTitle('OLT moved to archive.'),
                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-no-symbol')
                    ->iconButton()
                    ->tooltip('Deactivate OLT')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(fn (Olt $record) => $record->update(['status' => 'INACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Olt $record): bool => $record->status === 'ACTIVE'),
                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Activate OLT')
                    ->color('success')
                    ->action(fn (Olt $record) => $record->update(['status' => 'ACTIVE', 'updated_by' => auth()->id()]))
                    ->visible(fn (Olt $record): bool => $record->status === 'INACTIVE'),
            ])
            ->stackedOnMobile();
    }
}
