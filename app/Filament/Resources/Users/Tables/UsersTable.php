<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Services\UserRoleAssignmentService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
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
                Action::make('editAccount')
                    ->label('Edit account')
                    ->icon(Heroicon::PencilSquare)
                    ->modalHeading(fn (User $record): string => 'Edit account for '.$record->name)
                    ->modalWidth('2xl')
                    ->fillForm(fn (User $record): array => [
                        'name' => $record->name,
                        'email' => $record->email,
                        'role' => $record->role,
                        'department_id' => $record->department_id,
                        'designation' => $record->designation,
                        'phone' => $record->phone,
                        'address' => $record->address,
                        'is_active' => $record->is_active,
                        'profile_picture_path' => $record->profile_picture_path,
                    ])
                    ->schema([
                        TextInput::make('name')->label('Full name')->required()->maxLength(255),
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
                        TextInput::make('phone')->label('Contact number')->tel()->maxLength(30),
                        Textarea::make('address')->label('Home address')->rows(2)->maxLength(255)->columnSpanFull(),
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
                        $validated = Validator::make($data, [
                            'name' => ['required', 'string', 'max:255'],
                            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($record->getKey())],
                            'role' => ['required', 'string', Rule::exists('roles', 'role_key')->where(fn ($query) => $query->where('is_active', true)->where('role_key', '<>', 'SUBSCRIBER'))],
                            'department_id' => ['nullable', 'string', Rule::exists('departments', 'department_id')->where(fn ($query) => $query->where('status', 'ACTIVE')->orWhere('department_id', $record->department_id))],
                            'designation' => ['nullable', 'string', 'max:100'],
                            'phone' => ['nullable', 'string', 'max:30'],
                            'address' => ['nullable', 'string', 'max:255'],
                            'is_active' => ['required', 'boolean'],
                            'profile_picture_path' => ['nullable', 'string', 'max:255'],
                        ])->validate();

                        $picturePath = $validated['profile_picture_path'] ?? null;
                        if ($picturePath !== null
                            && (! str_starts_with($picturePath, 'profile-photos/') || ! Storage::disk('public')->exists($picturePath))) {
                            throw ValidationException::withMessages(['profile_picture_path' => 'Choose a valid profile picture.']);
                        }

                        $previousPicturePath = $record->profile_picture_path;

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

                            $user->name = $validated['name'];
                            if ($user->email !== $validated['email']) {
                                $user->email_verified_at = null;
                            }
                            $user->email = $validated['email'];
                            $user->department_id = $validated['department_id'] ?? null;
                            $user->designation = $validated['designation'] ?? null;
                            $user->phone = $validated['phone'] ?? null;
                            $user->address = $validated['address'] ?? null;
                            $user->is_active = $validated['is_active'];
                            $user->profile_picture_path = $validated['profile_picture_path'] ?? null;
                            $user->save();
                        });

                        if ($previousPicturePath && $previousPicturePath !== ($validated['profile_picture_path'] ?? null)) {
                            Storage::disk('public')->delete($previousPicturePath);
                        }

                        Notification::make()
                            ->title('User account updated')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (): bool => auth()->user()?->role === 'ADMIN'),
            ])
            ->stackedOnMobile();
    }
}
