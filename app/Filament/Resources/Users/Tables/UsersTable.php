<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\Role;
use App\Models\User;
use App\Services\UserRoleAssignmentService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label('Department')
                    ->placeholder('-'),
                TextColumn::make('roleDefinition.name')
                    ->label('Role')
                    ->description(fn (User $record): string => $record->role)
                    ->badge()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->options(fn (): array => Role::query()
                        ->where('role_key', '<>', 'SUBSCRIBER')
                        ->orderBy('name')
                        ->pluck('name', 'role_key')
                        ->all()),
                TernaryFilter::make('is_active')
                    ->label('Account status'),
            ])
            ->recordActions([
                Action::make('editRole')
                    ->label('Edit role')
                    ->icon(Heroicon::PencilSquare)
                    ->modalHeading(fn (User $record): string => 'Edit role for '.$record->name)
                    ->fillForm(fn (User $record): array => ['role_key' => $record->role])
                    ->schema([
                        Select::make('role_key')
                            ->label('System role')
                            ->options(fn (): array => Role::query()
                                ->where('is_active', true)
                                ->where('role_key', '<>', 'SUBSCRIBER')
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (Role $role): array => [
                                    $role->role_key => $role->name.' ('.($role->role_key === 'ADMIN'
                                        ? 'All admin pages'
                                        : (collect($role->permissions ?? [])
                                            ->map(fn (string $permission): string => Str::headline($permission))
                                            ->join(', ') ?: 'No network pages')).')',
                                ])
                                ->all())
                            ->required()
                            ->searchable()
                            ->helperText('Each option lists the pages the role can access.'),
                    ])
                    ->action(function (User $record, array $data): void {
                        app(UserRoleAssignmentService::class)->assign($record, $data['role_key'], auth()->user());

                        Notification::make()
                            ->title('User role updated')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (User $record): bool => ! ($record->is(auth()->user()) && $record->role === 'ADMIN')),
            ]);
    }
}
