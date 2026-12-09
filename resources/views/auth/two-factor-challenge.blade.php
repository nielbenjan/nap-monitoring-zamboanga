<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify sign-in · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        *{box-sizing:border-box}body{display:grid;min-height:100vh;place-items:center;margin:0;padding:20px;background:#f4f7fb;color:#14243a;font-family:Inter,system-ui,sans-serif}.card{width:min(430px,100%);padding:30px;border:1px solid #e2e9f2;border-radius:16px;background:#fff;box-shadow:0 14px 40px #16243612}.mark{display:grid;width:38px;height:38px;place-items:center;margin-bottom:17px;border:1px solid #a8dfce;border-radius:11px;background:#e8faf3;color:#138d68;font-weight:800}.card h1{margin:8px 0;font-size:25px;letter-spacing:-.04em}.intro{margin:0 0 20px;color:#718198;font-size:12px;line-height:1.7}.field{display:grid;gap:7px}.field label{color:#435872;font-size:11px;font-weight:650}.field input{height:44px;padding:0 12px;border:1px solid #dce5ef;border-radius:8px;font-size:18px;letter-spacing:.22em;text-align:center}.button{width:100%;height:43px;margin-top:16px;border:0;border-radius:8px;background:#3978f6;color:#fff;font-size:12px;font-weight:700;cursor:pointer}.error{padding:10px;border:1px solid #ffd0d6;border-radius:8px;background:#fff4f5;color:#ae3348;font-size:11px}.foot{margin:16px 0 0;color:#718198;font-size:11px;text-align:center}.foot a{color:#3978f6;font-weight:700;text-decoration:none}
    </style>
</head>
<body>
    <main class="card">
        <div class="mark">NM</div>
        <h1>Verify it’s you</h1>
        <p class="intro">Enter the 6-digit code from your authenticator app for {{ $user->email }}.</p>
        @if ($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('two-factor.challenge.verify') }}">
            @csrf
            <div class="field"><label for="code">Authenticator code</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus></div>
            <button class="button" type="submit">Verify and sign in</button>
        </form>
        <p class="foot"><x-history-back-link>Cancel sign-in</x-history-back-link></p>
    </main>
</body>
</html>
