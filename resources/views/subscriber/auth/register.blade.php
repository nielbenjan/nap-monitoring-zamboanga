<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create subscriber account · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        *{box-sizing:border-box}body{display:grid;min-height:100vh;place-items:center;margin:0;padding:22px;background:#f4f7fb;color:#14243a;font-family:Inter,system-ui,sans-serif}.card{width:min(620px,100%);padding:30px;border:1px solid #e2e9f2;border-radius:16px;background:#fff;box-shadow:0 14px 40px #16243612}.brand{font-size:18px;font-weight:750}.brand span{display:block;margin-top:4px;color:#718198;font-size:11px;font-weight:500}.mark{display:grid;width:38px;height:38px;place-items:center;margin-bottom:17px;border:1px solid #a8dfce;border-radius:11px;background:#e8faf3;color:#138d68}.card h1{margin:24px 0 7px;font-size:25px;letter-spacing:-.04em}.intro{margin:0 0 19px;color:#718198;font-size:12px;line-height:1.7}.grid{display:grid;grid-template-columns:minmax(0,1fr);gap:0}.field{display:grid;gap:7px;margin-top:14px}.field.full{grid-column:1/-1}.field label{color:#435872;font-size:11px;font-weight:650}.field input,.field select{width:100%;height:42px;padding:0 11px;border:1px solid #dce5ef;border-radius:8px;background:#fff;color:#14243a;font-size:12px}.password-wrap{position:relative}.password-wrap input{padding-right:48px}.password-toggle{position:absolute;top:50%;right:7px;display:grid;width:34px;height:34px;place-items:center;transform:translateY(-50%);border:0;border-radius:6px;background:transparent;color:#64748b;cursor:pointer}.password-toggle:hover{background:#f0f4fa;color:#2f5fbd}.password-toggle:focus-visible{outline:2px solid #3978f6;outline-offset:1px}.password-toggle svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}.error{margin:5px 0 0;color:#bd394d;font-size:10px}.notice{padding:11px;border:1px solid #f1dfb6;border-radius:8px;background:#fff9eb;color:#8a671b;font-size:11px;line-height:1.6}.button{width:100%;height:43px;margin-top:20px;border:0;border-radius:8px;background:#3978f6;color:#fff;font-size:12px;font-weight:700;cursor:pointer}.foot{margin:15px 0 0;color:#718198;font-size:11px}.foot a{color:#3978f6;font-weight:700}@media(max-width:520px){.card{padding:22px}.grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
    <style>.grid{grid-template-columns:minmax(0,1fr);gap:0}</style>
</head>
<body>
    <main class="card">
        <div class="mark">NM</div>
        <div class="brand">{{ config('app.name', 'NAP Monitoring') }}<span>Subscriber portal</span></div>
        <h1>Request internet service</h1>
        <p class="intro">Create your account, then choose an internet package from your subscriber portal. Our network team will review your service request.</p>

        @if ($errors->any())
            <p class="error" role="alert">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('subscriber.register.store') }}" data-ph-location-fields>
            @csrf
            <div class="grid">
                <div class="field"><label for="first_name">First name</label><input id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" maxlength="32" required></div>
                <div class="field"><label for="middle_name">Middle name</label><input id="middle_name" name="middle_name" value="{{ old('middle_name') }}" autocomplete="additional-name" maxlength="32"></div>
                <div class="field"><label for="last_name">Last name</label><input id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" maxlength="32" required></div>
                <div class="field">
                    <label for="name_suffix">Name suffix</label>
                    <select id="name_suffix" name="name_suffix"><option value="">No suffix</option>@foreach (config('name_suffixes') as $suffix => $label)<option value="{{ $suffix }}" @selected(old('name_suffix') === $suffix)>{{ $label }}</option>@endforeach</select>
                </div>
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>
                <div class="field">
                    <label for="phone">Phone number</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" inputmode="numeric" pattern="[0-9]*" maxlength="11" onbeforeinput="if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()" onkeydown="if (event.key.length === 1 && !/[0-9]/.test(event.key) && !event.ctrlKey && !event.metaKey) event.preventDefault()" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11)" required>
                </div>
                <div class="field"><label for="region">Region</label><select id="region" name="region" data-ph-region required><option value="">Select a region</option>@foreach (array_keys(config('ph_locations')) as $region)<option value="{{ $region }}" @selected(old('region') === $region)>{{ $region }}</option>@endforeach</select></div>
                <div class="field"><label for="province">Province</label><select id="province" name="province" data-ph-province data-selected-province="{{ old('province') }}" required><option value="">Select a region first</option></select></div>
                <div class="field full"><label for="address">Street / local address</label><input id="address" name="address" value="{{ old('address') }}" autocomplete="street-address" required></div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="password">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <small>{{ $passwordPolicyDescription }}</small>
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <div class="password-wrap">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="password_confirmation">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <p class="notice">Your request starts as pending. The network team must confirm coverage and activate the service before it is connected.</p>
            <x-turnstile action="subscriber_register" />
            <button class="button" type="submit">Create account and request service</button>
        </form>
        <p class="foot">Already registered? <a href="{{ route('subscriber.login') }}">Sign in</a></p>
    </main>

    @include('components.philippine-location-script')
    <script>
        document.querySelectorAll('.password-toggle').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.getAttribute('aria-controls'));
                const shouldShowPassword = input.type === 'password';

                input.type = shouldShowPassword ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(shouldShowPassword));
                button.setAttribute('aria-label', shouldShowPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>
</html>
