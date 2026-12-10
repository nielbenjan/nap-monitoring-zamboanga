@extends('subscriber.layout')
@section('title', 'Settings')
@section('content')
@php($user = auth()->user())

<main class="profile-settings-page grid gap-5">
    <div class="heading">
        <div>
            <span class="eyebrow">Subscriber account</span>
            <h1>Settings</h1>
            <p>Manage your appearance and account security.</p>
        </div>
        <span @class(['status', 'bg-green-100 text-green-800 dark:bg-green-950 dark:text-green-200' => $user->is_active, 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-200' => ! $user->is_active])>{{ $user->is_active ? 'Active account' : 'Inactive account' }}</span>
    </div>

    <x-filament::section class="profile-settings-card" heading="Appearance" description="Choose the theme for your subscriber portal.">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <x-filament::icon icon="heroicon-o-sun" class="size-5 text-gray-500 dark:text-gray-400" />
                <div>
                    <h2 class="m-0 text-sm font-semibold text-gray-900 dark:text-white">Light or dark theme</h2>
                    <p class="m-0 mt-1 text-xs text-gray-500 dark:text-gray-400">Your choice is saved on this device.</p>
                </div>
            </div>
            <button class="portal-theme-toggle portal-settings-theme-toggle rounded-lg border border-gray-200 bg-white text-gray-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200" data-subscriber-theme-toggle type="button" aria-label="Switch to dark mode" aria-pressed="false" title="Switch theme">
                <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                <svg class="moon-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.9 13A8.5 8.5 0 0 1 11 3.1 8.7 8.7 0 1 0 20.9 13Z"/></svg>
                <span class="portal-theme-label">Dark mode</span>
            </button>
        </div>
    </x-filament::section>

    <x-filament::section class="profile-settings-card" heading="Change password" description="Choose a new password to secure your account.">
        @if (session('password_status'))
            <div role="status" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">{{ session('password_status') }}</div>
        @endif
        @if ($errors->passwordChange->any())
            <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->passwordChange->first() }}</div>
        @endif
        <form method="POST" action="{{ route('subscriber.profile.password.update') }}" class="grid gap-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="grid content-start gap-2 sm:col-span-2">
                    <label for="subscriber-current-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">Current password</label>
                    <input id="subscriber-current-password" name="current_password" type="password" autocomplete="current-password" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    @error('current_password', 'passwordChange')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
                <div class="grid content-start gap-2">
                    <label for="subscriber-new-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">New password</label>
                    <input id="subscriber-new-password" name="password" type="password" autocomplete="new-password" minlength="8" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $passwordPolicyDescription }}</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Use at least 12 characters.</span>
                    @error('password', 'passwordChange')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
                <div class="grid content-start gap-2">
                    <label for="subscriber-new-password-confirmation" class="text-sm font-medium text-gray-700 dark:text-gray-200">Confirm new password</label>
                    <input id="subscriber-new-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>
            </div>
            <div class="flex justify-end border-t border-gray-200 pt-4 dark:border-gray-700"><button class="button primary" type="submit">Update password</button></div>
        </form>
    </x-filament::section>

    <x-filament::section class="profile-settings-card" heading="Two-factor authentication" description="Protect sign-in with a one-time code from an authenticator app.">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="m-0 text-sm text-gray-600 dark:text-gray-300">{{ $user->hasTwoFactorEnabled() ? 'Two-factor authentication is enabled.' : 'Two-factor authentication is currently disabled.' }}</p>
            @if ($twoFactorAvailable || $user->hasTwoFactorEnabled())
                <a class="button primary" href="{{ route('two-factor.show') }}">Manage two-factor authentication</a>
            @else
                <p class="m-0 text-sm text-gray-500 dark:text-gray-400">Enrollment is currently disabled by your administrator.</p>
            @endif
        </div>
    </x-filament::section>
</main>
@endsection
