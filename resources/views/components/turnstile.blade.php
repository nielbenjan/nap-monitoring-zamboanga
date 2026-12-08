@props(['action'])

@if (config('services.turnstile.enabled'))
    @if (filled(config('services.turnstile.site_key')))
        <div class="turnstile-widget" style="margin: 15px 0;">
            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-action="{{ $action }}" data-theme="auto" @if ($action === 'staff_login') data-callback="staffTurnstileVerified" data-expired-callback="staffTurnstileExpired" data-error-callback="staffTurnstileExpired" @endif></div>
        </div>
        @once
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endonce
    @else
        <p role="alert">Security verification is not configured. Please contact the administrator.</p>
    @endif
@endif
