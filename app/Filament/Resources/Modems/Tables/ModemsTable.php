<?php

namespace App\Filament\Resources\Modems\Tables;

use App\Filament\Resources\Modems\ModemInventoryWriter;
use App\Http\Controllers\ModemController;
use App\Models\AuditLog;
use App\Models\Modem;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ModemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->searchPlaceholder('Search by serial number, model, or location...')
            ->columns([
                TextColumn::make('serial_number')
                    ->label('Serial number')
                    ->width('15%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('model')
                    ->width('12%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('mac_address')
                    ->label('MAC address')
                    ->width('14%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('ip_address')
                    ->label('IP address')
                    ->width('11%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('status')
                    ->width('9%')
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
                    ->width('29%')
                    ->wrap()
                    ->searchable(),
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
                Filter::make('created_at')
                    ->label('Date range')
                    ->schema([
                        Select::make('period')
                            ->label('Quick range')
                            ->options([
                                'all' => 'All time',
                                'today' => 'Today',
                                'last_7_days' => 'Last 7 days',
                                'last_30_days' => 'Last 30 days',
                            ])
                            ->placeholder('Custom range'),
                        DatePicker::make('created_from')
                            ->label('From'),
                        DatePicker::make('created_until')
                            ->label('To'),
                    ])
                    ->columns(2)
                    ->query(function (Builder $query, array $data): Builder {
                        $period = $data['period'] ?? null;

                        if ($period === 'all') {
                            return $query;
                        }

                        $start = match ($period) {
                            'today' => now()->startOfDay(),
                            'last_7_days' => now()->subDays(6)->startOfDay(),
                            'last_30_days' => now()->subDays(29)->startOfDay(),
                            default => $data['created_from'] ?? null,
                        };
                        $end = in_array($period, ['today', 'last_7_days', 'last_30_days'], true)
                            ? now()->endOfDay()
                            : ($data['created_until'] ?? null);

                        return $query
                            ->when($start, fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date))
                            ->when($end, fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date));
                    }),
                Filter::make('deleted_at')
                    ->label('Archived date')
                    ->schema([
                        DatePicker::make('deleted_from')->label('From'),
                        DatePicker::make('deleted_until')->label('To'),
                    ])
                    ->columns(2)
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['deleted_from'] ?? null, fn (Builder $query, $date): Builder => $query->whereDate('deleted_at', '>=', $date))
                        ->when($data['deleted_until'] ?? null, fn (Builder $query, $date): Builder => $query->whereDate('deleted_at', '<=', $date))),
            ])
            ->recordActions([
<<<<<<< Updated upstream
                ViewAction::make()
                    ->label('View details')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('View modem details')
                    ->modalHeading(fn (Modem $record): string => 'Modem details - '.$record->serial_number)
                    ->modalWidth('5xl')
                    ->mutateRecordDataUsing(function (array $data, Modem $record): array {
                        $data['activity'] = AuditLog::query()
                            ->with('user')
                            ->where('auditable_type', Modem::class)
                            ->where('auditable_id', (string) $record->getKey())
                            ->latest()
                            ->limit(5)
                            ->get()
                            ->map(function (AuditLog $log): array {
                                $metadata = $log->metadata ?? [];
                                $statusChange = $metadata['status'] ?? null;
                                $changedFields = $metadata['changed_fields'] ?? [];
                                $summary = is_array($statusChange)
                                    ? 'Status changed from '.($statusChange['from'] ?? 'Unknown').' to '.($statusChange['to'] ?? 'Unknown')
                                    : ($changedFields === [] ? Str::headline($log->action) : 'Updated: '.implode(', ', $changedFields));
=======
                ActionGroup::make([
                    ViewAction::make()
                        ->label('View')
                        ->icon('heroicon-o-eye')
                        ->modalHeading(fn (Modem $record): string => 'Modem details - '.$record->serial_number)
                        ->modalWidth('5xl')
                        ->mutateRecordDataUsing(function (array $data, Modem $record): array {
                            $data['activity'] = AuditLog::query()
                                ->with('user')
                                ->where('auditable_type', Modem::class)
                                ->where('auditable_id', (string) $record->getKey())
                                ->latest()
                                ->limit(5)
                                ->get()
                                ->map(function (AuditLog $log): array {
                                    $metadata = $log->metadata ?? [];
                                    $statusChange = $metadata['status'] ?? null;
                                    $changedFields = $metadata['changed_fields'] ?? [];
                                    $summary = is_array($statusChange)
                                        ? 'Status changed from '.($statusChange['from'] ?? 'Unknown').' to '.($statusChange['to'] ?? 'Unknown')
                                        : ($changedFields === [] ? Str::headline($log->action) : 'Updated: '.implode(', ', $changedFields));
>>>>>>> Stashed changes

                                    if (filled($metadata['location'] ?? null)) {
                                        $summary .= ' - '.$metadata['location'];
                                    }

                                    return [
                                        'action' => Str::headline($log->action),
                                        'performed_by' => $log->user?->display_name ?? 'System',
                                        'summary' => $summary,
                                        'created_at' => $log->created_at,
                                    ];
                                })
                                ->all();

<<<<<<< Updated upstream
                        return $data;
                    })
                    ->infolist([
                        Section::make('Modem information')
                            ->schema([
                                TextEntry::make('serial_number')->label('Serial number')->weight('bold'),
                                TextEntry::make('model')->label('Model'),
                                TextEntry::make('mac_address')->label('MAC address')->placeholder('N/A'),
                                TextEntry::make('ip_address')->label('IP address')->placeholder('N/A'),
                                TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'Available' => 'success',
                                        'In Use' => 'warning',
                                        'Damage' => 'danger',
                                        'Repair' => 'info',
                                        default => 'gray',
                                    }),
                                TextEntry::make('current_location')->label('Current location')->placeholder('Not specified'),
                                TextEntry::make('notes')->placeholder('No notes')->columnSpanFull(),
                                TextEntry::make('created_at')->label('Added on')->dateTime(),
                                TextEntry::make('updated_at')->label('Last updated')->dateTime(),
                            ])
                            ->columns(2),
                        Section::make('Recent activity (last 5)')
                            ->schema([
                                RepeatableEntry::make('activity')
                                    ->label('Activity log')
                                    ->schema([
                                        TextEntry::make('action')->badge(),
                                        TextEntry::make('performed_by')->label('By'),
                                        TextEntry::make('summary')->label('Details')->columnSpan(2),
                                        TextEntry::make('created_at')->label('Date / time')->dateTime(),
                                    ])
                                    ->columns(5)
                                    ->contained(false)
                                    ->placeholder('No activity recorded yet.'),
                            ]),
                    ]),
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit modem')
                    ->visible(fn (Modem $record): bool => ! $record->trashed())
                    ->mutateRecordDataUsing(fn (array $data, Modem $record): array => [
                        ...$data,
                        'packages' => $record->packages()->pluck('packages.package_id')->all(),
                    ])
                    ->using(fn (array $data, Modem $record) => app(ModemInventoryWriter::class)->update($record, $data)),
                Action::make('updateStatus')
                    ->label('Update status')
                    ->icon('heroicon-o-arrow-path')
                    ->iconButton()
                    ->tooltip('Update modem status')
                    ->color('warning')
                    ->visible(fn (Modem $record): bool => ! $record->trashed())
                    ->modalHeading('Update modem status')
                    ->modalSubmitActionLabel('Save action')
                    ->fillForm(fn (Modem $record): array => [
                        'movement' => null,
                        'status' => null,
                        'current_location' => $record->current_location,
                    ])
                    ->form([
                        Grid::make(2)
                            ->schema([
                                Select::make('movement')
                                    ->label('Action')
                                    ->placeholder('Select Action...')
                                    ->options([
                                        'taken' => 'Taken (Check-out)',
                                        'returned' => 'Returned (Check-in)',
                                    ])
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, ?string $state): void {
                                        match ($state) {
                                            'taken' => [$set('status', 'In Use'), $set('current_location', 'Customer Site - Assigned')],
                                            'returned' => [$set('status', 'Available'), $set('current_location', 'Warehouse')],
                                            default => null,
                                        };
                                    })
                                    ->required(),
                                Select::make('status')
                                    ->label('New Status')
                                    ->placeholder('Select Status...')
                                    ->options([
                                        'Available' => 'Available',
                                        'In Use' => 'In Use',
                                        'Damage' => 'Damage',
                                        'Repair' => 'Repair',
                                    ])
                                    ->required(),
                                Select::make('current_location')
                                    ->label('New location / assigned to')
                                    ->options(fn (Modem $record): array => collect([
                                        'Warehouse',
                                        'Customer Site - Assigned',
                                        'Repair',
                                        'Needs attention',
                                    ])
                                        ->merge(Modem::query()
                                            ->whereNotNull('current_location')
                                            ->distinct()
                                            ->orderBy('current_location')
                                            ->pluck('current_location'))
                                        ->push($record->current_location)
                                        ->filter(fn (?string $location): bool => filled($location))
                                        ->unique()
                                        ->mapWithKeys(fn (string $location): array => [$location => $location])
                                        ->all())
                                    ->searchable()
                                    ->native(false),
                            ]),
                        Textarea::make('notes')
                            ->label('Notes')
                            ->maxLength(5000)
                            ->columnSpanFull(),
                    ])
                    ->action(function (Modem $record, array $data): void {
                        unset($data['movement']);
                        $data['packages'] = $record->packages()->pluck('packages.package_id')->all();

                        app(ModemInventoryWriter::class)->update($record, $data);
                    })
                    ->successNotificationTitle('Modem status updated.'),
                Action::make('archive')
                    ->label('Archive modem')
                    ->icon('heroicon-o-archive-box')
                    ->iconButton()
                    ->tooltip('Archive modem')
                    ->color('gray')
                    ->visible(fn (Modem $record): bool => ! $record->trashed())
                    ->requiresConfirmation()
                    ->modalDescription('The modem will be moved to the archive. Modems assigned to subscribers must be unassigned first.')
                    ->action(fn (Modem $record) => app(ModemController::class)->archiveRecord($record))
                    ->successNotificationTitle('Modem moved to archive.'),
=======
                            return $data;
                        })
                        ->infolist([
                            Section::make('Modem information')
                                ->schema([
                                    TextEntry::make('serial_number')->label('Serial number')->weight('bold'),
                                    TextEntry::make('model')->label('Model'),
                                    TextEntry::make('mac_address')->label('MAC address')->placeholder('N/A'),
                                    TextEntry::make('ip_address')->label('IP address')->placeholder('N/A'),
                                    TextEntry::make('status')
                                        ->badge()
                                        ->color(fn (string $state): string => match ($state) {
                                            'Available' => 'success',
                                            'In Use' => 'warning',
                                            'Damage' => 'danger',
                                            'Repair' => 'info',
                                            default => 'gray',
                                        }),
                                    TextEntry::make('current_location')->label('Current location')->placeholder('Not specified'),
                                    TextEntry::make('notes')->placeholder('No notes')->columnSpanFull(),
                                    TextEntry::make('created_at')->label('Added on')->dateTime(),
                                    TextEntry::make('updated_at')->label('Last updated')->dateTime(),
                                ])
                                ->columns(2),
                            Section::make('Recent activity (last 5)')
                                ->schema([
                                    RepeatableEntry::make('activity')
                                        ->label('Activity log')
                                        ->schema([
                                            TextEntry::make('action')->badge(),
                                            TextEntry::make('performed_by')->label('By'),
                                            TextEntry::make('summary')->label('Details')->columnSpan(2),
                                            TextEntry::make('created_at')->label('Date / time')->dateTime(),
                                        ])
                                        ->columns(5)
                                        ->contained(false)
                                        ->placeholder('No activity recorded yet.'),
                                ]),
                        ]),
                    EditAction::make()
                        ->label('Edit')
                        ->icon('heroicon-o-pencil-square')
                        ->visible(fn (Modem $record): bool => ! $record->trashed())
                        ->mutateRecordDataUsing(fn (array $data, Modem $record): array => [
                            ...$data,
                            'packages' => $record->packages()->pluck('packages.package_id')->all(),
                        ])
                        ->using(fn (array $data, Modem $record) => app(ModemInventoryWriter::class)->update($record, $data)),
                    Action::make('delete')
                        ->label('Delete')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->visible(fn (Modem $record): bool => ! $record->trashed())
                        ->requiresConfirmation()
                        ->modalDescription('The modem will be moved to the archive. Modems assigned to subscribers must be unassigned first.')
                        ->action(fn (Modem $record) => app(ModemController::class)->archiveRecord($record))
                        ->successNotificationTitle('Modem moved to archive.'),
                    Action::make('updateStatus')
                        ->label('Update status')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->visible(fn (Modem $record): bool => ! $record->trashed())
                        ->modalHeading('Update modem status')
                        ->modalSubmitActionLabel('Save action')
                        ->fillForm(fn (Modem $record): array => [
                            'movement' => null,
                            'status' => null,
                            'current_location' => $record->current_location,
                        ])
                        ->form([
                            Grid::make(2)
                                ->schema([
                                    Select::make('movement')
                                        ->label('Action')
                                        ->placeholder('Select Action...')
                                        ->options([
                                            'taken' => 'Taken (Check-out)',
                                            'returned' => 'Returned (Check-in)',
                                        ])
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, ?string $state): void {
                                            match ($state) {
                                                'taken' => [$set('status', 'In Use'), $set('current_location', 'Customer Site - Assigned')],
                                                'returned' => [$set('status', 'Available'), $set('current_location', 'Warehouse')],
                                                default => null,
                                            };
                                        })
                                        ->required(),
                                    Select::make('status')
                                        ->label('New Status')
                                        ->placeholder('Select Status...')
                                        ->options([
                                            'Available' => 'Available',
                                            'In Use' => 'In Use',
                                            'Damage' => 'Damage',
                                            'Repair' => 'Repair',
                                        ])
                                        ->required(),
                                    Select::make('current_location')
                                        ->label('New location / assigned to')
                                        ->options(fn (Modem $record): array => collect([
                                            'Warehouse',
                                            'Customer Site - Assigned',
                                            'Repair',
                                            'Needs attention',
                                        ])
                                            ->merge(Modem::query()
                                                ->whereNotNull('current_location')
                                                ->distinct()
                                                ->orderBy('current_location')
                                                ->pluck('current_location'))
                                            ->push($record->current_location)
                                            ->filter(fn (?string $location): bool => filled($location))
                                            ->unique()
                                            ->mapWithKeys(fn (string $location): array => [$location => $location])
                                            ->all())
                                        ->searchable()
                                        ->native(false),
                                ]),
                            Textarea::make('notes')
                                ->label('Notes')
                                ->maxLength(5000)
                                ->columnSpanFull(),
                        ])
                        ->action(function (Modem $record, array $data): void {
                            unset($data['movement']);
                            $data['packages'] = $record->packages()->pluck('packages.package_id')->all();

                            app(ModemInventoryWriter::class)->update($record, $data);
                        })
                        ->successNotificationTitle('Modem status updated.'),
                    Action::make('restore')
                        ->label('Retrieve')
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->color('success')
                        ->visible(fn (Modem $record): bool => $record->trashed())
                        ->requiresConfirmation()
                        ->modalDescription('This modem will be retrieved to the active inventory.')
                        ->action(fn (Modem $record) => $record->restore())
                        ->successNotificationTitle('Modem retrieved.'),
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->iconButton(),
>>>>>>> Stashed changes
            ])
            ->recordActionsColumnLabel('Actions')
            ->columnManager(false)
            ->paginationPageOptions([10, 25, 50, 100])
            ->defaultSort('created_at', 'desc')
            ->stackedOnMobile();
    }
}
