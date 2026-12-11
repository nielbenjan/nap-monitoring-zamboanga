<?php

namespace App\Filament\Resources\Roles\Tables;

use App\Models\Role;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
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
                    ->description(fn (Role $record): string => $record->role_key)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('is_system')
                    ->label('Type')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Built-in' : 'Custom')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'gray' : 'info'),
                TextColumn::make('permissions')
                    ->label('Page access')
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
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'ACTIVE' : 'INACTIVE')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Status'),
            ])
            ->recordActions([
                EditAction::make()
                    ->visible(fn (Role $record): bool => $record->role_key !== 'ADMIN'),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->visible(fn (Role $record): bool => ! $record->is_system && $record->users_count === 0),
            ])
            ->stackedOnMobile();
    }
}
