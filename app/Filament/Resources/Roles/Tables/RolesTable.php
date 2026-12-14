<?php

namespace App\Filament\Resources\Roles\Tables;

use App\Models\Role;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Role')
                    ->width('20%')
                    ->wrap()
                    ->description(fn (Role $record): string => $record->role_key)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('is_system')
                    ->label('Type')
                    ->width('12%')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Built-in' : 'Custom')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'gray' : 'info'),
                TextColumn::make('permissions')
                    ->label('Page access')
                    ->width('34%')
                    ->wrap()
                    ->state(function (Role $record): string {
                        $permissions = $record->permissions;
                        if (is_string($permissions)) {
                            $permissions = json_decode($permissions, true);
                        }

                        return collect(is_array($permissions) ? $permissions : [])
                            ->map(fn (string $permission): string => Str::headline($permission))
                            ->join(', ') ?: 'No network pages';
                    }),
                TextColumn::make('users_count')
                    ->label('Assigned users')
                    ->width('14%')
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->width('12%')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'ACTIVE' : 'INACTIVE')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Status'),
            ])
            ->recordActions([
<<<<<<< Updated upstream
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit role')
                    ->visible(fn (Role $record): bool => $record->role_key !== 'ADMIN'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete role')
                    ->requiresConfirmation()
                    ->visible(fn (Role $record): bool => ! $record->is_system && $record->users_count === 0),
=======
                ActionGroup::make([
                    ViewAction::make()->icon('heroicon-o-eye'),
                    EditAction::make()
                        ->icon('heroicon-o-pencil-square')
                        ->visible(fn (Role $record): bool => $record->role_key !== 'ADMIN'),
                    DeleteAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->visible(fn (Role $record): bool => ! $record->is_system && $record->users_count === 0),
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->iconButton(),
>>>>>>> Stashed changes
            ])
            ->recordActionsColumnLabel('Actions')
            ->stackedOnMobile();
    }
}
