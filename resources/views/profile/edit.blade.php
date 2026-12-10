<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My profile - {{ config('app.name', 'NAP Monitoring') }}</title>
    @filamentStyles
    @vite('resources/css/app.css')
</head>
<body>
@include('components.workspace-sidebar')
<main class="main">
    <header class="topbar">
        <div class="crumb"><button class="menu-toggle" id="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><span>Workspace</span><span>/</span><strong>My profile</strong></div>
        <div class="top-actions">@if ($user->getFilamentAvatarUrl())<span class="avatar"><img src="{{ $user->getFilamentAvatarUrl() }}" alt=""></span>@else<span class="avatar">{{ strtoupper(substr($user->display_name, 0, 2)) }}</span>@endif<span class="user" data-email="{{ $user->email }}" data-role="{{ $user->role_label }}"><strong>{{ $user->display_name }}</strong><small>{{ $user->role_label }}</small></span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit">Sign out</button></form></div>
    </header>

    <div class="content mx-auto grid w-full max-w-screen-2xl gap-5 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('profile_status'))
            <div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-950 dark:text-green-200">{{ session('profile_status') }}</div>
        @endif

        <section class="grid gap-1">
            <span class="text-xs font-semibold uppercase tracking-widest text-blue-600 dark:text-blue-400">Account settings</span>
            <h1 class="m-0 text-2xl font-semibold tracking-tight text-gray-950 dark:text-white">My profile</h1>
            <p class="m-0 text-sm text-gray-500 dark:text-gray-400">Update your profile picture and contact details. Your staff identity is managed by an administrator.</p>
        </section>

        <x-filament::section heading="Staff information" description="Only administrators can change these fields.">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ([['Full name', $user->display_name], ['Assigned role', $user->role_label], ['Department', $user->department?->name ?? 'Not assigned'], ['Position / designation', $user->designation ?: 'Not assigned'], ['Account status', $user->is_active ? 'Active' : 'Inactive']] as [$label, $value])
                    <div class="grid min-w-0 gap-1.5">
                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $label }}</dt>
                        <dd class="m-0 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-filament::section>

        <x-filament::section heading="Contact details" description="You can update your email, contact number, home address, and profile picture.">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="grid gap-5" data-ph-location-fields>
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="grid gap-2 sm:col-span-2">
                        <label for="profile-picture" class="text-sm font-medium text-gray-700 dark:text-gray-200">Profile picture</label>
                        <div class="flex flex-wrap items-center gap-4">
                            @if ($user->getFilamentAvatarUrl())<img id="profile-picture-preview" data-profile-picture-preview src="{{ $user->getFilamentAvatarUrl() }}" alt="Current profile picture" class="size-20 rounded-full object-cover ring-1 ring-gray-200 dark:ring-gray-700">@else<span id="profile-picture-fallback" data-profile-picture-fallback class="grid size-20 place-items-center rounded-full bg-blue-50 text-xl font-semibold text-blue-700 ring-1 ring-blue-200 dark:bg-blue-950 dark:text-blue-200 dark:ring-blue-800">{{ strtoupper(substr($user->display_name, 0, 2)) }}</span><img id="profile-picture-preview" data-profile-picture-preview alt="Profile picture preview" class="size-20 rounded-full object-cover ring-1 ring-gray-200 dark:ring-gray-700" hidden>@endif
                            <div class="grid min-w-0 flex-1 gap-2">
                                <input id="profile-picture" data-profile-picture-input name="profile_picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2.5 file:text-sm file:font-medium hover:file:bg-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:file:bg-gray-800 dark:hover:file:bg-gray-700">
                                <p class="m-0 text-xs text-gray-500 dark:text-gray-400">JPG, PNG, or WebP; up to 2 MB.</p>
                                @error('profile_picture', 'profile')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                                @if ($user->profile_picture_path)<label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300"><input type="checkbox" name="remove_profile_picture" value="1" @checked(old('remove_profile_picture')) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">Remove current picture</label>@endif
                            </div>
                        </div>
                    </div>
                    <div class="grid content-start gap-2">
                        <label for="email" class="text-sm font-medium text-gray-700 dark:text-gray-200">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required maxlength="255" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('email', 'profile')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid content-start gap-2">
                        <label for="phone" class="text-sm font-medium text-gray-700 dark:text-gray-200">Contact number</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" autocomplete="tel" inputmode="numeric" pattern="[0-9]*" maxlength="11" onbeforeinput="if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()" onkeydown="if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11)" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('phone', 'profile')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid gap-2 sm:col-span-2">
                        <label for="address" class="text-sm font-medium text-gray-700 dark:text-gray-200">Home address</label>
                        <textarea id="address" name="address" autocomplete="street-address" maxlength="255" rows="3" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('address', $user->address) }}</textarea>
                        @error('address', 'profile')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid content-start gap-2"><label for="region" class="text-sm font-medium text-gray-700 dark:text-gray-200">Region</label><select id="region" name="region" data-ph-region class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 dark:border-gray-700 dark:bg-gray-900 dark:text-white"><option value="">Select a region</option>@foreach (array_keys(config('ph_locations')) as $region)<option value="{{ $region }}" @selected(old('region', $user->region) === $region)>{{ $region }}</option>@endforeach</select></div>
                    <div class="grid content-start gap-2"><label for="province" class="text-sm font-medium text-gray-700 dark:text-gray-200">Province</label><select id="province" name="province" data-ph-province data-selected-province="{{ old('province', $user->province) }}" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 dark:border-gray-700 dark:bg-gray-900 dark:text-white"><option value="">Select a region first</option></select></div>
                </div>
                <div class="flex justify-end border-t border-gray-200 pt-4 dark:border-gray-700">
                    <x-filament::button type="submit" icon="heroicon-o-check">Save profile</x-filament::button>
                </div>
            </form>
        </x-filament::section>
    </div>
</main>
@include('components.profile-picture-editor')
@include('components.philippine-location-script')
@include('components.view-controls')
@filamentScripts
<script>
    const menuButton = document.getElementById('menu-toggle');
    const workspaceDesktopSidebar = window.matchMedia('(min-width: 681px)');
    const setWorkspaceSidebarOpen = (isOpen) => {
        if (workspaceDesktopSidebar.matches) {
            document.body.classList.toggle('sidebar-closed', !isOpen);
        } else {
            document.body.classList.toggle('sidebar-open', isOpen);
        }

        menuButton.setAttribute('aria-expanded', String(isOpen));
    };
    const closeWorkspaceMenu = () => setWorkspaceSidebarOpen(false);
    menuButton.addEventListener('click', () => {
        const isOpen = workspaceDesktopSidebar.matches
            ? document.body.classList.contains('sidebar-closed')
            : !document.body.classList.contains('sidebar-open');
        setWorkspaceSidebarOpen(isOpen);
    });
    document.querySelector('.workspace-sidebar-backdrop').addEventListener('click', closeWorkspaceMenu);
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeWorkspaceMenu(); });
    workspaceDesktopSidebar.addEventListener('change', () => {
        document.body.classList.remove('sidebar-open', 'sidebar-closed');
        menuButton.setAttribute('aria-expanded', String(workspaceDesktopSidebar.matches));
    });
    menuButton.setAttribute('aria-expanded', String(workspaceDesktopSidebar.matches));

</script>
</body>
</html>
