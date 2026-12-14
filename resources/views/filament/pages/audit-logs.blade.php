<x-filament-panels::page>
    <style>
        .audit-logs-page { display:grid; gap:1rem; }
        .audit-logs-page__description { margin:0; color:#71717a; font-size:.875rem; }
        .dark .audit-logs-page__description { color:#a1a1aa; }
    </style>

    <div class="audit-logs-page">
        <p class="audit-logs-page__description">Review recorded changes to network inventory, subscriber accounts, roles, and reports.</p>
        {{ $this->table }}
    </div>
</x-filament-panels::page>
