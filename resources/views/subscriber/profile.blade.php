@extends('subscriber.layout')
@section('title', 'My profile')
@section('content')
@php($user = auth()->user())
@php($isEditing = $errors->profile->any())

<main class="mx-auto grid w-[min(1160px,calc(100%-2rem))] gap-5 py-8 sm:w-[min(1160px,calc(100%-3rem))]">
    @if (session('success'))
        <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if ($isEditing)
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->profile->first() }}</div>
    @endif

    <div class="grid items-start gap-5 xl:grid-cols-[20rem_minmax(0,1fr)]">
        <x-filament::section>
            <div class="grid justify-items-center gap-4 text-center">
                <div class="relative">
                    @if ($user->getFilamentAvatarUrl())
                        <img id="subscriber-profile-picture-preview" src="{{ $user->getFilamentAvatarUrl() }}" alt="{{ $user->name }} profile picture" class="size-36 rounded-full border-4 border-blue-100 object-cover shadow-sm">
                        <span id="subscriber-profile-picture-fallback" class="hidden size-36 place-items-center rounded-full border-4 border-blue-100 bg-blue-50 text-4xl font-semibold text-blue-700">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    @else
                        <span id="subscriber-profile-picture-fallback" class="grid size-36 place-items-center rounded-full border-4 border-blue-100 bg-blue-50 text-4xl font-semibold text-blue-700">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                        <img id="subscriber-profile-picture-preview" alt="{{ $user->name }} profile picture" class="hidden size-36 rounded-full border-4 border-blue-100 object-cover shadow-sm">
                    @endif
                    <button type="button" data-subscriber-profile-camera aria-label="Change profile picture" title="Change profile picture" class="absolute bottom-1 right-1 grid size-10 place-items-center rounded-full bg-blue-600 text-white shadow-md transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"><x-filament::icon icon="heroicon-o-camera" class="size-5" /></button>
                </div>
                <div class="grid justify-items-center gap-2">
                    <div class="flex items-center justify-center gap-2">
                        <h2 class="m-0 text-2xl font-semibold tracking-tight text-gray-950">{{ $user->name }}</h2>
                        <button type="button" data-subscriber-edit-toggle aria-label="Edit profile information" title="Edit profile information" class="grid size-8 place-items-center rounded-lg text-blue-600 transition hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-blue-500"><x-filament::icon icon="heroicon-o-pencil-square" class="size-5" /></button>
                    </div>
                    <span class="rounded-full bg-blue-100 px-4 py-1 text-xs font-semibold text-blue-800">Subscriber</span>
                </div>
            </div>

            <div class="my-5 border-t border-gray-200"></div>
            <dl class="grid gap-4">
                <div class="grid grid-cols-[1.5rem_minmax(0,1fr)] gap-3"><x-filament::icon icon="heroicon-o-envelope" class="mt-0.5 size-5 text-gray-500" /><div><dt class="text-sm text-gray-500">Email address</dt><dd class="m-0 break-all text-sm font-medium text-gray-900">{{ $user->email }}</dd></div></div>
                <div class="grid grid-cols-[1.5rem_minmax(0,1fr)] gap-3"><x-filament::icon icon="heroicon-o-shield-check" class="mt-0.5 size-5 text-gray-500" /><div><dt class="text-sm text-gray-500">Account status</dt><dd class="m-0"><span @class(['inline-flex rounded-full px-3 py-1 text-xs font-semibold', 'bg-green-100 text-green-800' => $user->is_active, 'bg-red-100 text-red-800' => ! $user->is_active])>{{ $user->is_active ? 'Active' : 'Inactive' }}</span></dd></div></div>
            </dl>
            <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm leading-relaxed text-blue-900"><div class="flex items-start gap-3"><x-filament::icon icon="heroicon-o-information-circle" class="mt-0.5 size-5 shrink-0 text-blue-600" /><p class="m-0">Your full name and account status are managed by your service administrator.</p></div></div>
        </x-filament::section>

        <div class="grid gap-5">
            <nav aria-label="Profile sections" class="flex flex-wrap gap-2 rounded-xl bg-gray-100 p-1">
                <a href="#subscriber-personal-information" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 shadow-sm"><x-filament::icon icon="heroicon-o-user" class="size-4" />Personal information</a>
                <a href="#subscriber-contact-information" class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-white hover:text-blue-700"><x-filament::icon icon="heroicon-o-phone" class="size-4" />Contact information</a>
                <a href="#subscriber-account-security" class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-white hover:text-blue-700"><x-filament::icon icon="heroicon-o-lock-closed" class="size-4" />Account security</a>
            </nav>

            <x-filament::section id="subscriber-personal-information" heading="Personal information" description="Your full name and account status cannot be changed here.">
                <dl class="grid gap-3">
                    @foreach ([['Full name', $subscriber->subscriber_name], ['Assigned role', 'Subscriber'], ['Account status', $user->is_active ? 'Active' : 'Inactive']] as [$label, $value])
                        <div class="grid grid-cols-[minmax(8rem,.8fr)_minmax(0,1.2fr)_auto] items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 max-sm:grid-cols-[minmax(0,1fr)_auto]">
                            <dt class="text-sm font-medium text-gray-700">{{ $label }}</dt>
                            <dd class="m-0 text-sm text-gray-950 max-sm:col-start-1 max-sm:row-start-2">{{ $value }}</dd>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-200 px-3 py-1 text-xs font-medium text-gray-700"><x-filament::icon icon="heroicon-o-lock-closed" class="size-3.5" />Not editable</span>
                        </div>
                    @endforeach
                </dl>
            </x-filament::section>

            <x-filament::section id="subscriber-contact-information" heading="Contact information" description="Use the pencil icon beside your name to edit your contact details and profile picture.">
                <form id="subscriber-profile-form" method="POST" action="{{ route('subscriber.profile.update') }}" enctype="multipart/form-data" class="grid gap-5">
                    @csrf
                    @method('PATCH')
                    <div class="grid gap-4">
                        <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                            <label for="subscriber-profile-picture" class="text-sm font-medium text-gray-800">Change profile picture</label>
                            <div class="grid gap-2">
                                <input id="subscriber-profile-picture" name="profile_picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-subscriber-editable @disabled(! $isEditing) class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2.5 file:text-sm file:font-medium disabled:cursor-not-allowed disabled:opacity-60">
                                <span class="text-xs text-gray-500">JPG, PNG, or WebP; up to 2 MB.</span>
                                @error('profile_picture', 'profile')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                                @if ($user->profile_picture_path)<label class="flex items-center gap-2 text-sm text-gray-600"><input type="checkbox" name="remove_profile_picture" value="1" data-subscriber-editable @disabled(! $isEditing) @checked(old('remove_profile_picture')) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">Remove current picture</label>@endif
                            </div>
                        </div>
                        <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                            <label for="email" class="text-sm font-medium text-gray-800">Email address</label>
                            <div class="grid gap-1.5"><input id="email" name="email" type="email" value="{{ old('email', $subscriber->subscriber_email) }}" autocomplete="email" required maxlength="255" data-subscriber-editable @disabled(! $isEditing) class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600">@error('email', 'profile')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                        </div>
                        <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                            <label for="phone" class="text-sm font-medium text-gray-800">Contact number</label>
                            <div class="grid gap-1.5"><input id="phone" name="phone" type="tel" value="{{ old('phone', $subscriber->subscriber_phone) }}" autocomplete="tel" maxlength="30" data-subscriber-editable @disabled(! $isEditing) class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600">@error('phone', 'profile')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                        </div>
                        <div class="grid items-start gap-3 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center">
                            <label for="address" class="text-sm font-medium text-gray-800">Home / service address</label>
                            <div class="grid gap-1.5"><textarea id="address" name="address" autocomplete="street-address" maxlength="255" rows="2" data-subscriber-editable @disabled(! $isEditing) class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600">{{ old('address', $subscriber->subscriber_address) }}</textarea>@error('address', 'profile')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-gray-200 pt-4" @unless ($isEditing) hidden @endunless data-subscriber-edit-actions>
                        <x-filament::button type="button" color="gray" outlined data-subscriber-edit-cancel>Cancel</x-filament::button>
                        <x-filament::button type="submit" icon="heroicon-o-check">Save changes</x-filament::button>
                    </div>
                </form>
            </x-filament::section>

            <x-filament::section id="subscriber-account-security" heading="Change password" description="Choose a new password to secure your account.">
                @if (session('password_status'))
                    <div role="status" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('password_status') }}</div>
                @endif
                @if ($errors->passwordChange->any())
                    <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->passwordChange->first() }}</div>
                @endif
                <form method="POST" action="{{ route('subscriber.profile.password.update') }}" class="grid gap-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="grid content-start gap-2 sm:col-span-2">
                            <label for="subscriber-current-password" class="text-sm font-medium text-gray-700">Current password</label>
                            <input id="subscriber-current-password" name="current_password" type="password" autocomplete="current-password" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('current_password', 'passwordChange')<p class="m-0 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid content-start gap-2">
                            <label for="subscriber-new-password" class="text-sm font-medium text-gray-700">New password</label>
                            <input id="subscriber-new-password" name="password" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <span class="text-xs text-gray-500">Use at least 12 characters.</span>
                            @error('password', 'passwordChange')<p class="m-0 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid content-start gap-2">
                            <label for="subscriber-new-password-confirmation" class="text-sm font-medium text-gray-700">Confirm new password</label>
                            <input id="subscriber-new-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-950 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                    </div>
                    <div class="flex justify-end border-t border-gray-200 pt-4"><x-filament::button type="submit" icon="heroicon-o-lock-closed">Update password</x-filament::button></div>
                </form>
            </x-filament::section>
        </div>
    </div>
</main>

<script>
    const subscriberProfileForm = document.getElementById('subscriber-profile-form');
    const subscriberProfileActions = document.querySelector('[data-subscriber-edit-actions]');
    const subscriberEditButtons = document.querySelectorAll('[data-subscriber-edit-toggle]');
    const subscriberPreview = document.getElementById('subscriber-profile-picture-preview');
    const subscriberFallback = document.getElementById('subscriber-profile-picture-fallback');
    const subscriberPictureInput = document.getElementById('subscriber-profile-picture');
    const initialSubscriberPreviewUrl = subscriberPreview?.getAttribute('src');
    const initialSubscriberEditing = {{ $isEditing ? 'true' : 'false' }};

    const setSubscriberProfileEditing = (isEditing) => {
        subscriberProfileForm.querySelectorAll('[data-subscriber-editable]').forEach((field) => {
            field.disabled = !isEditing;
        });
        subscriberProfileActions.hidden = !isEditing;
        subscriberEditButtons.forEach((button) => {
            button.setAttribute('aria-label', isEditing ? 'Cancel profile editing' : 'Edit profile information');
            button.setAttribute('title', isEditing ? 'Cancel profile editing' : 'Edit profile information');
        });
    };

    const resetSubscriberProfileForm = () => {
        subscriberProfileForm.reset();
        if (subscriberPreview) {
            subscriberPreview.src = initialSubscriberPreviewUrl ?? '';
            subscriberPreview.hidden = !initialSubscriberPreviewUrl;
            subscriberPreview.classList.toggle('hidden', !initialSubscriberPreviewUrl);
        }
        if (subscriberFallback) {
            subscriberFallback.hidden = Boolean(initialSubscriberPreviewUrl);
            subscriberFallback.classList.toggle('hidden', Boolean(initialSubscriberPreviewUrl));
            subscriberFallback.classList.toggle('grid', !initialSubscriberPreviewUrl);
        }
    };

    subscriberEditButtons.forEach((button) => button.addEventListener('click', () => {
        const isEditing = subscriberProfileForm.querySelector('[data-subscriber-editable]').disabled;
        if (!isEditing) resetSubscriberProfileForm();
        setSubscriberProfileEditing(isEditing);
    }));

    document.querySelector('[data-subscriber-profile-camera]')?.addEventListener('click', () => {
        setSubscriberProfileEditing(true);
        subscriberPictureInput.click();
    });

    document.querySelector('[data-subscriber-edit-cancel]')?.addEventListener('click', () => {
        resetSubscriberProfileForm();
        setSubscriberProfileEditing(false);
    });

    subscriberPictureInput?.addEventListener('change', (event) => {
        const [file] = event.currentTarget.files;
        if (!file || !subscriberPreview) return;
        subscriberPreview.src = URL.createObjectURL(file);
        subscriberPreview.hidden = false;
        subscriberPreview.classList.remove('hidden');
        if (subscriberFallback) {
            subscriberFallback.hidden = true;
            subscriberFallback.classList.add('hidden');
            subscriberFallback.classList.remove('grid');
        }
    });

    setSubscriberProfileEditing(initialSubscriberEditing);
</script>
@endsection
