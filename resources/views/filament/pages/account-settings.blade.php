@push('styles')
    @vite('resources/css/app.css')
@endpush

<x-filament-panels::page>
    @php($user = auth()->user())

    <div class="grid w-full min-w-0 max-w-full gap-5">
        @if (session('profile_password_status'))
            <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">{{ session('profile_password_status') }}</div>
        @endif
        @if (session('security_status'))
            <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">{{ session('security_status') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->first() }}</div>
        @endif

        <div
            class="grid min-w-0 grid-cols-1 items-start gap-5 lg:grid-cols-[15rem_minmax(0,1fr)]"
            x-data="{ activeSection: window.location.hash.slice(1) || 'appearance-settings' }"
            x-init="if (!$el.querySelector('#' + activeSection)) activeSection = 'appearance-settings'"
            x-on:hashchange.window="activeSection = document.getElementById(window.location.hash.slice(1)) ? window.location.hash.slice(1) : 'appearance-settings'"
        >
            <aside class="h-fit rounded-xl border border-gray-200 bg-white p-3 text-gray-900 shadow-sm dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100">
                <p class="mb-3 px-3 pt-2 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Settings menu</p>
                <nav aria-label="Settings sections" class="grid gap-1">
                    <a href="#appearance-settings" x-on:click="activeSection = 'appearance-settings'" x-bind:class="activeSection === 'appearance-settings' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white'" class="flex min-h-10 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"><x-filament::icon icon="heroicon-o-swatch" class="size-4 shrink-0" />Appearance</a>
                    <a href="#account-security" x-on:click="activeSection = 'account-security'" x-bind:class="activeSection === 'account-security' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white'" class="flex min-h-10 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"><x-filament::icon icon="heroicon-o-lock-closed" class="size-4 shrink-0" />Account security</a>
                    @if ($user->role === 'ADMIN')
                        <a href="#login-captcha" x-on:click="activeSection = 'login-captcha'" x-bind:class="activeSection === 'login-captcha' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white'" class="flex min-h-10 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"><x-filament::icon icon="heroicon-o-shield-check" class="size-4 shrink-0" />Login CAPTCHA</a>
                        <a href="#admin-security-settings" x-on:click="activeSection = 'admin-security-settings'" x-bind:class="activeSection === 'admin-security-settings' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white'" class="flex min-h-10 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"><x-filament::icon icon="heroicon-o-shield-check" class="size-4 shrink-0" />Security policies</a>
                        <a href="#account-control" x-on:click="activeSection = 'account-control'" x-bind:class="activeSection === 'account-control' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white'" class="flex min-h-10 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"><x-filament::icon icon="heroicon-o-users" class="size-4 shrink-0" />Account control</a>
                        <a href="#role-access" x-on:click="activeSection = 'role-access'" x-bind:class="activeSection === 'role-access' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white'" class="flex min-h-10 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"><x-filament::icon icon="heroicon-o-key" class="size-4 shrink-0" />Role access</a>
                        <a href="#password-reset-approvals" x-on:click="activeSection = 'password-reset-approvals'" x-bind:class="activeSection === 'password-reset-approvals' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-950 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white'" class="flex min-h-10 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"><x-filament::icon icon="heroicon-o-key" class="size-4 shrink-0" />Password reset approvals @if ($pendingPasswordResetCount > 0)<span class="ml-auto rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ $pendingPasswordResetCount }}</span>@endif</a>
                    @endif
                </nav>
            </aside>

            <div class="grid min-w-0 gap-5">

        <div x-cloak x-show="activeSection === 'appearance-settings'" x-transition.opacity>
        <x-filament::section id="appearance-settings" class="min-w-0 scroll-mt-24" heading="Appearance" description="Choose the theme used across your workspace.">
            <div class="flex min-w-0 flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="m-0 font-medium text-gray-900 dark:text-white">Color theme</p>
                    <p class="m-0 mt-1 text-sm text-gray-500 dark:text-gray-400">Select light, dark, or follow your device setting.</p>
                </div>
                <x-filament-panels::theme-switcher />
            </div>
        </x-filament::section>
        </div>

        <div x-cloak x-show="activeSection === 'account-security'" x-transition.opacity>
        <x-filament::section id="account-security" class="min-w-0 scroll-mt-24" heading="Change password" description="Choose a new password to secure your account.">
            @if ($errors->passwordChange->any())
                <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->passwordChange->first() }}</div>
            @endif
            <form method="POST" action="{{ route('profile.password.update') }}" class="grid min-w-0 gap-4">
                @csrf
                @method('PUT')
                <div class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="grid min-w-0 content-start gap-2 sm:col-span-2">
                        <label for="current-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">Current password</label>
                        <input id="current-password" name="current_password" type="password" autocomplete="current-password" required class="w-full min-w-0 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('current_password', 'passwordChange')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid min-w-0 content-start gap-2">
                        <label for="new-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">New password</label>
                        <input id="new-password" name="password" type="password" autocomplete="new-password" minlength="8" required class="w-full min-w-0 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $passwordPolicyDescription }}</span>
                        @error('password', 'passwordChange')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid min-w-0 content-start gap-2">
                        <label for="new-password-confirmation" class="text-sm font-medium text-gray-700 dark:text-gray-200">Confirm new password</label>
                        <input id="new-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="w-full min-w-0 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    </div>
                </div>
                <div class="flex justify-end border-t border-gray-200 pt-4 dark:border-gray-700"><x-filament::button type="submit" icon="heroicon-o-lock-closed">Update password</x-filament::button></div>
            </form>
            <div class="mt-5 flex min-w-0 flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <div class="min-w-0"><p class="m-0 font-semibold text-gray-900 dark:text-white">Two-factor authentication</p><p class="m-0 mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $user->hasTwoFactorEnabled() ? 'Enabled for this account.' : 'Add an authenticator code to protect this account.' }}</p></div>
                @if ($securitySettings->two_factor_available || $user->hasTwoFactorEnabled())
                    <x-filament::button :href="route('two-factor.show')" tag="a" outlined icon="heroicon-o-shield-check">Manage two-factor</x-filament::button>
                @else
                    <span class="text-sm text-gray-500 dark:text-gray-400">Two-factor enrollment is disabled by your administrator.</span>
                @endif
            </div>
        </x-filament::section>
        </div>

        @if ($user->role === 'ADMIN')
            <div x-cloak x-show="activeSection === 'login-captcha'" x-transition.opacity>
            <x-filament::section id="login-captcha" class="min-w-0 scroll-mt-24" heading="Login CAPTCHA" description="Require a numeric CAPTCHA on shared, staff, admin, and subscriber sign-in pages.">
                <form method="POST" action="{{ route('admin.security.login-captcha.update') }}" class="grid min-w-0 gap-5">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="numeric_captcha_enabled" value="0">
                    <label class="flex min-w-0 items-start gap-3 rounded-xl border border-gray-200 p-4 text-sm dark:border-gray-700"><input type="checkbox" name="numeric_captcha_enabled" value="1" @checked($securitySettings->numeric_captcha_enabled) class="mt-0.5 shrink-0 rounded border-gray-300 text-blue-600"><span class="min-w-0 break-words"><span class="block font-medium text-gray-900 dark:text-white">Enable login CAPTCHA</span><span class="mt-1 block text-gray-500 dark:text-gray-400">When enabled, users must solve a short numeric check before they can sign in.</span></span></label>
                    <div class="flex justify-end"><x-filament::button type="submit" icon="heroicon-o-shield-check">Save CAPTCHA setting</x-filament::button></div>
                </form>
            </x-filament::section>
            </div>

            <div x-cloak x-show="activeSection === 'admin-security-settings'" x-transition.opacity>
            <x-filament::section id="admin-security-settings" class="min-w-0 scroll-mt-24" heading="Security policies" description="Manage global sign-in and password policies, staff and subscriber lockout rules, and role access.">
                <form method="POST" action="{{ route('admin.security.update') }}" class="grid min-w-0 gap-5">
                    @csrf
                    @method('PUT')
                    <div class="grid min-w-0 gap-4 sm:grid-cols-2">
                        <label class="flex min-w-0 items-start gap-3 rounded-xl border border-gray-200 p-4 text-sm dark:border-gray-700"><input type="checkbox" name="two_factor_available" value="1" @checked($securitySettings->two_factor_available) class="mt-0.5 shrink-0 rounded border-gray-300 text-blue-600"><span class="min-w-0 break-words">Allow staff and subscribers to enroll in two-factor authentication</span></label>
                        <label class="grid min-w-0 gap-2 text-sm font-medium">Session timeout (minutes)<input type="number" name="session_timeout_minutes" min="5" max="1440" value="{{ $securitySettings->session_timeout_minutes }}" required class="w-full min-w-0 rounded-lg border border-gray-300 bg-white px-3 py-2.5 dark:border-gray-700 dark:bg-gray-900"></label>
                        <label class="grid min-w-0 gap-2 text-sm font-medium">Minimum password length<input type="number" name="password_min_length" min="8" max="128" value="{{ $securitySettings->password_min_length }}" required class="w-full min-w-0 rounded-lg border border-gray-300 bg-white px-3 py-2.5 dark:border-gray-700 dark:bg-gray-900"></label>
                        <div class="grid min-w-0 gap-3 sm:col-span-2 sm:grid-cols-2">
                            @foreach ([['password_require_uppercase', 'Require an uppercase letter'], ['password_require_lowercase', 'Require a lowercase letter'], ['password_require_number', 'Require a number'], ['password_require_symbol', 'Require a special symbol']] as [$field, $label])
                                <label class="flex min-w-0 items-center gap-3 rounded-xl border border-gray-200 p-3 text-sm dark:border-gray-700"><input type="checkbox" name="{{ $field }}" value="1" @checked($securitySettings->{$field}) class="shrink-0 rounded border-gray-300 text-blue-600"><span class="break-words">{{ $label }}</span></label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex justify-end"><x-filament::button type="submit" icon="heroicon-o-shield-check">Save security settings</x-filament::button></div>
                </form>
            </x-filament::section>
            </div>

            <div x-cloak x-show="activeSection === 'password-reset-approvals'" x-transition.opacity>
                <x-filament::section id="password-reset-approvals" class="min-w-0 scroll-mt-24" heading="Password reset approvals" description="Review staff and administrator password reset requests before sending a reset link.">
                    @include('filament.pages.password-reset-approvals')
                </x-filament::section>
            </div>

            <div x-cloak x-show="activeSection === 'account-control'" x-transition.opacity>
            <x-filament::section id="account-control" class="min-w-0 scroll-mt-24" heading="Staff and subscriber account control" description="After three failed password attempts, sign-in pauses for 60 seconds and allows two final attempts. A fifth failure locks the account until an administrator unlocks it.">
                <div class="grid min-w-0 gap-3">
                    @foreach ($securityUsers as $account)
                        <article class="grid min-w-0 gap-3 rounded-xl border border-gray-200 p-4 dark:border-gray-700 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center">
                            <div class="grid min-w-0 gap-2 sm:grid-cols-2 sm:items-center">
                                <div class="min-w-0"><div class="break-words font-medium">{{ $account->display_name }}</div><div class="break-all text-xs text-gray-500">{{ $account->email }}</div></div>
                                <div class="flex min-w-0 flex-wrap items-center gap-2 text-sm">
                                    <span class="break-words text-gray-600 dark:text-gray-300">{{ $account->roleDefinition?->name ?? $account->role }}</span>
                                    <span @class(['rounded-full px-2.5 py-1 text-xs font-medium', 'bg-green-100 text-green-800 dark:bg-green-950 dark:text-green-200' => $account->is_active && ! $account->is_locked, 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-200' => $account->is_active && $account->is_locked, 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' => ! $account->is_active])>{{ ! $account->is_active ? 'Deactivated' : ($account->is_locked ? 'Locked' : 'Active') }}</span>
                                </div>
                            </div>
                            <div class="flex min-w-0 flex-wrap gap-2">
                                @foreach ([[$account->is_active ? 'deactivate' : 'activate', $account->is_active ? 'Deactivate' : 'Activate'], [$account->is_locked ? 'unlock' : 'lock', $account->is_locked ? 'Unlock' : 'Lock']] as [$action, $label])
                                    <form method="POST" action="{{ route('admin.security.accounts.update', $account) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="{{ $action }}"><button type="submit" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">{{ $label }}</button></form>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($securityUsers->hasPages())
                    <div class="mt-4">{{ $securityUsers->links() }}</div>
                @endif
            </x-filament::section>
            </div>

            <div x-cloak x-show="activeSection === 'role-access'" x-transition.opacity>
            <x-filament::section id="role-access" class="min-w-0 scroll-mt-24" heading="Role based page access" description="Choose which pages each staff role or subscriber account can open.">
                <div class="grid min-w-0 gap-4">
                    @foreach ($securityRoles as $role)
                        @php($rolePermissions = $role->role_key === 'SUBSCRIBER' ? ['subscriber_dashboard' => 'Dashboard', 'subscriber_packages' => 'Packages', 'subscriber_profile' => 'Profile & settings'] : ['olts' => 'OLT management', 'lcps' => 'LCP management', 'naps' => 'NAP management', 'subscribers' => 'Subscribers'])
                        <form method="POST" action="{{ route('admin.security.roles.update', $role) }}" class="grid min-w-0 gap-3 rounded-xl border border-gray-200 p-4 dark:border-gray-700 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center">
                            @csrf @method('PUT')
                            <div class="min-w-0"><div class="break-words font-semibold">{{ $role->name }}</div><div class="mt-2 flex min-w-0 flex-wrap gap-x-5 gap-y-2">@foreach ($rolePermissions as $permission => $label)<label class="flex min-w-0 items-center gap-2 text-sm"><input type="checkbox" name="permissions[]" value="{{ $permission }}" @checked(in_array($permission, $role->permissions ?? [], true)) class="shrink-0 rounded border-gray-300 text-blue-600"><span class="break-words">{{ $label }}</span></label>@endforeach</div></div>
                            <x-filament::button type="submit" size="sm">Save access</x-filament::button>
                        </form>
                    @endforeach
                </div>
            </x-filament::section>
            </div>
        @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>
