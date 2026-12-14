<x-filament-panels::page>
    <style>
        .archive-panel { display:grid; gap:1.5rem; min-width:0; border:1px solid #27272a; border-radius:1.25rem; background:linear-gradient(145deg,#151619,#111214); padding:1.5rem; color:#f4f4f5; }
        .archive-header { display:grid; grid-template-columns:minmax(19rem,.9fr) minmax(0,1.5fr); align-items:center; gap:1.5rem; }
        .archive-title { display:flex; min-width:0; align-items:center; gap:1.25rem; }
        .archive-title__icon { display:grid; width:4.5rem; height:4.5rem; flex:0 0 4.5rem; place-items:center; border:1px solid #303238; border-radius:1rem; background:#1b1d21; color:#f4f4f5; }
        .archive-title__icon svg { width:2rem; height:2rem; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .archive-title__copy { min-width:0; border-left:1px solid #5b5e66; padding-left:1.25rem; }
        .archive-title h2 { margin:0; color:#fafafa; font-size:1.5rem; font-weight:700; letter-spacing:-.025em; }
        .archive-title p { margin:.35rem 0 0; color:#a1a1aa; font-size:.95rem; }
        .archive-filters { display:grid; grid-template-columns:minmax(10rem,.8fr) minmax(15rem,1.2fr) auto; align-items:end; gap:.75rem; }
        .archive-field { display:grid; min-width:0; gap:.45rem; color:#e4e4e7; font-size:.875rem; font-weight:650; }
        .archive-field select,.archive-field input { width:100%; min-width:0; height:3rem; border:1px solid #35373e; border-radius:.8rem; background:#17181b; padding:0 .85rem; color:#f4f4f5; font:inherit; font-weight:400; }
        .archive-field select:focus,.archive-field input:focus { outline:2px solid rgb(14 165 233 / 42%); outline-offset:1px; }
        .archive-search-button,.archive-retrieve { display:inline-flex; min-height:3rem; align-items:center; justify-content:center; gap:.55rem; border:1px solid #0ea5e9; border-radius:.8rem; background:#0798db; padding:0 1.2rem; color:#fff; font-size:.95rem; font-weight:700; cursor:pointer; white-space:nowrap; }
        .archive-search-button:hover,.archive-retrieve:hover { border-color:#38bdf8; background:#0284c7; }
        .archive-search-button svg { width:1.15rem; height:1.15rem; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; }
        .archive-alert { border:1px solid #166534; border-radius:.75rem; background:#052e16; padding:.875rem 1rem; color:#bbf7d0; font-size:.875rem; }
        .archive-empty { display:grid; min-height:26rem; place-items:center; border:1px dashed #35373e; border-radius:1rem; padding:2rem; text-align:center; }
        .archive-empty__content { display:grid; justify-items:center; gap:.85rem; }
        .archive-empty__icon { width:8rem; height:8rem; color:#8d99ad; }
        .archive-empty__icon .accent { stroke:#0ea5e9; }
        .archive-empty h3 { margin:0; color:#f4f4f5; font-size:1.5rem; font-weight:700; }
        .archive-empty p { margin:0; color:#a1a1aa; font-size:1rem; }
        .archive-table-wrap { width:100%; overflow-x:auto; border:1px solid #2c2e33; border-radius:.9rem; }
        .archive-table { width:100%; min-width:44rem; border-collapse:collapse; text-align:left; }
        .archive-table th { height:3.25rem; background:#222327; padding:0 1rem; color:#d4d4d8; font-size:.8125rem; font-weight:650; }
        .archive-table td { height:4rem; border-top:1px solid #2c2e33; padding:.75rem 1rem; color:#f4f4f5; font-size:.875rem; }
        .archive-table td small { display:block; margin-top:.25rem; color:#a1a1aa; font-size:.75rem; }
        .archive-type { display:inline-flex; border-radius:999px; background:#27272a; padding:.3rem .65rem; color:#e4e4e7; font-size:.75rem; font-weight:650; }
        .archive-pagination { display:flex; align-items:center; justify-content:space-between; gap:1rem; color:#a1a1aa; font-size:.8125rem; }
        .archive-pagination__links { display:flex; gap:.5rem; }
        .archive-pagination a,.archive-pagination span { border:1px solid #3f3f46; border-radius:.5rem; padding:.4rem .65rem; color:#e4e4e7; }
        .archive-pagination span[aria-disabled="true"] { color:#71717a; }
        .archive-retrieve { min-height:2.4rem; border-radius:.6rem; padding:0 .8rem; font-size:.8rem; }
        .archive-retrieve svg { width:1rem; height:1rem; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        html:not(.dark) .archive-panel { border-color:#e4e4e7; background:#fff; color:#18181b; }
        html:not(.dark) .archive-title__icon { border-color:#e4e4e7; background:#f4f4f5; color:#27272a; }
        html:not(.dark) .archive-title__copy { border-color:#d4d4d8; }
        html:not(.dark) .archive-title h2,html:not(.dark) .archive-empty h3 { color:#18181b; }
        html:not(.dark) .archive-title p,html:not(.dark) .archive-empty p { color:#71717a; }
        html:not(.dark) .archive-field { color:#27272a; }
        html:not(.dark) .archive-field select,html:not(.dark) .archive-field input { border-color:#d4d4d8; background:#fff; color:#18181b; }
        html:not(.dark) .archive-empty { border-color:#d4d4d8; }
        html:not(.dark) .archive-table-wrap { border-color:#e4e4e7; }
        html:not(.dark) .archive-table th { background:#f4f4f5; color:#52525b; }
        html:not(.dark) .archive-table td { border-color:#e4e4e7; color:#27272a; }
        html:not(.dark) .archive-table td small,html:not(.dark) .archive-pagination { color:#71717a; }
        html:not(.dark) .archive-type { background:#f4f4f5; color:#3f3f46; }
        html:not(.dark) .archive-pagination a,html:not(.dark) .archive-pagination span { border-color:#d4d4d8; color:#3f3f46; }
        @media(max-width:1100px) { .archive-header { grid-template-columns:1fr; }.archive-filters { grid-template-columns:repeat(2,minmax(0,1fr)); }.archive-search-button { width:100%; } }
        @media(max-width:640px) { .archive-panel { gap:1rem; padding:.9rem; }.archive-title { gap:.8rem; }.archive-title__icon { width:3.5rem; height:3.5rem; flex-basis:3.5rem; }.archive-title__copy { padding-left:.8rem; }.archive-title h2 { font-size:1.2rem; }.archive-title p { font-size:.8rem; }.archive-filters { grid-template-columns:1fr; }.archive-search-button { width:100%; }.archive-empty { min-height:20rem; padding:1.25rem; }.archive-empty__icon { width:6.5rem; height:6.5rem; }.archive-empty h3 { font-size:1.2rem; }.archive-empty p { font-size:.875rem; }.archive-pagination { align-items:flex-start; flex-direction:column; } }
    </style>

    <div class="archive-page">
        <section class="archive-panel" aria-labelledby="archive-heading">
            <header class="archive-header">
                <div class="archive-title">
                    <div class="archive-title__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M3 7h18v13H3zM2 4h20v3H2zm7 7h6m-6 0a3 3 0 0 0 6 0" /></svg>
                    </div>
                    <div class="archive-title__copy">
                        <h2 id="archive-heading">Archive Records</h2>
                        <p>View and manage archived items in the system.</p>
                    </div>
                </div>

                <form class="archive-filters" method="GET" action="{{ $archivePageUrl }}">
                    <label class="archive-field" for="archive-type">Record Type
                        <select id="archive-type" name="type">
                            <option value="all" @selected($selectedType === 'all')>All Records</option>
                            @foreach ($types as $key => $configuration)
                                <option value="{{ $key }}" @selected($selectedType === $key)>{{ $configuration['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="archive-field" for="archive-search">Search
                        <input id="archive-search" type="search" name="q" value="{{ $search }}" placeholder="Search by name or ID" maxlength="100">
                    </label>
                    <button class="archive-search-button" type="submit"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>Search</button>
                </form>
            </header>

            @if (session('success'))
                <div class="archive-alert" role="status">{{ session('success') }}</div>
            @endif

            @if ($archives->isEmpty())
                <div class="archive-empty">
                    <div class="archive-empty__content">
                        <svg class="archive-empty__icon" viewBox="0 0 128 128" role="img" aria-label="Empty archive">
                            <path d="M25 44h70v52a9 9 0 0 1-9 9H34a9 9 0 0 1-9-9V44Z" fill="currentColor" opacity=".8" />
                            <path d="M20 35h80l7 13H13l7-13Z" fill="#4f83b8" />
                            <path d="M13 48h94v12H13z" fill="#a1a1aa" />
                            <path d="M48 61h24v9a6 6 0 0 1-6 6h-12a6 6 0 0 1-6-6v-9Z" fill="#27272a" />
                            <circle class="accent" cx="91" cy="91" r="22" fill="#151619" stroke-width="5" />
                            <path class="accent" d="M91 78v14l9 6m5 11 9-2-1-9" fill="none" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="m7 28 8 2m5-17 5 7m17-13v9" fill="none" stroke="#78a8d5" stroke-width="4" stroke-linecap="round" />
                        </svg>
                        <h3>No Archived Records Found</h3>
                        <p>There are no archived records to display at the moment.</p>
                    </div>
                </div>
            @else
                <div class="archive-table-wrap">
                    <table class="archive-table">
                        <thead><tr><th>Record</th><th>Type</th><th>Date Archived</th><th>Actions</th></tr></thead>
                        <tbody>
                            @foreach ($archives as $archive)
                                <tr>
                                    <td><strong>{{ $archive['name'] }}</strong><small>ID: {{ $archive['id'] }}</small></td>
                                    <td><span class="archive-type">{{ $archive['label'] }}</span></td>
                                    <td>{{ $archive['deleted_at']?->format('M j, Y g:i A') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('archive.restore', ['type' => $archive['type'], 'record' => $archive['id'], 'filter' => $selectedType]) }}">
                                            @csrf
                                            <input type="hidden" name="q" value="{{ $search }}">
                                            <button class="archive-retrieve" type="submit"><x-filament::icon icon="heroicon-o-arrow-uturn-left" class="size-4" />Retrieve</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($selectedType !== 'all' && $archives->hasPages())
                    <div class="archive-pagination">
                        <span>Page {{ $archives->currentPage() }} of {{ $archives->lastPage() }}</span>
                        <div class="archive-pagination__links">
                            @if ($archives->previousPageUrl())<a href="{{ $archives->previousPageUrl() }}">Previous</a>@else<span aria-disabled="true">Previous</span>@endif
                            @if ($archives->nextPageUrl())<a href="{{ $archives->nextPageUrl() }}">Next</a>@else<span aria-disabled="true">Next</span>@endif
                        </div>
                    </div>
                @endif
            @endif
        </section>
    </div>
</x-filament-panels::page>
