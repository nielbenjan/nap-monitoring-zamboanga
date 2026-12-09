@props([])

<a href="#" data-history-back {{ $attributes }}>{{ $slot }}</a>

@once
    <script>
        document.addEventListener('click', (event) => {
            const backLink = event.target.closest('[data-history-back]');

            if (!backLink || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();

            if (window.history.length > 1) {
                window.history.back();
            }
        });
    </script>
@endonce
