<?php

namespace App\Filament\Resources\Subscribers\Tables;

use App\Http\Controllers\SubscriberController;
use App\Models\Subscriber;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class SubscribersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('account_no')
                    ->label('Account number')
                    ->width('8%')
                    ->searchable(),
                TextColumn::make('subscriber_name')
                    ->label('Subscriber')
                    ->width('12%')
                    ->formatStateUsing(fn (Subscriber $record): string => $record->display_name)
                    ->searchable(),
                TextColumn::make('subscriber_phone')
                    ->label('Phone')
                    ->width('12%')
                    ->searchable(),
                TextColumn::make('nap.nap_name')
                    ->label('NAP')
                    ->width('8%')
                    ->placeholder('Not assigned')
                    ->searchable(),
                TextColumn::make('nap_port')
                    ->label('NAP port (0-based)')
                    ->width('11%')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('service_assignments')
                    ->label('Modems and packages')
                    ->width('22%')
                    ->wrap()
                    ->state(function (Subscriber $record): array {
                        $assignments = $record->packageAssignments
                            ->map(fn ($assignment): string => ($assignment->modem?->serial_number ?? 'Package only').' → '.($assignment->package?->name ?? 'Unavailable package'))
                            ->values();

                        $pairedModemIds = $record->packageAssignments->pluck('modem_id')->filter()->all();
                        foreach ($record->modemAssignments->whereNull('released_at') as $assignment) {
                            if (! in_array($assignment->modem_id, $pairedModemIds, true)) {
                                $assignments->push(($assignment->modem?->serial_number ?? 'Unavailable modem').' → No package assigned');
                            }
                        }

                        if ($assignments->isEmpty() && ($record->package_id || $record->modem_id)) {
                            $assignments->push(($record->modem?->serial_number ?? 'Package only').' → '.($record->package?->name ?? 'No package assigned'));
                        }

                        return $assignments->all() ?: ['Not assigned'];
                    })
                    ->listWithLineBreaks()
                    ->bulleted(),
                TextColumn::make('activation_date')
                    ->label('Activation date')
                    ->width('12%')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->width('9%')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ACTIVE' => 'success',
                        'SUSPENDED' => 'warning',
                        'DISCONNECTED' => 'danger',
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
            ->emptyStateHeading('No subscribers yet')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                        'SUSPENDED' => 'Suspended',
                        'DISCONNECTED' => 'Disconnected',
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->icon('heroicon-o-eye'),
                    EditAction::make()
                        ->label('Edit subscriber')
                        ->icon('heroicon-o-pencil-square')
                        ->modalWidth('2xl')
                        ->using(function (array $data, Subscriber $record): void {
                            DB::transaction(function () use ($data, $record): void {
                                $subscriber = Subscriber::query()->lockForUpdate()->findOrFail($record->getKey());
                                app(SubscriberController::class)->synchronizeAssignments($data, $subscriber);
                                $data['subscriber_name'] = Subscriber::formatStructuredName($data);
                                $subscriber->update($data);
                            });
                        }),
                    Action::make('archive')
                        ->label('Archive subscriber')
                        ->icon('heroicon-o-archive-box')
                        ->color('gray')
                        ->modalHeading(fn (Subscriber $record): string => "Archive {$record->display_name}?")
                        ->modalDescription('This will release the assigned modem and free the subscriber port. The subscriber can be restored from the archive later.')
                        ->requiresConfirmation()
                        ->action(fn (Subscriber $record) => app(SubscriberController::class)->archiveRecord($record))
                        ->successNotificationTitle('Subscriber moved to archive.'),
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->iconButton(),
            ])
            ->recordActionsColumnLabel('Actions')
            ->stackedOnMobile();
    }
}
