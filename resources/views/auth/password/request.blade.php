<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        *{box-sizing:border-box}body{display:grid;min-height:100vh;place-items:center;margin:0;padding:20px;background:#f4f7fb;color:#14243a;font-family:Inter,system-ui,sans-serif}.card{width:min(440px,100%);padding:30px;border:1px solid #e2e9f2;border-radius:16px;background:#fff;box-shadow:0 14px 40px #16243612}.back-row{margin-bottom:20px}.back-button{display:inline-flex;align-items:center;gap:7px;padding:7px 11px;border:1px solid #dce5ef;border-radius:8px;background:#fff;color:#40536b;font-size:12px;font-weight:650;text-decoration:none;transition:background-color .15s ease,border-color .15s ease}.back-button:hover{border-color:#b8c9e1;background:#f5f8fd}.back-button:focus-visible{outline:3px solid rgb(57 120 246 / 28%);outline-offset:2px}.mark{display:grid;width:38px;height:38px;place-items:center;margin-bottom:17px;border:1px solid #a8dfce;border-radius:11px;background:#e8faf3;color:#138d68;font-weight:800}.brand{font-size:17px;font-weight:750}.brand small{display:block;margin-top:4px;color:#718198;font-size:11px;font-weight:500}.card h1{margin:24px 0 7px;font-size:25px;letter-spacing:-.04em}.intro{margin:0 0 20px;color:#718198;font-size:12px;line-height:1.7}.field{display:grid;gap:7px;margin-top:15px}.field label{color:#435872;font-size:11px;font-weight:650}.field input{height:42px;padding:0 11px;border:1px solid #dce5ef;border-radius:8px;font:inherit;font-size:12px}.button{width:100%;height:42px;margin-top:18px;border:0;border-radius:8px;background:#3978f6;color:#fff;font-size:12px;font-weight:700;cursor:pointer}.status,.error{padding:10px;border-radius:8px;font-size:11px;line-height:1.6}.status{border:1px solid #bde8d6;background:#effbf5;color:#117a59}.error{border:1px solid #ffd0d6;background:#fff4f5;color:#ae3348}.foot{margin:16px 0 0;color:#718198;font-size:11px;text-align:left}.foot a{color:#3978f6;font-weight:700;text-decoration:underline}
    </style>
</head>
<body>
    <main class="card">
        <div class="back-row"><a class="back-button" href="{{ $signInUrl }}"><span aria-hidden="true">&#8592;</span> Back</a></div>
        <div class="mark">NM</div>
        <div class="brand">{{ config('app.name', 'NAP Monitoring') }}<small>Secure account recovery</small></div>
        <h1>Forgot your password?</h1>
        @if ($portal === 'unified')
            <p class="intro">Enter the email address on your account. Subscriber reset links are emailed, while staff account requests are reviewed by an administrator.</p>
        @elseif ($portal === 'subscriber')
            <p class="intro">Enter the email address on your subscriber account. If it matches your account, we will email you a secure reset link that expires after 60 minutes.</p>
        @else
            <p class="intro">Enter the email address on your account. An administrator will review the request. If approved, you will receive a secure reset link that expires after 60 minutes.</p>
        @endif
        @if (session('status'))<p class="status" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="hidden" name="portal" value="{{ $portal }}">
            <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus></div>
            <x-turnstile action="password_reset_request" />
            <button class="button" type="submit">Request password reset</button>
        </form>
        @if ($signUpUrl)
            <p class="foot">New subscriber? <a href="{{ $signUpUrl }}">Create an account</a></p>
        @endif
        
    </main>
</body>
</html>
