<script>
    (() => {
        let lockoutDeadline = null;
        let hadLockoutMessage = false;

        const updateLoginLockCountdown = () => {
            const messages = [
                ...document.querySelectorAll('[data-login-lock-message]'),
                ...document.querySelectorAll('.fi-fo-field-wrp-error-message'),
            ];
            const matchingMessages = messages.filter((message) => /Too many login attempts\. Try again in \d+ seconds?\./.test(message.textContent));

            if (matchingMessages.length === 0) {
                if (hadLockoutMessage) {
                    lockoutDeadline = null;
                    hadLockoutMessage = false;
                }

                return;
            }

            hadLockoutMessage = true;

            if (lockoutDeadline === null) {
                const initialSeconds = Number(matchingMessages[0].textContent.match(/Try again in (\d+) seconds?\./)?.[1] ?? 0);
                lockoutDeadline = Date.now() + (initialSeconds * 1000);
            }

            const remainingSeconds = Math.max(0, Math.ceil((lockoutDeadline - Date.now()) / 1000));

            matchingMessages.forEach((message) => {
                const updatedMessage = remainingSeconds > 0
                    ? `Too many login attempts. Try again in ${remainingSeconds} second${remainingSeconds === 1 ? '' : 's'}.`
                    : 'You can try signing in again.';

                if (message.textContent !== updatedMessage) {
                    message.textContent = updatedMessage;
                }
            });
        };

        updateLoginLockCountdown();
        window.setInterval(updateLoginLockCountdown, 1000);

        new MutationObserver(updateLoginLockCountdown).observe(document.body, {
            childList: true,
            characterData: true,
            subtree: true,
        });
    })();
</script>
