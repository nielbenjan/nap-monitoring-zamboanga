@push('styles')
    @vite('resources/css/app.css')
@endpush

<x-filament-panels::page>
    @php($user = auth()->user())
    @php($isEditing = $errors->profile->any())

    <div class="grid gap-5">
        @if (session('profile_status'))
            <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">
                {{ session('profile_status') }}
            </div>
        @endif
        @if ($isEditing)
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">
                {{ $errors->profile->first() }}
            </div>
        @endif

        <div class="grid items-start gap-5 xl:grid-cols-[20rem_minmax(0,1fr)]">
            <x-filament::section class="h-full">
                <div class="grid justify-items-center gap-4 text-center">
                    <div class="relative">
                        @if ($user->getFilamentAvatarUrl())
                            <img id="profile-picture-preview" src="{{ $user->getFilamentAvatarUrl() }}" alt="{{ $user->name }} profile picture" class="size-36 rounded-full border-4 border-blue-100 object-cover shadow-sm dark:border-blue-950">
                            <span id="profile-picture-fallback" class="hidden size-36 place-items-center rounded-full border-4 border-blue-100 bg-blue-50 text-4xl font-semibold text-blue-700 dark:border-blue-950 dark:bg-blue-950 dark:text-blue-200">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                        @else
                            <span id="profile-picture-fallback" class="grid size-36 place-items-center rounded-full border-4 border-blue-100 bg-blue-50 text-4xl font-semibold text-blue-700 dark:border-blue-950 dark:bg-blue-950 dark:text-blue-200">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                            <img id="profile-picture-preview" alt="{{ $user->name }} profile picture" class="hidden size-36 rounded-full border-4 border-blue-100 object-cover shadow-sm dark:border-blue-950">
                        @endif
                        <button type="button" data-profile-camera aria-label="Change profile picture" title="Change profile picture" class="absolute bottom-1 right-1 grid size-10 place-items-center rounded-full bg-blue-600 text-white shadow-md transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500">
                            <x-filament::icon icon="heroicon-o-camera" class="size-5" />
                        </button>
                    </div>
                    <div class="grid justify-items-center gap-2">
                        <div class="flex items-center justify-center gap-2">
                            <h2 class="m-0 text-2xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ $user->name }}</h2>
                            <button type="button" data-profile-edit-toggle aria-label="Edit profile information" title="Edit profile information" class="grid size-8 place-items-center rounded-lg text-blue-600 transition hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-blue-500 dark:text-blue-400 dark:hover:bg-gray-800">
                                <x-filament::icon icon="heroicon-o-pencil-square" class="size-5" />
                            </button>
                        </div>
                        <span class="rounded-full bg-blue-100 px-4 py-1 text-xs font-semibold text-blue-800 dark:bg-blue-950 dark:text-blue-200">{{ $user->role_label }}</span>
                    </div>
                </div>

                <div class="my-5 border-t border-gray-200 dark:border-gray-700"></div>

                <dl class="grid gap-4">
                    <div class="grid grid-cols-[1.5rem_minmax(0,1fr)] gap-3">
                        <x-filament::icon icon="heroicon-o-building-office-2" class="mt-0.5 size-5 text-gray-500 dark:text-gray-400" />
                        <div><dt class="text-sm text-gray-500 dark:text-gray-400">Department</dt><dd class="m-0 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $user->department?->name ?? 'Not assigned' }}</dd></div>
                    </div>
                    <div class="grid grid-cols-[1.5rem_minmax(0,1fr)] gap-3">
                        <x-filament::icon icon="heroicon-o-briefcase" class="mt-0.5 size-5 text-gray-500 dark:text-gray-400" />
                        <div><dt class="text-sm text-gray-500 dark:text-gray-400">Position / designation</dt><dd class="m-0 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $user->designation ?: 'Not assigned' }}</dd></div>
                    </div>
                    <div class="grid grid-cols-[1.5rem_minmax(0,1fr)] gap-3">
                        <x-filament::icon icon="heroicon-o-shield-check" class="mt-0.5 size-5 text-gray-500 dark:text-gray-400" />
                        <div><dt class="text-sm text-gray-500 dark:text-gray-400">Account status</dt><dd class="m-0"><span @class(['inline-flex rounded-full px-3 py-1 text-xs font-semibold', 'bg-green-100 text-green-800 dark:bg-green-950 dark:text-green-200' => $user->is_active, 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-200' => ! $user->is_active])>{{ $user->is_active ? 'Active' : 'Inactive' }}</span></dd></div>
                    </div>
                </dl>

                <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm leading-relaxed text-blue-900 dark:border-blue-900 dark:bg-blue-950 dark:text-blue-100">
                    <div class="flex items-start gap-3"><x-filament::icon icon="heroicon-o-information-circle" class="mt-0.5 size-5 shrink-0 text-blue-600 dark:text-blue-300" /><p class="m-0">Your name, role, department, designation, and account status can only be changed by an administrator.</p></div>
                </div>
            </x-filament::section>

            <div class="grid gap-5">
                <nav aria-label="Profile sections" class="flex flex-wrap gap-2 rounded-xl bg-gray-100 p-1 dark:bg-gray-900">
                    <a href="#personal-information" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 shadow-sm dark:bg-gray-800 dark:text-blue-300"><x-filament::icon icon="heroicon-o-user" class="size-4" />Personal information</a>
                    <a href="#editable-information" class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-white hover:text-blue-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-blue-300"><x-filament::icon icon="heroicon-o-phone" class="size-4" />Contact information</a>
                    <a href="#account-security" class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-white hover:text-blue-700 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-blue-300"><x-filament::icon icon="heroicon-o-lock-closed" class="size-4" />Account security</a>
                </nav>

                <x-filament::section id="personal-information" heading="Personal information" description="Your name and employment details are protected account information.">
                    <dl class="grid gap-3">
                        @foreach ([['Full name', $user->name], ['Assigned role', $user->role_label], ['Department', $user->department?->name ?? 'Not assigned'], ['Position / designation', $user->designation ?: 'Not assigned'], ['Account status', $user->is_active ? 'Active' : 'Inactive']] as [$label, $value])
                            <div class="grid grid-cols-[minmax(8rem,.8fr)_minmax(0,1.2fr)_auto] items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-900 max-sm:grid-cols-[minmax(0,1fr)_auto]">
                                <dt class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $label }}</dt>
                                <dd class="m-0 text-sm text-gray-950 dark:text-white max-sm:col-start-1 max-sm:row-start-2">{{ $value }}</dd>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-200 px-3 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"><x-filament::icon icon="heroicon-o-lock-closed" class="size-3.5" />Not editable</span>
                            </div>
                        @endforeach
                    </dl>
                </x-filament::section>

                <x-filament::section id="editable-information" heading="Contact information" description="Use the pencil icon beside your name to edit your contact details and profile picture.">
                    <form id="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="grid gap-5">
                        @csrf
                        @method('PATCH')

                        <div class="grid gap-4">
                            <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                                <label for="profile-picture" class="text-sm font-medium text-gray-800 dark:text-gray-200">Change profile picture</label>
                                <div class="grid gap-2">
                                    <input id="profile-picture" name="profile_picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-profile-editable @disabled(! $isEditing) class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2.5 file:text-sm file:font-medium disabled:cursor-not-allowed disabled:opacity-60 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:file:bg-gray-800">
                                    <span class="text-xs text-gray-500 dark:text-gray-400">JPG, PNG, or WebP; up to 2 MB.</span>
                                    @error('profile_picture', 'profile')<span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>@enderror
                                    @if ($user->profile_picture_path)<label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300"><input type="checkbox" name="remove_profile_picture" value="1" data-profile-editable @disabled(! $isEditing) @checked(old('remove_profile_picture')) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">Remove current picture</label>@endif
                                </div>
                            </div>

                            <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                                <label for="email" class="text-sm font-medium text-gray-800 dark:text-gray-200">Email address</label>
                                <div class="grid gap-1.5"><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required maxlength="255" data-profile-editable @disabled(! $isEditing) class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:disabled:bg-gray-900 dark:disabled:text-gray-400">@error('email', 'profile')<span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>@enderror</div>
                            </div>

                            <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                                <label for="phone" class="text-sm font-medium text-gray-800 dark:text-gray-200">Contact number</label>
                                <div class="grid gap-1.5"><input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" autocomplete="tel" maxlength="30" data-profile-editable @disabled(! $isEditing) class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:disabled:bg-gray-900 dark:disabled:text-gray-400">@error('phone', 'profile')<span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>@enderror</div>
                            </div>

                            <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                                <label for="address" class="text-sm font-medium text-gray-800 dark:text-gray-200">Home address</label>
                                <div class="grid gap-1.5"><textarea id="address" name="address" autocomplete="street-address" maxlength="255" rows="2" data-profile-editable @disabled(! $isEditing) class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:disabled:bg-gray-900 dark:disabled:text-gray-400">{{ old('address', $user->address) }}</textarea>@error('address', 'profile')<span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>@enderror</div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 border-t border-gray-200 pt-4 dark:border-gray-700" @unless ($isEditing) hidden @endunless data-profile-edit-actions>
                            <x-filament::button type="button" color="gray" outlined data-profile-edit-cancel>Cancel</x-filament::button>
                            <x-filament::button type="submit" icon="heroicon-o-check">Save changes</x-filament::button>
                        </div>
                    </form>
                </x-filament::section>

                <x-filament::section id="account-security" heading="Change password" description="Choose a new password to secure your account.">
                    @if (session('profile_password_status'))
                        <div role="status" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">{{ session('profile_password_status') }}</div>
                    @endif
                    @if ($errors->passwordChange->any())
                        <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->passwordChange->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('profile.password.update') }}" class="grid gap-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="grid content-start gap-2 sm:col-span-2">
                                <label for="current-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">Current password</label>
                                <input id="current-password" name="current_password" type="password" autocomplete="current-password" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                @error('current_password', 'passwordChange')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div class="grid content-start gap-2">
                                <label for="new-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">New password</label>
                                <input id="new-password" name="password" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                <span class="text-xs text-gray-500 dark:text-gray-400">Use at least 12 characters.</span>
                                @error('password', 'passwordChange')<p class="m-0 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div class="grid content-start gap-2">
                                <label for="new-password-confirmation" class="text-sm font-medium text-gray-700 dark:text-gray-200">Confirm new password</label>
                                <input id="new-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            </div>
                        </div>
                        <div class="flex justify-end border-t border-gray-200 pt-4 dark:border-gray-700"><x-filament::button type="submit" icon="heroicon-o-lock-closed">Update password</x-filament::button></div>
                    </form>
                </x-filament::section>
            </div>
        </div>
    </div>

    <script>
        const profileForm = document.getElementById('profile-form');
        const profileEditActions = document.querySelector('[data-profile-edit-actions]');
        const profileEditButtons = document.querySelectorAll('[data-profile-edit-toggle]');
        const profilePreview = document.getElementById('profile-picture-preview');
        const profileFallback = document.getElementById('profile-picture-fallback');
        const profilePictureInput = document.getElementById('profile-picture');
        const initialPreviewUrl = profilePreview?.getAttribute('src');
        const initialEditing = {{ $isEditing ? 'true' : 'false' }};

        const setProfileEditing = (isEditing) => {
            profileForm.querySelectorAll('[data-profile-editable]').forEach((field) => {
                field.disabled = !isEditing;
            });
            profileEditActions.hidden = !isEditing;
            profileEditButtons.forEach((button) => {
                button.setAttribute('aria-label', isEditing ? 'Cancel profile editing' : 'Edit profile information');
                button.setAttribute('title', isEditing ? 'Cancel profile editing' : 'Edit profile information');
            });
        };

        profileEditButtons.forEach((button) => button.addEventListener('click', () => {
            const isEditing = profileForm.querySelector('[data-profile-editable]').disabled;
            if (!isEditing) {
                profileForm.reset();
                if (profilePreview) {
                    profilePreview.src = initialPreviewUrl ?? '';
                    profilePreview.hidden = !initialPreviewUrl;
                    profilePreview.classList.toggle('hidden', !initialPreviewUrl);
                }
                if (profileFallback) {
                    profileFallback.hidden = Boolean(initialPreviewUrl);
                    profileFallback.classList.toggle('hidden', Boolean(initialPreviewUrl));
                    profileFallback.classList.toggle('grid', !initialPreviewUrl);
                }
            }
            setProfileEditing(isEditing);
        }));

        document.querySelector('[data-profile-camera]')?.addEventListener('click', () => {
            setProfileEditing(true);
            profilePictureInput.click();
        });

        document.querySelector('[data-profile-edit-cancel]')?.addEventListener('click', () => {
            profileForm.reset();
            if (profilePreview) {
                profilePreview.src = initialPreviewUrl ?? '';
                profilePreview.hidden = !initialPreviewUrl;
                profilePreview.classList.toggle('hidden', !initialPreviewUrl);
            }
            if (profileFallback) {
                profileFallback.hidden = Boolean(initialPreviewUrl);
                profileFallback.classList.toggle('hidden', Boolean(initialPreviewUrl));
                profileFallback.classList.toggle('grid', !initialPreviewUrl);
            }
            setProfileEditing(false);
        });

        profilePictureInput?.addEventListener('change', (event) => {
            const [file] = event.currentTarget.files;
            if (!file || !profilePreview) return;
            profilePreview.src = URL.createObjectURL(file);
            profilePreview.hidden = false;
            profilePreview.classList.remove('hidden');
            if (profileFallback) {
                profileFallback.hidden = true;
                profileFallback.classList.add('hidden');
                profileFallback.classList.remove('grid');
            }
        });

        setProfileEditing(initialEditing);
    </script>
</x-filament-panels::page>
