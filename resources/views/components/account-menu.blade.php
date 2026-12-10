<style>
.account-control { position:relative; display:flex; align-items:center; }
.account-trigger { display:grid; width:28px; height:34px; place-items:center; border:0; border-radius:7px; background:transparent; color:#8190a2; cursor:pointer; }
.account-trigger:hover,.account-trigger[aria-expanded="true"] { background:#eef3fa; color:#2c4666; }
.account-trigger svg { width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
.account-avatar { display:grid; width:34px; height:34px; place-items:center; border-radius:50%; background:#e9efff; color:#5378c8; font-size:10px; font-weight:750; }
.account-avatar img { display:block; width:100%; height:100%; border-radius:inherit; object-fit:cover; }
.account-menu { position:absolute; top:calc(100% + 12px); right:0; z-index:40; display:grid; width:min(278px,calc(100vw - 24px)); gap:5px; padding:9px; border:1px solid #e4e9f0; border-radius:12px; background:#fff; color:#25364b; box-shadow:0 18px 45px rgb(20 34 52 / 18%); }
.account-menu[hidden] { display:none; }
.account-menu-heading { padding:8px 9px 5px; color:#8693a3; font-size:9px; font-weight:700; letter-spacing:.09em; text-transform:uppercase; }
.account-menu button,.account-menu a { display:flex; width:100%; min-height:39px; align-items:center; gap:10px; padding:0 10px; border:0; border-radius:8px; background:transparent; color:inherit; font:inherit; font-size:11px; text-align:left; text-decoration:none; cursor:pointer; }
.account-menu button:hover,.account-menu a:hover { background:#f3f6fa; }
.account-menu svg { width:16px; height:16px; flex:0 0 16px; fill:none; stroke:currentColor; stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; color:#71839a; }
.account-menu .menu-divider { height:1px; margin:4px 2px; background:#e9edf2; }
.account-menu .menu-state { margin-left:auto; color:#8794a4; font-size:9px; }
.account-menu .text-size-row { display:flex; gap:5px; padding:2px 8px 8px 35px; }
.account-menu .text-size-row button { min-height:29px; justify-content:center; padding:0 8px; border:1px solid #e5eaf0; font-size:10px; }
.account-menu .text-size-row button[aria-pressed="true"] { border-color:#9ab8fb; background:#eef4ff; color:#3267cf; }
.account-menu form.menu-signout { margin:0; }
.account-menu .menu-signout .signout-submit { display:flex; width:100%; min-height:39px; align-items:center; gap:10px; padding:0 10px; border:0; border-radius:8px; background:transparent; color:#bd4353; font:inherit; font-size:11px; text-align:left; cursor:pointer; }
.account-menu .menu-signout .signout-submit:hover { background:#f3f6fa; }
.account-menu .menu-signout svg { color:currentColor; }
.profile-dialog { width:min(420px,calc(100% - 28px)); padding:0; border:1px solid #e1e7ef; border-radius:14px; background:#fff; color:#25364b; box-shadow:0 24px 70px rgb(16 29 43 / 28%); }
.profile-dialog::backdrop { background:rgb(15 23 35 / 48%); backdrop-filter:blur(3px); }
.profile-dialog-head { display:flex; align-items:center; justify-content:space-between; padding:18px 20px; border-bottom:1px solid #edf0f4; }
.profile-dialog-head h2 { margin:0; font-size:16px; }
.profile-dialog-close { display:grid; width:30px; height:30px; place-items:center; border:1px solid #e1e7ef; border-radius:8px; background:#fff; color:#52657b; cursor:pointer; }
.profile-info { display:grid; gap:13px; padding:20px; }
.profile-info div { display:grid; gap:4px; }
.profile-info span { color:#8794a3; font-size:10px; }
.profile-info strong { color:#283b52; font-size:12px; }
.profile-form { display:grid; gap:12px; padding:18px 20px 20px; }
.profile-field { display:grid; gap:6px; }
.profile-field label { color:#52657b; font-size:11px; font-weight:650; }
.profile-field input:not([type="checkbox"]),.profile-field textarea { width:100%; min-height:39px; padding:9px 11px; border:1px solid #dce4ee; border-radius:8px; background:#fff; color:#25364b; font:inherit; font-size:12px; }
.profile-field textarea { min-height:76px; resize:vertical; }
.profile-picture-row { display:flex; align-items:center; gap:12px; }
.profile-picture-row img,.profile-picture-fallback { width:60px; height:60px; flex:0 0 60px; border-radius:50%; object-fit:cover; }
.profile-picture-fallback { display:grid; place-items:center; background:#e9efff; color:#5378c8; font-weight:750; }
.profile-field input:focus { outline:3px solid rgb(57 120 246 / 12%); border-color:#3978f6; }
.profile-help,.profile-error { font-size:10px; }
.profile-help { color:#8794a3; }
.profile-error { color:#bd4353; }
.profile-form-actions { display:flex; justify-content:flex-end; gap:8px; margin-top:5px; }
.profile-form-actions button { min-height:36px; padding:0 12px; border:1px solid #dce4ee; border-radius:8px; background:#fff; color:#40556e; font:inherit; font-size:11px; font-weight:650; cursor:pointer; }
.profile-form-actions button[type="submit"] { border-color:#3978f6; background:#3978f6; color:#fff; }
.profile-status-toast { position:fixed; top:18px; right:18px; z-index:100; max-width:min(420px,calc(100vw - 36px)); padding:12px 16px; border:1px solid #bce8d8; border-radius:10px; background:#effbf5; color:#117a59; box-shadow:0 12px 32px rgb(20 34 52 / 12%); font-size:12px; }
.archive-header-link { display:inline-flex; min-height:34px; align-items:center; gap:7px; padding:0 11px; border:1px solid #dce5f0; border-radius:8px; background:#fff; color:#4f6680; font-size:10px; font-weight:650; white-space:nowrap; }
.archive-header-link:hover { border-color:#afc4e2; background:#f5f8fd; color:#315b9c; }
.archive-header-link svg { width:14px; height:14px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
body.dark-mode .account-menu,body.dark-mode .profile-dialog { border-color:#334154!important; background:#182332!important; color:#e7edf6!important; }
body.dark-mode .account-menu button:hover,body.dark-mode .account-menu a:hover { background:#243247!important; }
body.dark-mode .archive-header-link { border-color:#334154; background:#182332; color:#dce5f1; }
body.dark-mode .account-menu .menu-divider { background:#334154; }
body.dark-mode .profile-dialog-head { border-color:#334154; }
body.dark-mode .profile-field label,body.dark-mode .profile-field input:not([type="checkbox"]),body.dark-mode .profile-field textarea,body.dark-mode .profile-form-actions button { color:#e7edf6; }
body.dark-mode .profile-field input:not([type="checkbox"]),body.dark-mode .profile-field textarea,body.dark-mode .profile-form-actions button { border-color:#334154; background:#182332; }
body.dark-mode .profile-form-actions button[type="submit"] { border-color:#3978f6; background:#3978f6; }
@media(max-width:680px) { .account-trigger { width:25px; } .account-menu { top:calc(100% + 8px); } }
</style>
@if (session('profile_status'))<div class="profile-status-toast" role="status">{{ session('profile_status') }}</div>@endif
<dialog class="profile-dialog" id="profile-dialog" @if ($errors->profile->any() && ! request()->routeIs('profile.edit')) data-open="true" @endif>
    <div class="profile-dialog-head"><h2>Edit my profile</h2><button class="profile-dialog-close" type="button" aria-label="Close profile">&times;</button></div>
    <form class="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PATCH')
        @php
            $profileUser = auth()->user();
            $profilePhone = $profileUser->role === 'SUBSCRIBER' ? $profileUser->subscriber?->subscriber_phone : $profileUser->phone;
            $profileAddress = $profileUser->role === 'SUBSCRIBER' ? $profileUser->subscriber?->subscriber_address : $profileUser->address;
        @endphp
        <div class="profile-field"><label for="profile-picture">Profile picture</label><div class="profile-picture-row">@if ($profileUser->getFilamentAvatarUrl())<img id="profile-picture-preview" src="{{ $profileUser->getFilamentAvatarUrl() }}" alt="Current profile picture">@else<span id="profile-picture-fallback" class="profile-picture-fallback">{{ strtoupper(substr($profileUser->display_name, 0, 2)) }}</span><img id="profile-picture-preview" alt="Profile picture preview" hidden>@endif<div class="profile-field"><input id="profile-picture" name="profile_picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><span class="profile-help">JPG, PNG, or WebP; up to 2 MB.</span></div></div>@error('profile_picture', 'profile')<span class="profile-error">{{ $message }}</span>@enderror@if ($profileUser->profile_picture_path)<label><input type="checkbox" name="remove_profile_picture" value="1" @checked(old('remove_profile_picture'))> Remove current picture</label>@endif</div>
        <div class="profile-field"><label for="profile-email">Email address</label><input id="profile-email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" required maxlength="255">@error('email', 'profile')<span class="profile-error">{{ $message }}</span>@enderror</div>
        <div class="profile-field"><label for="profile-phone">Contact number</label><input id="profile-phone" name="phone" type="tel" value="{{ old('phone', $profilePhone) }}" autocomplete="tel" inputmode="numeric" pattern="[0-9]*" maxlength="11" onbeforeinput="if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()" onkeydown="if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11)">@error('phone', 'profile')<span class="profile-error">{{ $message }}</span>@enderror</div>
        <div class="profile-field"><label for="profile-address">Home address</label><textarea id="profile-address" name="address" autocomplete="street-address" maxlength="255">{{ old('address', $profileAddress) }}</textarea>@error('address', 'profile')<span class="profile-error">{{ $message }}</span>@enderror</div>
        <div class="profile-form-actions"><button class="profile-dialog-cancel" type="button">Cancel</button><button type="submit">Save changes</button></div>
    </form>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.topbar');
    const identity = header?.querySelector('.user-menu, .user');
    if (!header || !identity) return;

    const signOut = header.querySelector('.header-signout');
    if (signOut) {
        signOut.classList.remove('header-signout');
        signOut.classList.add('menu-signout');
    }
    identity.querySelector(':scope > svg:last-of-type')?.remove();

    const avatarUrl = @json(auth()->user()->getFilamentAvatarUrl());
    let avatar = header.querySelector('.avatar, .user-avatar, .account-avatar');
    if (!avatar) {
        avatar = document.createElement('span');
        avatar.className = 'avatar account-avatar';
        identity.insertAdjacentElement('beforebegin', avatar);
    }
    if (avatarUrl) {
        const image = document.createElement('img');
        image.src = avatarUrl;
        image.alt = '';
        avatar.replaceChildren(image);
    } else if (!avatar.textContent.trim()) {
        avatar.textContent = identity.querySelector('strong')?.textContent.trim().slice(0, 2).toUpperCase() || 'U';
    }

    const archiveLink = document.createElement('a');
    archiveLink.className = 'archive-header-link';
    archiveLink.href = @json(route('archive.index'));
    archiveLink.setAttribute('aria-label', 'Archived records');
    archiveLink.innerHTML = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 5h14v12H3zM2 2h16v3H2zm5 7h6"/></svg><span>Archived</span>';
    identity.insertAdjacentElement('beforebegin', archiveLink);

    const avatarText = identity.querySelector('.user-avatar')?.textContent.trim() || '';
    const control = document.createElement('div');
    control.className = 'account-control';
    control.innerHTML = `<button class="account-trigger" type="button" aria-label="Open account menu" aria-expanded="false" aria-controls="account-menu"><svg viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg></button><div class="account-menu" id="account-menu" hidden><button class="profile-open" type="button"><svg viewBox="0 0 20 20"><circle cx="10" cy="6.5" r="3"/><path d="M3.5 17a6.5 6.5 0 0 1 13 0"/></svg><span>Edit my profile</span></button><div class="menu-divider"></div><div class="account-menu-heading">Settings</div><button class="theme-toggle" type="button"><svg viewBox="0 0 20 20"><circle cx="10" cy="10" r="3.5"/><path d="M10 1.5v2m0 13v2m8.5-8.5h-2m-13 0h-2m14.51-6.01-1.42 1.42M5.41 14.59l-1.42 1.42m12.02 0-1.42-1.42M5.41 5.41 3.99 3.99"/></svg><span class="theme-label">Dark mode</span><span class="menu-state theme-state">Off</span></button><div class="account-menu-heading">Text size</div><div class="text-size-row"><button type="button" data-text-size="small">AA-</button><button type="button" data-text-size="normal">Default</button><button type="button" data-text-size="large">A+</button></div><div class="menu-divider"></div></div>`;
    identity.insertAdjacentElement('afterend', control);

    const accountMenu = control.querySelector('.account-menu');
    const settingsHeading = Array.from(accountMenu.querySelectorAll('.account-menu-heading')).find((heading) => heading.textContent.trim() === 'Settings');
    const textSizeHeading = Array.from(accountMenu.querySelectorAll('.account-menu-heading')).find((heading) => heading.textContent.trim() === 'Text size');
    const settingsButton = document.createElement('button');
    settingsButton.type = 'button';
    settingsButton.className = 'settings-open';
    settingsButton.setAttribute('aria-expanded', 'false');
    settingsButton.innerHTML = '<svg viewBox="0 0 20 20"><circle cx="10" cy="10" r="3"/><path d="M10 1.5v2m0 13v2m8.5-8.5h-2m-13 0h-2m14.51-6.01-1.42 1.42M5.41 14.59l-1.42 1.42m12.02 0-1.42-1.42M5.41 5.41 3.99 3.99"/></svg><span>Settings</span><span class="menu-state">›</span>';
    const settingsControls = document.createElement('div');
    settingsControls.className = 'settings-controls';
    settingsControls.hidden = true;
    settingsHeading.replaceWith(settingsButton);
    settingsControls.append(accountMenu.querySelector('.theme-toggle'), textSizeHeading, accountMenu.querySelector('.text-size-row'));
    settingsButton.after(settingsControls);
    settingsButton.addEventListener('click', () => {
        settingsControls.hidden = !settingsControls.hidden;
        settingsButton.setAttribute('aria-expanded', String(!settingsControls.hidden));
    });
    const trigger = control.querySelector('.account-trigger');
    const closeMenu = () => { accountMenu.hidden = true; trigger.setAttribute('aria-expanded', 'false'); };
    trigger.addEventListener('click', () => { accountMenu.hidden = !accountMenu.hidden; trigger.setAttribute('aria-expanded', String(!accountMenu.hidden)); });
    document.addEventListener('click', (event) => { if (!control.contains(event.target)) closeMenu(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });

    if (signOut) accountMenu.append(signOut);

    const profileDialog = document.getElementById('profile-dialog');
    accountMenu.querySelector('.profile-open').addEventListener('click', () => { closeMenu(); profileDialog.showModal(); });
    profileDialog.querySelectorAll('.profile-dialog-close, .profile-dialog-cancel').forEach((button) => button.addEventListener('click', () => profileDialog.close()));
    if (profileDialog.dataset.open === 'true') profileDialog.showModal();
    profileDialog.querySelector('#profile-picture')?.addEventListener('change', (event) => {
        const [file] = event.currentTarget.files;
        if (!file) return;
        const preview = profileDialog.querySelector('#profile-picture-preview');
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
        profileDialog.querySelector('#profile-picture-fallback')?.remove();
    });

    const themeButton = accountMenu.querySelector('.theme-toggle');
    const applyTheme = (theme) => {
        document.body.classList.toggle('dark-mode', theme === 'dark');
        themeButton.querySelector('.theme-label').textContent = theme === 'dark' ? 'Light mode' : 'Dark mode';
        themeButton.querySelector('.theme-state').textContent = theme === 'dark' ? 'On' : 'Off';
        try { localStorage.setItem('nap-theme', theme); } catch (error) { /* Preferences remain active for this page. */ }
    };
    let savedTheme = 'light';
    try { savedTheme = localStorage.getItem('nap-theme') || 'light'; } catch (error) { /* Use the default theme. */ }
    applyTheme(savedTheme);
    themeButton.addEventListener('click', () => applyTheme(document.body.classList.contains('dark-mode') ? 'light' : 'dark'));

    const applyTextSize = (size) => {
        document.body.classList.remove('text-size-small', 'text-size-large');
        if (size === 'small') document.body.classList.add('text-size-small');
        if (size === 'large') document.body.classList.add('text-size-large');
        accountMenu.querySelectorAll('[data-text-size]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.textSize === size)));
        try { localStorage.setItem('nap-text-size', size); } catch (error) { /* Preferences remain active for this page. */ }
    };
    let savedTextSize = 'normal';
    try { savedTextSize = localStorage.getItem('nap-text-size') || 'normal'; } catch (error) { /* Use the default size. */ }
    applyTextSize(savedTextSize);
    accountMenu.querySelectorAll('[data-text-size]').forEach((button) => button.addEventListener('click', () => applyTextSize(button.dataset.textSize)));
});
</script>
