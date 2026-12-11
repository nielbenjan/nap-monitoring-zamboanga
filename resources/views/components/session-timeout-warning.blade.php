@auth
    @php
        $timeoutPortal = match (auth()->user()->role) {
            'ADMIN' => 'admin',
            'SUBSCRIBER' => 'subscriber',
            default => 'staff',
        };
        $timeoutRouteUrl = app(\App\Services\ApplicationRouteUrl::class);
    @endphp
    <div
        class="session-timeout-warning"
        data-session-timeout-warning
        data-timeout-seconds="{{ (int) config('session.lifetime') * 60 }}"
        data-warning-seconds="60"
        data-activity-url="{{ $timeoutRouteUrl->to(request(), 'session.activity', ['portal' => $timeoutPortal]) }}"
        data-expired-url="{{ $timeoutRouteUrl->to(request(), 'session.expired', ['portal' => $timeoutPortal]) }}"
        data-csrf-token="{{ csrf_token() }}"
    >
        <div class="session-timeout-warning__backdrop" data-timeout-dialog hidden>
            <section class="session-timeout-warning__dialog" role="alertdialog" aria-modal="true" aria-labelledby="session-timeout-title" aria-describedby="session-timeout-message">
                <span class="session-timeout-warning__icon" aria-hidden="true">!</span>
                <div class="session-timeout-warning__copy">
                    <h2 id="session-timeout-title">Your session is about to expire</h2>
                    <p id="session-timeout-message">For your security, you will be signed out in <strong data-timeout-countdown>60 seconds</strong> due to inactivity. Save any changes you are making.</p>
                </div>
                <div class="session-timeout-warning__actions">
                    <button type="button" class="session-timeout-warning__stay" data-timeout-stay>Stay signed in</button>
                </div>
            </section>
        </div>
    </div>
    <style>
        .session-timeout-warning__backdrop{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;padding:1rem;background:rgb(15 23 42 / 40%);backdrop-filter:blur(3px)}
        .session-timeout-warning__backdrop[hidden]{display:none}
        .session-timeout-warning__dialog{display:grid;width:min(100%,34rem);grid-template-columns:auto minmax(0,1fr);align-items:start;gap:1rem;padding:1.4rem;border:1px solid #fedf89;border-radius:1rem;background:#fff;color:#14243a;box-shadow:0 24px 70px rgb(15 23 42 / 24%)}
        .session-timeout-warning__icon{display:grid;width:2.4rem;height:2.4rem;place-items:center;border-radius:50%;background:#fff1c2;color:#a15c00;font-size:1.25rem;font-weight:800}
        .session-timeout-warning__copy h2{margin:0;font-size:1rem;font-weight:750}
        .session-timeout-warning__copy p{margin:.45rem 0 0;color:#58677b;font-size:.88rem;line-height:1.55}
        .session-timeout-warning__copy strong{color:#a15c00;font-variant-numeric:tabular-nums}
        .session-timeout-warning__actions{display:flex;grid-column:2;justify-content:flex-end;gap:.6rem;margin-top:.25rem}
        .session-timeout-warning__actions button{min-height:2.4rem;padding:.5rem .9rem;border:1px solid #d7e0ec;border-radius:.65rem;background:#fff;color:#40556e;font:inherit;font-size:.82rem;font-weight:650;cursor:pointer}
        .session-timeout-warning__actions .session-timeout-warning__stay{border-color:#2563eb;background:#2563eb;color:#fff}
        .session-timeout-warning__actions button:hover{filter:brightness(.96)}
        .session-timeout-warning__actions form{margin:0}
        .dark .session-timeout-warning__dialog{border-color:#795d2b;background:#182332;color:#e7edf6}
        .dark .session-timeout-warning__copy p{color:#a8b5c5}
        @media(max-width:520px){.session-timeout-warning__dialog{gap:.75rem;padding:1rem}.session-timeout-warning__actions{grid-column:1/-1}.session-timeout-warning__actions button{padding-inline:.7rem}}
    </style>
    <script>
        (() => {
            const root = document.querySelector('[data-session-timeout-warning]');
            if (!root || root.dataset.initialized === 'true') return;
            root.dataset.initialized = 'true';

            const timeoutSeconds = Number(root.dataset.timeoutSeconds) || 7200;
            const warningSeconds = Math.min(Number(root.dataset.warningSeconds) || 60, timeoutSeconds - 1);
            const dialog = root.querySelector('[data-timeout-dialog]');
            const countdown = root.querySelector('[data-timeout-countdown]');
            const stayButton = root.querySelector('[data-timeout-stay]');
            let lastActivity = Date.now();
            let lastHeartbeat = 0;
            let heartbeatPending = false;
            let expired = false;

            const expireSession = (loginUrl = null) => {
                if (expired) return;
                expired = true;
                dialog.hidden = false;
                root.querySelector('#session-timeout-title').textContent = 'Your session has expired';
                root.querySelector('#session-timeout-message').textContent = 'You are being signed out. Sign in again to continue.';
                countdown.textContent = '';
                stayButton.disabled = true;
                window.setTimeout(() => {
                    window.location.assign(loginUrl || root.dataset.expiredUrl);
                }, 1200);
            };

            const heartbeat = async () => {
                const now = Date.now();
                if (heartbeatPending || now - lastHeartbeat < 15000) return;

                lastHeartbeat = now;
                heartbeatPending = true;

                try {
                    const response = await fetch(root.dataset.activityUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': root.dataset.csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (response.redirected || response.status === 401 || response.status === 419) {
                        expireSession(response.redirected ? response.url : root.dataset.expiredUrl);
                    }
                } catch (error) {
                    // Keep the local warning active if the connection is temporarily unavailable.
                } finally {
                    heartbeatPending = false;
                }
            };

            const markActivity = () => {
                if (expired) return;
                lastActivity = Date.now();
                dialog.hidden = true;
                heartbeat();
            };

            const updateCountdown = () => {
                if (expired) return;
                const remaining = timeoutSeconds - Math.floor((Date.now() - lastActivity) / 1000);

                if (remaining <= 0) {
                    expireSession();
                    return;
                }

                if (remaining <= warningSeconds) {
                    dialog.hidden = false;
                    countdown.textContent = `${remaining} ${remaining === 1 ? 'second' : 'seconds'}`;
                }
            };

            ['pointerdown', 'keydown', 'touchstart', 'wheel'].forEach((eventName) => {
                document.addEventListener(eventName, markActivity, { passive: true });
            });
            stayButton.addEventListener('click', markActivity);
            document.addEventListener('visibilitychange', updateCountdown);
            window.setInterval(updateCountdown, 1000);
        })();
    </script>
@endauth
