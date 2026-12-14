<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Services\UserRoleAssignmentService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->width('16%')
                    ->wrap()
                    ->formatStateUsing(fn (User $record): string => $record->display_name)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->width('24%')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label('Department')
                    ->width('18%')
                    ->wrap()
                    ->placeholder('-'),
                TextColumn::make('roleDefinition.name')
                    ->label('Role')
                    ->width('23%')
                    ->wrap()
                    ->description(fn (User $record): string => $record->role)
                    ->badge()
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->width('11%')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'ACTIVE' : 'INACTIVE')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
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
<<<<<<< Updated upstream
                Action::make('editAccount')
                    ->label('Edit account')
                    ->icon(Heroicon::PencilSquare)
                    ->iconButton()
                    ->tooltip('Edit account')
                    ->modalHeading(fn (User $record): string => 'Edit account for '.$record->display_name)
                    ->modalWidth('2xl')
                    ->fillForm(fn (User $record): array => [
                        'first_name' => $record->first_name,
                        'middle_name' => $record->middle_name,
                        'last_name' => $record->last_name,
                        'name_suffix' => $record->name_suffix,
                        'email' => $record->email,
                        'role' => $record->role,
                        'department_id' => $record->department_id,
                        'designation' => $record->designation,
                        'phone' => $record->phone,
                        'address' => $record->address,
                        'region' => $record->region,
                        'province' => $record->province,
                        'is_active' => $record->is_active,
                        'profile_picture_path' => $record->profile_picture_path,
                    ])
                    ->schema([
                        TextInput::make('first_name')->label('First name')->required()->maxLength(80),
                        TextInput::make('middle_name')->label('Middle name')->maxLength(80),
                        TextInput::make('last_name')->label('Last name')->required()->maxLength(80),
                        Select::make('name_suffix')->label('Name suffix')->options(config('name_suffixes'))->placeholder('None')->native(false),
                        TextInput::make('email')->email()->required()->maxLength(255),
                        Select::make('role')
                            ->label('Assigned role')
                            ->options(fn (User $record): array => Role::query()
                                ->where('role_key', '<>', 'SUBSCRIBER')
                                ->where(fn ($query) => $query->where('is_active', true)->orWhere('role_key', $record->role))
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (Role $role): array => [
                                    $role->role_key => $role->name.' ('.($role->role_key === 'ADMIN'
                                        ? 'All pages'
                                        : (collect($role->permissions ?? [])
                                            ->map(fn (string $permission): string => Str::headline($permission))
                                            ->join(', ') ?: 'No network pages')).')',
                                ])
                                ->all())
                            ->required()
                            ->searchable()
                            ->helperText('Role permissions determine the pages this account can access.'),
                        Select::make('department_id')
                            ->label('Department')
                            ->options(fn (User $record): array => Department::query()
                                ->where(fn ($query) => $query->where('status', 'ACTIVE')->orWhere('department_id', $record->department_id))
                                ->orderBy('name')
                                ->pluck('name', 'department_id')
                                ->all())
                            ->searchable()
                            ->nullable(),
                        TextInput::make('designation')->label('Position / designation')->maxLength(100),
                        TextInput::make('phone')
                            ->label('Contact number')
                            ->tel()
                            ->maxLength(11)
                            ->rule('regex:/^[0-9]{1,11}$/')
                            ->extraInputAttributes([
                                'inputmode' => 'numeric',
                                'pattern' => '[0-9]*',
                                'onbeforeinput' => 'if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()',
                                'onkeydown' => 'if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0, 11)',
                            ]),
                        Textarea::make('address')->label('Street / local address')->rows(2)->maxLength(255)->columnSpanFull(),
                        Select::make('region')
                            ->options(array_combine(array_keys(config('ph_locations')), array_keys(config('ph_locations'))))
                            ->live()
                            ->afterStateUpdated(fn (Set $set): mixed => $set('province', null)),
                        Select::make('province')
                            ->options(fn (Get $get): array => collect(config('ph_locations.'.$get('region'), []))
                                ->mapWithKeys(fn (string $province): array => [$province => $province])
                                ->all())
                            ->required(fn (Get $get): bool => filled($get('region')) && $get('region') !== 'National Capital Region (NCR)')
                            ->disabled(fn (Get $get): bool => blank($get('region')) || config('ph_locations.'.$get('region'), []) === [])
                            ->placeholder(fn (Get $get): string => $get('region') === 'National Capital Region (NCR)' ? 'No province for this region' : 'Select a province'),
                        FileUpload::make('profile_picture_path')
                            ->label('Profile picture')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->disk('public')
                            ->directory('profile-photos')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                        Toggle::make('is_active')->label('Account active'),
                    ])
                    ->action(function (User $record, array $data): void {
                        $actor = auth()->user();
                        $validator = Validator::make($data, [
                            'first_name' => ['required', 'string', 'max:80'],
                            'middle_name' => ['nullable', 'string', 'max:80'],
                            'last_name' => ['required', 'string', 'max:80'],
                            'name_suffix' => ['nullable', 'string', 'max:10', Rule::in(array_keys(config('name_suffixes')))],
                            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($record->getKey())],
                            'role' => ['required', 'string', Rule::exists('roles', 'role_key')->where(fn ($query) => $query
                                ->where('role_key', '<>', 'SUBSCRIBER')
                                ->where(fn ($roleQuery) => $roleQuery->where('is_active', true)->orWhere('role_key', $record->role)))],
                            'department_id' => ['nullable', 'string', Rule::exists('departments', 'department_id')->where(fn ($query) => $query->where('status', 'ACTIVE')->orWhere('department_id', $record->department_id))],
                            'designation' => ['nullable', 'string', 'max:100'],
                            'phone' => ['nullable', 'string', 'max:11', 'regex:/^[0-9]{1,11}$/'],
                            'address' => ['nullable', 'string', 'max:255'],
                            'region' => ['nullable', 'string', Rule::in(array_keys(config('ph_locations')))],
                            'province' => [Rule::requiredIf(filled($data['region'] ?? null) && $data['region'] !== 'National Capital Region (NCR)'), 'nullable', 'string', Rule::in(config('ph_locations.'.($data['region'] ?? ''), []))],
                            'is_active' => ['required', 'boolean'],
                            'profile_picture_path' => ['nullable', 'string', 'max:255'],
                        ]);
=======
                ActionGroup::make([
                    ViewAction::make()
                        ->label('View account')
                        ->icon('heroicon-o-eye')
                        ->modalWidth('2xl')
                        ->infolist([
                            TextEntry::make('display_name')->label('Name'),
                            TextEntry::make('email')->label('Email address'),
                            TextEntry::make('roleDefinition.name')->label('Role'),
                            TextEntry::make('department.name')->label('Department')->placeholder('Not assigned'),
                            TextEntry::make('designation')->label('Position')->placeholder('Not specified'),
                            TextEntry::make('phone')->label('Phone')->placeholder('Not specified'),
                            TextEntry::make('address')->label('Address')->placeholder('Not specified')->columnSpanFull(),
                            TextEntry::make('region')->label('Region')->placeholder('Not specified'),
                            TextEntry::make('province')->label('Province')->placeholder('Not specified'),
                            TextEntry::make('is_active')
                                ->label('Status')
                                ->formatStateUsing(fn (bool $state): string => $state ? 'ACTIVE' : 'INACTIVE')
                                ->badge()
                                ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                        ])
                        ->modalHeading(fn (User $record): string => 'Account details - '.$record->display_name),
                    Action::make('editAccount')
                        ->label('Edit account')
                        ->icon(Heroicon::PencilSquare)
                        ->modalHeading(fn (User $record): string => 'Edit account for '.$record->display_name)
                        ->modalWidth('2xl')
                        ->fillForm(fn (User $record): array => [
                            'first_name' => $record->first_name,
                            'middle_name' => $record->middle_name,
                            'last_name' => $record->last_name,
                            'name_suffix' => $record->name_suffix,
                            'email' => $record->email,
                            'role' => $record->role,
                            'department_id' => $record->department_id,
                            'designation' => $record->designation,
                            'phone' => $record->phone,
                            'address' => $record->address,
                            'region' => $record->region,
                            'province' => $record->province,
                            'is_active' => $record->is_active,
                            'profile_picture_path' => $record->profile_picture_path,
                        ])
                        ->schema([
                            TextInput::make('first_name')->label('First name')->required()->maxLength(80),
                            TextInput::make('middle_name')->label('Middle name')->maxLength(80),
                            TextInput::make('last_name')->label('Last name')->required()->maxLength(80),
                            Select::make('name_suffix')->label('Name suffix')->options(config('name_suffixes'))->placeholder('None')->native(false),
                            TextInput::make('email')->email()->required()->maxLength(255),
                            Select::make('role')
                                ->label('Assigned role')
                                ->options(fn (User $record): array => Role::query()
                                    ->where('role_key', '<>', 'SUBSCRIBER')
                                    ->where(fn ($query) => $query->where('is_active', true)->orWhere('role_key', $record->role))
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn (Role $role): array => [
                                        $role->role_key => $role->name.' ('.($role->role_key === 'ADMIN'
                                            ? 'All pages'
                                            : (collect($role->permissions ?? [])
                                                ->map(fn (string $permission): string => Str::headline($permission))
                                                ->join(', ') ?: 'No network pages')).')',
                                    ])
                                    ->all())
                                ->required()
                                ->searchable()
                                ->helperText('Role permissions determine the pages this account can access.'),
                            Select::make('department_id')
                                ->label('Department')
                                ->options(fn (User $record): array => Department::query()
                                    ->where(fn ($query) => $query->where('status', 'ACTIVE')->orWhere('department_id', $record->department_id))
                                    ->orderBy('name')
                                    ->pluck('name', 'department_id')
                                    ->all())
                                ->searchable()
                                ->nullable(),
                            TextInput::make('designation')->label('Position / designation')->maxLength(100),
                            TextInput::make('phone')
                                ->label('Contact number')
                                ->tel()
                                ->maxLength(11)
                                ->rule('regex:/^[0-9]{1,11}$/')
                                ->extraInputAttributes([
                                    'inputmode' => 'numeric',
                                    'pattern' => '[0-9]*',
                                    'onbeforeinput' => 'if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()',
                                    'onkeydown' => 'if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()',
                                    'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0, 11)',
                                ]),
                            Textarea::make('address')->label('Street / local address')->rows(2)->maxLength(255)->columnSpanFull(),
                            Select::make('region')
                                ->options(array_combine(array_keys(config('ph_locations')), array_keys(config('ph_locations'))))
                                ->live()
                                ->afterStateUpdated(fn (Set $set): mixed => $set('province', null)),
                            Select::make('province')
                                ->options(fn (Get $get): array => collect(config('ph_locations.'.$get('region'), []))
                                    ->mapWithKeys(fn (string $province): array => [$province => $province])
                                    ->all())
                                ->required(fn (Get $get): bool => filled($get('region')) && $get('region') !== 'National Capital Region (NCR)')
                                ->disabled(fn (Get $get): bool => blank($get('region')) || config('ph_locations.'.$get('region'), []) === [])
                                ->placeholder(fn (Get $get): string => $get('region') === 'National Capital Region (NCR)' ? 'No province for this region' : 'Select a province'),
                            FileUpload::make('profile_picture_path')
                                ->label('Profile picture')
                                ->image()
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                ->disk('public')
                                ->directory('profile-photos')
                                ->visibility('public')
                                ->maxSize(2048)
                                ->columnSpanFull(),
                            Toggle::make('is_active')->label('Account active'),
                        ])
                        ->action(function (User $record, array $data): void {
                            $actor = auth()->user();
                            $validator = Validator::make($data, [
                                'first_name' => ['required', 'string', 'max:80'],
                                'middle_name' => ['nullable', 'string', 'max:80'],
                                'last_name' => ['required', 'string', 'max:80'],
                                'name_suffix' => ['nullable', 'string', 'max:10', Rule::in(array_keys(config('name_suffixes')))],
                                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($record->getKey())],
                                'role' => ['required', 'string', Rule::exists('roles', 'role_key')->where(fn ($query) => $query
                                    ->where('role_key', '<>', 'SUBSCRIBER')
                                    ->where(fn ($roleQuery) => $roleQuery->where('is_active', true)->orWhere('role_key', $record->role)))],
                                'department_id' => ['nullable', 'string', Rule::exists('departments', 'department_id')->where(fn ($query) => $query->where('status', 'ACTIVE')->orWhere('department_id', $record->department_id))],
                                'designation' => ['nullable', 'string', 'max:100'],
                                'phone' => ['nullable', 'string', 'max:11', 'regex:/^[0-9]{1,11}$/'],
                                'address' => ['nullable', 'string', 'max:255'],
                                'region' => ['nullable', 'string', Rule::in(array_keys(config('ph_locations')))],
                                'province' => [Rule::requiredIf(filled($data['region'] ?? null) && $data['region'] !== 'National Capital Region (NCR)'), 'nullable', 'string', Rule::in(config('ph_locations.'.($data['region'] ?? ''), []))],
                                'is_active' => ['required', 'boolean'],
                                'profile_picture_path' => ['nullable', 'string', 'max:255'],
                            ]);

                            if ($validator->fails()) {
                                Notification::make()
                                    ->title('Account was not saved')
                                    ->body($validator->errors()->first())
                                    ->danger()
                                    ->send();

                                return;
                            }

                            $validated = $validator->validated();

                            $picturePath = $validated['profile_picture_path'] ?? null;
                            if ($picturePath !== null
                                && (! str_starts_with($picturePath, 'profile-photos/') || ! Storage::disk('public')->exists($picturePath))) {
                                throw ValidationException::withMessages(['profile_picture_path' => 'Choose a valid profile picture.']);
                            }

                            $previousPicturePath = $record->profile_picture_path;

                            try {
                                DB::transaction(function () use ($actor, $record, $validated): void {
                                    $user = User::query()->lockForUpdate()->findOrFail($record->getKey());

                                    if ($user->is($actor) && ! $validated['is_active']) {
                                        throw ValidationException::withMessages(['is_active' => 'You cannot deactivate your own account.']);
                                    }

                                    if ($user->role === 'ADMIN'
                                        && $user->is_active
                                        && ($validated['role'] !== 'ADMIN' || ! $validated['is_active'])
                                        && User::query()->where('role', 'ADMIN')->where('is_active', true)->lockForUpdate()->get()->count() <= 1) {
                                        throw ValidationException::withMessages(['role' => 'At least one active administrator must remain.']);
                                    }

                                    if ($user->role !== $validated['role']) {
                                        app(UserRoleAssignmentService::class)->assign($user, $validated['role'], $actor);
                                        $user->refresh();
                                    }

                                    $user->name = User::formatStructuredName($validated);
                                    $user->first_name = $validated['first_name'];
                                    $user->middle_name = $validated['middle_name'] ?? null;
                                    $user->last_name = $validated['last_name'];
                                    $user->name_suffix = $validated['name_suffix'] ?? null;
                                    if ($user->email !== $validated['email']) {
                                        $user->email_verified_at = null;
                                    }
                                    $user->email = $validated['email'];
                                    $user->department_id = $validated['department_id'] ?? null;
                                    $user->designation = $validated['designation'] ?? null;
                                    $user->phone = $validated['phone'] ?? null;
                                    $user->address = $validated['address'] ?? null;
                                    $user->region = $validated['region'] ?? null;
                                    $user->province = $validated['province'] ?? null;
                                    $user->is_active = $validated['is_active'];
                                    $user->profile_picture_path = $validated['profile_picture_path'] ?? null;
                                    $user->save();
                                });
                            } catch (ValidationException $exception) {
                                Notification::make()
                                    ->title('Account was not saved')
                                    ->body($exception->errors()[array_key_first($exception->errors())][0] ?? 'Review the account information and try again.')
                                    ->danger()
                                    ->send();

                                return;
                            } catch (\Throwable $exception) {
                                report($exception);

                                Notification::make()
                                    ->title('Account could not be saved')
                                    ->body('A server error occurred. The details were recorded for troubleshooting.')
                                    ->danger()
                                    ->send();

                                return;
                            }

                            if ($previousPicturePath && $previousPicturePath !== ($validated['profile_picture_path'] ?? null)) {
                                Storage::disk('public')->delete($previousPicturePath);
                            }
>>>>>>> Stashed changes

                            Notification::make()
                                ->title('User account updated')
                                ->success()
                                ->send();
                        })
                        ->visible(fn (): bool => auth()->user()?->role === 'ADMIN'),
                    Action::make('archive')
                        ->label('Archive account')
                        ->icon('heroicon-o-archive-box')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->modalHeading(fn (User $record): string => 'Archive '.$record->display_name.'?')
                        ->modalDescription('This staff account will be moved to the archive and can be restored later.')
                        ->action(function (User $record): void {
                            DB::transaction(function () use ($record): void {
                                $user = User::query()->lockForUpdate()->findOrFail($record->getKey());

                                if ($user->is(auth()->user())) {
                                    throw ValidationException::withMessages(['user' => 'You cannot archive your own account.']);
                                }

                                if ($user->role === 'ADMIN' && $user->is_active
                                    && User::query()->where('role', 'ADMIN')->where('is_active', true)->lockForUpdate()->count() <= 1) {
                                    throw ValidationException::withMessages(['user' => 'At least one active administrator must remain.']);
                                }

                                $user->delete();
                            });
<<<<<<< Updated upstream
                        } catch (ValidationException $exception) {
                            Notification::make()
                                ->title('Account was not saved')
                                ->body($exception->errors()[array_key_first($exception->errors())][0] ?? 'Review the account information and try again.')
                                ->danger()
                                ->send();

                            return;
                        } catch (\Throwable $exception) {
                            report($exception);

                            Notification::make()
                                ->title('Account could not be saved')
                                ->body('A server error occurred. The details were recorded for troubleshooting.')
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($previousPicturePath && $previousPicturePath !== ($validated['profile_picture_path'] ?? null)) {
                            Storage::disk('public')->delete($previousPicturePath);
                        }

                        Notification::make()
                            ->title('User account updated')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (): bool => auth()->user()?->role === 'ADMIN'),
                Action::make('archive')
                    ->label('Archive account')
                    ->icon('heroicon-o-archive-box')
                    ->iconButton()
                    ->tooltip('Archive account')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => 'Archive '.$record->display_name.'?')
                    ->modalDescription('This staff account will be moved to the archive and can be restored later.')
                    ->action(function (User $record): void {
                        DB::transaction(function () use ($record): void {
                            $user = User::query()->lockForUpdate()->findOrFail($record->getKey());

                            if ($user->is(auth()->user())) {
                                throw ValidationException::withMessages(['user' => 'You cannot archive your own account.']);
                            }

                            if ($user->role === 'ADMIN' && $user->is_active
                                && User::query()->where('role', 'ADMIN')->where('is_active', true)->lockForUpdate()->count() <= 1) {
                                throw ValidationException::withMessages(['user' => 'At least one active administrator must remain.']);
                            }

                            $user->delete();
                        });
                    })
                    ->successNotificationTitle('User account moved to archive.')
                    ->visible(fn (User $record): bool => auth()->user()?->role === 'ADMIN'
                        && $record->role !== 'SUBSCRIBER'
                        && ! $record->is(auth()->user())),
=======
                        })
                        ->successNotificationTitle('User account moved to archive.')
                        ->visible(fn (User $record): bool => auth()->user()?->role === 'ADMIN'
                            && $record->role !== 'SUBSCRIBER'
                            && ! $record->is(auth()->user())),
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
