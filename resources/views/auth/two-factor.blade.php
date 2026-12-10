<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Two-factor authentication · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        *{box-sizing:border-box}body{display:grid;min-height:100vh;place-items:center;margin:0;padding:20px;background:#f4f7fb;color:#14243a;font-family:Inter,system-ui,sans-serif}.card{width:min(560px,100%);padding:30px;border:1px solid #e2e9f2;border-radius:16px;background:#fff;box-shadow:0 14px 40px #16243612}.eyebrow{color:#3978f6;font-size:11px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.card h1{margin:8px 0;font-size:25px;letter-spacing:-.04em}.intro{margin:0 0 22px;color:#718198;font-size:13px;line-height:1.7}.notice{margin:0 0 16px;padding:11px;border:1px solid #bde8d6;border-radius:8px;background:#effbf5;color:#117a59;font-size:12px}.error{margin:0 0 16px;padding:10px;border:1px solid #ffd0d6;border-radius:8px;background:#fff4f5;color:#ae3348;font-size:12px}.qr{display:block;width:220px;height:220px;margin:0 auto 14px}.secret{overflow-wrap:anywhere;padding:12px;border:1px solid #dce5ef;border-radius:8px;background:#f8fafc;font-family:ui-monospace,monospace;font-size:13px;text-align:center}.field{display:grid;gap:7px;margin-top:15px}.field label{color:#435872;font-size:12px;font-weight:650}.field input{height:44px;width:100%;padding:0 12px;border:1px solid #dce5ef;border-radius:8px;font:inherit;letter-spacing:.12em}.actions{display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;margin-top:20px}.button{min-height:42px;padding:0 15px;border:1px solid #dce5ef;border-radius:8px;background:#fff;color:#40536b;font:inherit;font-size:12px;font-weight:700;text-decoration:none;cursor:pointer}.button.primary{border-color:#3978f6;background:#3978f6;color:white}.button.danger{border-color:#ffd0d6;color:#ae3348}.divider{margin:24px 0;border:0;border-top:1px solid #e7edf4}.center{text-align:center}.back{display:inline-block;margin-top:18px;color:#3978f6;font-size:12px;font-weight:650;text-decoration:none}
    </style>
</head>
<body>
    <main class="card">
        <div class="eyebrow">Account security</div>
        <h1>Two-factor authentication</h1>
        <p class="intro">Use an authenticator app such as Google Authenticator, Microsoft Authenticator, or 1Password to add a one-time code to sign-in.</p>

        @if (session('success'))<p class="notice" role="status">{{ session('success') }}</p>@endif
        @if ($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif

        @if ($isEnabled)
            <p class="notice">Two-factor authentication is enabled for this account.</p>
            <form method="POST" action="{{ route('two-factor.disable') }}">
                @csrf
                @method('DELETE')
                <div class="field"><label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div>
                <div class="field"><label for="code">Authenticator code</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required></div>
                <div class="actions"><x-history-back-link class="button">Back</x-history-back-link><button class="button danger" type="submit">Disable 2FA</button></div>
            </form>
        @elseif ($qrCode)
            <div class="center">
                <img class="qr" src="{{ $qrCode }}" alt="Authenticator app setup QR code">
                <p class="intro">If you cannot scan the QR code, enter this setup key manually:</p>
                <div class="secret">{{ $secret }}</div>
            </div>
            <form method="POST" action="{{ route('two-factor.confirm') }}">
                @csrf
                <div class="field"><label for="code">Enter the 6-digit code from your app</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus></div>
                <div class="actions"><button class="button" type="submit" formaction="{{ route('two-factor.cancel-setup') }}" formmethod="POST" formnovalidate>Cancel</button><button class="button primary" type="submit">Verify and enable</button></div>
            </form>
        @elseif ($canEnable)
            <p class="intro">After setup, sign-ins from any device will require a current code from your authenticator app.</p>
            <form method="POST" action="{{ route('two-factor.setup') }}">
                @csrf
                <div class="actions"><x-history-back-link class="button">Back</x-history-back-link><button class="button primary" type="submit">Set up authenticator</button></div>
            </form>
        @else
            <p class="intro">Two-factor enrollment is currently disabled by your administrator.</p>
            <div class="actions"><x-history-back-link class="button">Back</x-history-back-link></div>
        @endif
    </main>
</body>
</html>
