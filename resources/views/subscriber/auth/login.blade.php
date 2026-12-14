<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subscriber sign in · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f7f8fa; color: #111827; font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        @include('components.login-page-styles')
    </style>
</head>
<body>
    <div class="nap-staff-login">
        <header class="nap-staff-login__header">
            <a class="nap-staff-login__brand" href="{{ route('landing') }}" aria-label="NAP Monitoring System homepage">
                <img class="nap-staff-login__logo nap-staff-login__logo--light" src="{{ asset('images/parasat-logo-black.png') }}" alt="Parasat HD">
                <img class="nap-staff-login__logo nap-staff-login__logo--dark" src="{{ asset('images/parasat-logo-white.png') }}" alt="">
                <span class="nap-staff-login__divider" aria-hidden="true"></span>
                <span class="nap-staff-login__brand-name">NAP Monitoring System</span>
            </a>
            <div class="nap-staff-login__header-meta"><span></span> Subscriber Access</div>
            <x-history-back-link :fallback="route('landing')" class="nap-staff-login__home-link">Back to previous page <span aria-hidden="true">←</span></x-history-back-link>
        </header>

        <main class="nap-staff-login__main">
            <section class="nap-staff-login__intro">
                <div class="nap-staff-login__eyebrow"><span></span> Subscriber Services - Zamboanga</div>
                <h1>Your connection,<br><span>all in one place.</span></h1>
                <p>Sign in to review your internet service, account details, and available packages.</p>
                <div class="nap-staff-login__capabilities" aria-label="Subscriber portal capabilities">
                    <span><i>01</i> Service Overview</span>
                    <span><i>02</i> Internet Packages</span>
                    <span><i>03</i> Account Settings</span>
                </div>
            </section>

            <section class="nap-staff-login__panel" aria-label="Subscriber sign in">
                <div class="nap-staff-login__panel-heading">
                    <div class="nap-staff-login__panel-kicker">Secure Workspace - Subscriber</div>
                    <h2>Welcome back</h2>
                    <p>Sign in to view your service details and available internet packages.</p>
                    @if (session('status') || request()->query('session') === 'expired')
                        <p role="status" class="nap-staff-login__notice">{{ session('status', 'Your session timed out. Please sign in again to continue.') }}</p>
                    @endif
                    @if (session('support_status'))
                        <p role="status" class="nap-staff-login__notice">{{ session('support_status') }}</p>
                    @endif
                    @if ($errors->any())
                        <p role="alert" class="nap-staff-login__error" @if (str_starts_with($errors->first(), 'Too many login attempts. Try again in ')) data-login-lock-message @endif>{{ $errors->first() }}</p>
                    @endif
                </div>

                <form class="nap-staff-login__form" method="POST" action="{{ route('subscriber.login.store') }}">
                    @csrf
                    <div class="nap-staff-login__field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>
                    <div class="nap-staff-login__field">
                        <label for="password">Password</label>
                        <div class="nap-staff-login__password">
                            <input id="password" name="password" type="password" autocomplete="current-password" required>
                            <button class="nap-staff-login__password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="password">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <label class="nap-staff-login__remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
                    @if ($captchaPrompt)
                        <div class="nap-captcha-field">
                            <label for="captcha_answer">Numeric check: {{ $captchaPrompt }}</label>
                            <input id="captcha_answer" name="captcha_answer" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="2" onbeforeinput="if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2)" autocomplete="off" required>
                        </div>
                        @error('captcha_answer')<span class="nap-staff-login__field-error">{{ $message }}</span>@enderror
                    @endif
                    <x-turnstile action="subscriber_login" />
                    <a class="nap-staff-login__text-link" href="{{ route('password.request', ['portal' => 'subscriber']) }}">Forgot password?</a>
                    <button class="nap-staff-login__submit" type="submit">Sign in</button>
                    <p class="nap-staff-login__notice">New here? <a href="{{ route('subscriber.register') }}">Create a subscriber account</a></p>
                </form>
                <details class="subscriber-support">
                    <summary>Contact administrator or support staff</summary>
                    <p>If your account is suspended or you need help with your service, send a message to the team. This does not change your account status.</p>
                    <form method="POST" action="{{ route('subscriber.support.store') }}">
                        @csrf
                        <div class="nap-staff-login__field">
                            <label for="support-name">Your name</label>
                            <input id="support-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                        </div>
                        <div class="nap-staff-login__field">
                            <label for="support-email">Email address</label>
                            <input id="support-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                        </div>
                        <div class="nap-staff-login__field">
                            <label for="support-account-number">Account number <span>(optional)</span></label>
                            <input id="support-account-number" name="account_no" type="text" value="{{ old('account_no') }}" maxlength="32">
                        </div>
                        <div class="nap-staff-login__field">
                            <label for="support-message">How can we help?</label>
                            <textarea id="support-message" name="message" rows="4" minlength="10" maxlength="2000" required>{{ old('message') }}</textarea>
                        </div>
                        <x-turnstile action="subscriber_support" />
                        @error('turnstile')<span class="nap-staff-login__field-error">{{ $message }}</span>@enderror
                        @error('support')<span class="nap-staff-login__field-error">{{ $message }}</span>@enderror
                        <button class="nap-staff-login__submit" type="submit">Send message</button>
                    </form>
                </details>
            </section>
        </main>

        <x-login-countdown />

        <footer class="nap-staff-login__footer">
            <span>Parasat Cable TV, Inc.</span>
            <span>NAP Monitoring System <i>·</i> Zamboanga City, Philippines</span>
        </footer>
    </div>

    <script>
        document.querySelectorAll('.nap-staff-login__password-toggle').forEach((button) => {
            button.addEventListener('click', () => {
                const password = document.getElementById(button.getAttribute('aria-controls'));
                const isVisible = password.type === 'text';
                password.type = isVisible ? 'password' : 'text';
                button.setAttribute('aria-pressed', String(!isVisible));
                button.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
            });
        });
    </script>
    <style>
        .subscriber-support { margin-top: 1.25rem; border-top: 1px solid #dbe3ee; padding-top: 1rem; }
        .subscriber-support summary { color: #2563eb; cursor: pointer; font-weight: 600; }
        .subscriber-support p { color: #64748b; font-size: .875rem; line-height: 1.5; }
        .subscriber-support form { display: grid; gap: .75rem; }
        .subscriber-support textarea { width: 100%; resize: vertical; border: 1px solid #cbd5e1; border-radius: .5rem; padding: .75rem; font: inherit; }
        .subscriber-support label span { color: #64748b; font-weight: 400; }
        @media (prefers-color-scheme: dark) {
            .subscriber-support { border-color: #334155; }
            .subscriber-support textarea { background: #111827; border-color: #475569; color: #f8fafc; }
            .subscriber-support p, .subscriber-support label span { color: #94a3b8; }
        }
    </style>
</body>
</html>
