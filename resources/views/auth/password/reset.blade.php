<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Choose a new password · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        *{box-sizing:border-box}body{display:grid;min-height:100vh;place-items:center;margin:0;padding:20px;background:#f4f7fb;color:#14243a;font-family:Inter,system-ui,sans-serif}.card{width:min(440px,100%);padding:30px;border:1px solid #e2e9f2;border-radius:16px;background:#fff;box-shadow:0 14px 40px #16243612}.mark{display:grid;width:38px;height:38px;place-items:center;margin-bottom:17px;border:1px solid #a8dfce;border-radius:11px;background:#e8faf3;color:#138d68;font-weight:800}.brand{font-size:17px;font-weight:750}.brand small{display:block;margin-top:4px;color:#718198;font-size:11px;font-weight:500}.card h1{margin:24px 0 7px;font-size:25px;letter-spacing:-.04em}.intro{margin:0 0 20px;color:#718198;font-size:12px;line-height:1.7}.field{display:grid;gap:7px;margin-top:15px}.field label{color:#435872;font-size:11px;font-weight:650}.field input{height:42px;padding:0 11px;border:1px solid #dce5ef;border-radius:8px;font:inherit;font-size:12px}.button{width:100%;height:42px;margin-top:18px;border:0;border-radius:8px;background:#3978f6;color:#fff;font-size:12px;font-weight:700;cursor:pointer}.error{padding:10px;border:1px solid #ffd0d6;border-radius:8px;background:#fff4f5;color:#ae3348;font-size:11px}.foot{margin:16px 0 0;color:#718198;font-size:11px;text-align:center}.foot a{color:#3978f6;font-weight:700;text-decoration:none}
    </style>
</head>
<body>
    <main class="card">
        <div class="mark">NM</div>
        <div class="brand">{{ config('app.name', 'NAP Monitoring') }}<small>Secure account recovery</small></div>
        <h1>Choose a new password</h1>
        <p class="intro">{{ $passwordPolicyDescription }} This reset link expires after 60 minutes.</p>
        @if ($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus></div>
            <div class="field"><label for="password">New password</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required><small>{{ $passwordPolicyDescription }}</small></div>
            <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></div>
            <button class="button" type="submit">Reset password</button>
        </form>
        <p class="foot"><x-history-back-link>Back</x-history-back-link></p>
    </main>
</body>
</html>
