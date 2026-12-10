@props(['fallback' => route('landing')])

<a href="{{ $fallback }}" data-history-back data-history-fallback="{{ $fallback }}" {{ $attributes }}>{{ $slot }}</a>

@once
    <script>
        document.addEventListener('click', (event) => {
            const backLink = event.target.closest('[data-history-back]');

            if (!backLink || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const fallback = backLink.dataset.historyFallback || backLink.href;

            try {
                const previousPage = document.referrer ? new URL(document.referrer) : null;

                if (previousPage && previousPage.origin === window.location.origin && previousPage.href !== window.location.href) {
                    event.preventDefault();
                    window.location.assign(previousPage.href);
                } else {
                    event.preventDefault();
                    window.location.assign(fallback);
                }
            } catch {
                event.preventDefault();
                window.location.assign(fallback);
            }
        });
    </script>
@endonce
