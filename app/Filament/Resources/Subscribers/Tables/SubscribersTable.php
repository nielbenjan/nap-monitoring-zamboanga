<?php

namespace App\Filament\Resources\Subscribers\Tables;

use App\Http\Controllers\SubscriberController;
use App\Models\Subscriber;
use Filament\Actions\EditAction;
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
                    ->searchable(),
                TextColumn::make('subscriber_name')
                    ->label('Subscriber')
                    ->searchable(),
                TextColumn::make('subscriber_phone')
                    ->label('Phone')
                    ->searchable(),
                TextColumn::make('nap.nap_name')
                    ->label('NAP')
                    ->placeholder('Not assigned')
                    ->searchable(),
                TextColumn::make('nap_port')
                    ->label('NAP port')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('package.name')
                    ->label('Package')
                    ->placeholder('Not assigned')
                    ->searchable(),
                TextColumn::make('modem.serial_number')
                    ->label('Modem')
                    ->placeholder('Not assigned')
                    ->searchable(),
                TextColumn::make('activation_date')
                    ->label('Activation date')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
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
                EditAction::make()
                    ->using(function (array $data, Subscriber $record): void {
                        DB::transaction(function () use ($data, $record): void {
                            $subscriber = Subscriber::query()->lockForUpdate()->findOrFail($record->getKey());
                            $data['services'] = [[
                                'package_id' => $data['package_id'] ?? null,
                                'modem_id' => $data['modem_id'] ?? null,
                            ]];
                            app(SubscriberController::class)->synchronizeAssignments($data, $subscriber);
                            $subscriber->update($data);
                        });
                    }),
            ]);
    }
}
