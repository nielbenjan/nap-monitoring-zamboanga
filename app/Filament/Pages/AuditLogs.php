<?php

namespace App\Filament\Pages;

use App\Models\AuditLog;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class AuditLogs extends Page implements HasTable
{
    use InteractsWithTable;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'Audit logs';

    protected static ?string $slug = 'audit-logs';

    protected string $view = 'filament.pages.audit-logs';

    protected Width|string|null $maxContentWidth = Width::Full;

    public static function canAccess(): bool
    {
        return Filament::auth()->user()?->role === 'ADMIN';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(AuditLog::query()->with('user'))
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime('M j, Y g:i A')
                    ->sortable(),
                TextColumn::make('action')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'archived' => 'Archived',
                        'deleted' => 'Deleted',
                        'restored' => 'Restored',
                        'generated' => 'Generated',
                        'status_changed' => 'Status changed',
                        default => str_replace('_', ' ', ucfirst($state)),
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created', 'restored' => 'success',
                        'archived', 'deleted' => 'danger',
                        'updated', 'status_changed' => 'info',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('auditable_type')
                    ->label('Record')
                    ->formatStateUsing(function (string $state): string {
                        $recordType = class_basename($state);

                        return $recordType === 'ReportRun'
                            ? 'Report'
                            : (preg_replace('/(?<!^)[A-Z]/', ' $0', $recordType) ?? $recordType);
                    })
                    ->description(fn (AuditLog $record): ?string => $record->subject_label)
                    ->searchable(['auditable_type', 'subject_label'])
                    ->wrap(),
                TextColumn::make('auditable_id')
                    ->label('Record ID')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Performed by')
                    ->formatStateUsing(fn (?string $state, AuditLog $record): string => $record->user?->display_name ?? 'System')
                    ->searchable(['user.name', 'user.email']),
                TextColumn::make('metadata')
                    ->label('Changes')
                    ->state(function (AuditLog $record): string {
                        $changes = collect($record->metadata['changed_fields'] ?? [])
                            ->map(fn (string $field): string => str_replace('_', ' ', ucfirst($field)));

                        if (isset($record->metadata['status'])) {
                            $changes->push('Status: '.($record->metadata['status']['from'] ?? '—').' → '.($record->metadata['status']['to'] ?? '—'));
                        }

                        return $changes->join(', ');
                    })
                    ->placeholder('—')
                    ->wrap()
                    ->limit(100),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(25)
            ->emptyStateHeading('No audit activity yet')
            ->emptyStateDescription('Recorded changes to network inventory and accounts will appear here.');
    }
}
