<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Initial setup · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { display: grid; min-height: 100vh; place-items: center; margin: 0; padding: 24px; background: #f3f6fa; color: #172536; font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        .auth-card { width: min(460px,100%); padding: 30px; border: 1px solid #e3e9f0; border-radius: 16px; background: #fff; box-shadow: 0 14px 40px rgb(22 36 54 / 8%); }
        .brand { margin-bottom: 28px; color: #172536; font-size: 19px; font-weight: 750; letter-spacing: -.04em; }
        .brand span { display: block; margin-top: 4px; color: #8492a3; font-size: 11px; font-weight: 500; letter-spacing: 0; }
        h1 { margin: 0; font-size: 23px; letter-spacing: -.04em; }
        .intro { margin: 7px 0 22px; color: #8290a1; font-size: 12px; line-height: 1.6; }
        .field { display: grid; gap: 7px; margin-top: 15px; }
        label { color: #4d5f75; font-size: 11px; font-weight: 650; }
        input, select { width: 100%; height: 42px; padding: 0 11px; border: 1px solid #dce4ed; border-radius: 8px; background: #fff; color: #26384e; font: inherit; font-size: 12px; }
        input:focus { border-color: #6797f2; outline: 3px solid #3978f61c; }
        .password-input { position: relative; }
        .password-input input { padding-right: 46px; }
        .password-toggle { position: absolute; top: 50%; right: 7px; display: grid; width: 32px; height: 32px; place-items: center; transform: translateY(-50%); border: 0; border-radius: 6px; background: transparent; color: #64748b; cursor: pointer; }
        .password-toggle:hover { background: #f0f4fa; color: #2f5fbd; }
        .password-toggle:focus-visible { outline: 2px solid #3978f6; outline-offset: 1px; }
        .password-toggle svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .submit { width: 100%; height: 42px; margin-top: 20px; border: 0; border-radius: 8px; background: #3978f6; color: #fff; font: inherit; font-size: 12px; font-weight: 700; cursor: pointer; }
        .error { margin-top: 5px; color: #c33f50; font-size: 10px; }
        .notice { margin: 17px 0 0; color: #77879a; font-size: 10px; line-height: 1.6; }
    </style>
</head>
<body>
<main class="auth-card">
    <div class="brand">NAP Monitoring<span>Network operations</span></div>
    <h1>Set up your administrator account</h1>
    <p class="intro">This database has no user accounts yet. Create the first administrator to secure the dashboard.</p>
    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="{{ route('setup.store') }}">
        @csrf
        <div class="field"><label for="first_name">First name</label><input id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required maxlength="80" autofocus></div>
        <div class="field"><label for="middle_name">Middle name</label><input id="middle_name" name="middle_name" value="{{ old('middle_name') }}" autocomplete="additional-name" maxlength="80"></div>
        <div class="field"><label for="last_name">Last name</label><input id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required maxlength="80"></div>
        <div class="field"><label for="name_suffix">Name suffix</label><select id="name_suffix" name="name_suffix"><option value="">No suffix</option>@foreach (config('name_suffixes') as $suffix => $label)<option value="{{ $suffix }}" @selected(old('name_suffix') === $suffix)>{{ $label }}</option>@endforeach</select></div>
        <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255"></div>
        <div class="field"><label for="password">Password</label><div class="password-input"><input id="password" name="password" type="password" autocomplete="new-password" required minlength="8"><button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="password"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button></div><small>{{ $passwordPolicyDescription }}</small></div>
        <div class="field"><label for="password_confirmation">Confirm password</label><div class="password-input"><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8"><button class="password-toggle" type="button" aria-label="Show confirmation password" aria-pressed="false" aria-controls="password_confirmation"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
        <x-turnstile action="initial_setup" /><button class="submit" type="submit">Create administrator</button>
    </form>
    <p class="notice">The first account receives the ADMIN role. Setup closes after it is created.</p>
</main>
<script>
    document.querySelectorAll('.password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const password = document.getElementById(button.getAttribute('aria-controls'));
            const isVisible = password.type === 'text';
            password.type = isVisible ? 'password' : 'text';
            button.setAttribute('aria-pressed', String(!isVisible));
            button.setAttribute('aria-label', `${isVisible ? 'Show' : 'Hide'} ${password.id === 'password_confirmation' ? 'confirmation password' : 'password'}`);
        });
    });
</script>
</body>
</html>
