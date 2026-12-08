<div class="nap-staff-login nap-staff-login--entering">
    <header class="nap-staff-login__header">
        <a class="nap-staff-login__brand" href="{{ route('landing') }}" aria-label="NAP Monitoring System homepage">
            <img class="nap-staff-login__logo nap-staff-login__logo--light" src="{{ asset('images/parasat-logo-black.png') }}" alt="Parasat HD">
            <img class="nap-staff-login__logo nap-staff-login__logo--dark" src="{{ asset('images/parasat-logo-white.png') }}" alt="">
            <span class="nap-staff-login__divider" aria-hidden="true"></span>
            <span class="nap-staff-login__brand-name">NAP Monitoring System</span>
        </a>
        <div class="nap-staff-login__header-meta"><span></span> Staff Access</div>
        <a class="nap-staff-login__home-link" href="{{ route('landing') }}">Back to Homepage <span aria-hidden="true">↗</span></a>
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
                <div class="nap-staff-login__panel-kicker">Secure Workspace - Staff</div>
                <h2>{{ $this->getHeading() }}</h2>
                <p>Enter your staff account details to continue.</p>
            </div>

            <div class="nap-staff-login__form">
                <x-turnstile action="staff_login" />
                {{ $this->content }}
            </div>
        </section>
    </main>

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

    (() => {
        const page = document.querySelector('.nap-staff-login');
        if (page) window.requestAnimationFrame(() => window.requestAnimationFrame(() => page.classList.remove('nap-staff-login--entering')));
    })();
</script>
@endscript
