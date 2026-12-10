<div class="nap-staff-login">
    @php($isAdminPanel = filament()->getCurrentPanel()?->getId() === 'admin')
    <header class="nap-staff-login__header">
        <a class="nap-staff-login__brand" href="{{ route('landing') }}" aria-label="NAP Monitoring System homepage">
            <img class="nap-staff-login__logo nap-staff-login__logo--light" src="{{ asset('images/parasat-logo-black.png') }}" alt="Parasat HD">
            <img class="nap-staff-login__logo nap-staff-login__logo--dark" src="{{ asset('images/parasat-logo-white.png') }}" alt="">
            <span class="nap-staff-login__divider" aria-hidden="true"></span>
            <span class="nap-staff-login__brand-name">NAP Monitoring System</span>
        </a>
        <div class="nap-staff-login__header-meta"><span></span> {{ $isAdminPanel ? 'Admin' : 'Staff' }} Access</div>
        <x-history-back-link :fallback="route('landing')" class="nap-staff-login__home-link">Back to previous page <span aria-hidden="true">←</span></x-history-back-link>
    </header>

    <main class="nap-staff-login__main">
        <section class="nap-staff-login__intro">
            <div class="nap-staff-login__eyebrow"><span></span> Network Operations - Zamboanga</div>
            <h1>Keep every network<br><span>connection in view.</span></h1>
            <p>Sign in to manage network equipment, access points, subscriber services, and operational records.</p>
            <div class="nap-staff-login__capabilities" aria-label="Staff workspace capabilities">
                <span><i>01</i> Network Inventory</span>
                <span><i>02</i> Coverage Map</span>
                <span><i>03</i> Subscriber Operations</span>
            </div>
        </section>

        <section class="nap-staff-login__panel" aria-label="Staff Sign In">
            <div class="nap-staff-login__panel-heading">
                <div class="nap-staff-login__panel-kicker">Secure Workspace - {{ $isAdminPanel ? 'Admin' : 'Staff' }}</div>
                <h2>{{ $this->getHeading() }}</h2>
                <p>Enter your staff account details to continue.</p>
                @if (session('status') || request()->query('session') === 'expired')
                    <p role="status" class="mt-3 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-800">{{ session('status', 'Your session timed out. Please sign in again to continue.') }}</p>
                @endif
            </div>

            <div class="nap-staff-login__form">
                <x-turnstile action="staff_login" />
                {{ $this->content }}
                <a class="mt-4 inline-flex text-sm font-medium text-primary-600 hover:text-primary-700" href="{{ route('password.request', ['portal' => 'staff']) }}">Forgot password?</a>
            </div>
        </section>
    </main>

    <x-login-countdown />

    <footer class="nap-staff-login__footer">
        <span>Parasat Cable TV, Inc.</span>
        <span>NAP Monitoring System <i>·</i> Zamboanga City, Philippines</span>
    </footer>
</div>

@script
<script>
    window.staffTurnstileVerified = (token) => {
        const componentRoot = document.querySelector('[wire\\:id]');
        const componentId = componentRoot?.getAttribute('wire:id');
        const component = componentId ? window.Livewire?.find(componentId) : null;
        component?.set('turnstileToken', token);
    };

    window.staffTurnstileExpired = () => {
        const componentRoot = document.querySelector('[wire\\:id]');
        const componentId = componentRoot?.getAttribute('wire:id');
        const component = componentId ? window.Livewire?.find(componentId) : null;
        component?.set('turnstileToken', null);
    };

</script>
@endscript
