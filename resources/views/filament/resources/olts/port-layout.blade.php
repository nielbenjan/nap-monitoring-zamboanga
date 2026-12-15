<style>
    .olt-port-layout {
        --olt-surface: #fff;
        --olt-subtle: #f8fafc;
        --olt-header: #f1f5f9;
        --olt-border: #e2e8f0;
        --olt-text: #0f172a;
        --olt-muted: #64748b;
        --olt-primary: #0284c7;
        --olt-available-bg: #ecfdf5;
        --olt-available-border: #a7f3d0;
        --olt-available-text: #047857;
        --olt-used-bg: #fff1f2;
        --olt-used-border: #fecdd3;
        --olt-used-text: #be123c;
        --olt-warning-bg: #fffbeb;
        --olt-warning-border: #fde68a;
        --olt-warning-text: #92400e;
        display: grid;
        gap: 1rem;
        color: var(--olt-text);
        font-size: .875rem;
    }

    .dark .olt-port-layout {
        --olt-surface: #18181b;
        --olt-subtle: #202127;
        --olt-header: #27272a;
        --olt-border: #3f3f46;
        --olt-text: #f4f4f5;
        --olt-muted: #a1a1aa;
        --olt-primary: #38bdf8;
        --olt-available-bg: #052e16;
        --olt-available-border: #166534;
        --olt-available-text: #bbf7d0;
        --olt-used-bg: #4c0519;
        --olt-used-border: #9f1239;
        --olt-used-text: #fecdd3;
        --olt-warning-bg: #422006;
        --olt-warning-border: #854d0e;
        --olt-warning-text: #fde68a;
    }

    .olt-port-layout,
    .olt-port-layout * {
        box-sizing: border-box;
    }

    .olt-port-layout__summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .75rem;
    }

    .olt-port-layout__card {
        min-width: 0;
        border: 1px solid var(--olt-border);
        border-radius: .8rem;
        background: var(--olt-surface);
        padding: .85rem 1rem;
    }

    .olt-port-layout__label {
        margin: 0;
        color: var(--olt-muted);
        font-size: .75rem;
        font-weight: 600;
    }

    .olt-port-layout__value {
        margin: .25rem 0 0;
        color: var(--olt-text);
        font-size: 1rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .olt-port-layout__meter {
        height: .35rem;
        margin-top: .65rem;
        overflow: hidden;
        border-radius: 999px;
        background: var(--olt-header);
    }

    .olt-port-layout__meter-fill {
        height: 100%;
        border-radius: inherit;
        background: var(--olt-primary);
    }

    .olt-port-layout__legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .65rem 1.25rem;
        border: 1px solid var(--olt-border);
        border-radius: .8rem;
        background: var(--olt-subtle);
        padding: .75rem 1rem;
        color: var(--olt-muted);
        font-size: .8125rem;
    }

    .olt-port-layout__legend-item {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        color: var(--olt-text);
        font-weight: 600;
    }

    .olt-port-layout__swatch {
        width: .85rem;
        height: .85rem;
        border: 1px solid;
        border-radius: .25rem;
    }

    .olt-port-layout__swatch--available {
        border-color: var(--olt-available-border);
        background: var(--olt-available-bg);
    }

    .olt-port-layout__swatch--used {
        border-color: var(--olt-used-border);
        background: var(--olt-used-bg);
    }

    .olt-port-layout__section {
        display: grid;
        gap: .75rem;
        min-width: 0;
    }

    .olt-port-layout__section-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: .5rem 1rem;
    }

    .olt-port-layout__section-heading h3 {
        margin: 0;
        color: var(--olt-text);
        font-size: 1rem;
        font-weight: 700;
    }

    .olt-port-layout__section-heading p {
        margin: 0;
        color: var(--olt-muted);
        font-size: .8125rem;
    }

    .olt-port-layout__table-wrap {
        max-width: 100%;
        overflow: auto;
        border: 1px solid var(--olt-border);
        border-radius: .85rem;
        background: var(--olt-surface);
        padding: .35rem;
    }

    .olt-port-layout__table {
        width: max-content;
        min-width: 100%;
        border-collapse: separate;
        border-spacing: .3rem;
        text-align: center;
    }

    .olt-port-layout__table th {
        min-width: 4.6rem;
        padding: .55rem .4rem;
        color: var(--olt-muted);
        font-size: .75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .olt-port-layout__table th:first-child {
        position: sticky;
        left: 0;
        z-index: 1;
        min-width: 5.5rem;
        border: 1px solid var(--olt-border);
        border-radius: .55rem;
        background: var(--olt-header);
        color: var(--olt-text);
    }

    .olt-port-layout__cell {
        min-width: 4.6rem;
        height: 3.25rem;
        border: 1px solid;
        border-radius: .6rem;
        padding: .35rem .45rem;
        font-size: .7rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .olt-port-layout__cell--available {
        border-color: var(--olt-available-border);
        background: var(--olt-available-bg);
        color: var(--olt-available-text);
    }

    .olt-port-layout__cell--used {
        border-color: var(--olt-used-border);
        background: var(--olt-used-bg);
        color: var(--olt-used-text);
    }

    .olt-port-layout__alert {
        border: 1px solid var(--olt-warning-border);
        border-radius: .75rem;
        background: var(--olt-warning-bg);
        padding: .75rem 1rem;
        color: var(--olt-warning-text);
        font-size: .8125rem;
    }

    @media (max-width: 640px) {
        .olt-port-layout__summary {
            grid-template-columns: 1fr;
        }

        .olt-port-layout__card {
            padding: .7rem .85rem;
        }
    }
</style>

<div class="olt-port-layout">
    <div class="olt-port-layout__summary">
        <section class="olt-port-layout__card" aria-label="Hardware version">
            <p class="olt-port-layout__label">Hardware version</p>
            <p class="olt-port-layout__value">{{ $hardwareLabel }}</p>
        </section>
        <section class="olt-port-layout__card" aria-label="Frame">
            <p class="olt-port-layout__label">Frame</p>
            <p class="olt-port-layout__value">Frame 0</p>
        </section>
        <section class="olt-port-layout__card" aria-label="Ports used">
            <p class="olt-port-layout__label">Ports used</p>
            <p class="olt-port-layout__value">{{ $usedCount }} of {{ $slotCount * $portCount }}</p>
            @php
                $usagePercent = ($slotCount * $portCount) > 0
                    ? min(100, (int) round(($usedCount / ($slotCount * $portCount)) * 100))
                    : 0;
            @endphp
            <div class="olt-port-layout__meter" role="progressbar" aria-label="Port usage" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $usagePercent }}">
                <div class="olt-port-layout__meter-fill" style="width: {{ $usagePercent }}%"></div>
            </div>
        </section>
    </div>

    <div class="olt-port-layout__legend" aria-label="Port status legend">
        <span class="olt-port-layout__legend-item"><span class="olt-port-layout__swatch olt-port-layout__swatch--available" aria-hidden="true"></span>Available</span>
        <span class="olt-port-layout__legend-item"><span class="olt-port-layout__swatch olt-port-layout__swatch--used" aria-hidden="true"></span>Used by an LCP</span>
        <span>Slot and port numbers start at 0.</span>
    </div>

    @if ($slotCount === 0 || $portCount === 0)
        <div class="olt-port-layout__alert" role="status">
            No port layout is available because this OLT has no slot or port capacity configured.
        </div>
    @else
        <section class="olt-port-layout__section" aria-labelledby="olt-port-layout-heading">
            <div class="olt-port-layout__section-heading">
                <h3 id="olt-port-layout-heading">Frame 0 port map</h3>
                <p>{{ $slotCount }} slots · {{ $portCount }} ports per slot</p>
            </div>

            <div class="olt-port-layout__table-wrap">
                <table class="olt-port-layout__table">
                    <caption class="sr-only">Frame 0 port availability for {{ $olt->olt_name }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">Slot / Port</th>
                            @for ($port = 0; $port < $portCount; $port++)
                                <th scope="col">Port {{ $port }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @for ($slot = 0; $slot < $slotCount; $slot++)
                            <tr>
                                <th scope="row">Slot {{ $slot }}</th>
                                @for ($port = 0; $port < $portCount; $port++)
                                    @php
                                        $position = $slot.':'.$port;
                                        $isUsed = array_key_exists($position, $usedPorts);
                                        $assignment = $usedPorts[$position] ?? null;
                                        $status = $isUsed ? 'Used' : 'Available';
                                        $description = $isUsed && filled($assignment) ? "{$status} by {$assignment}" : $status;
                                    @endphp
                                    <td
                                        class="olt-port-layout__cell {{ $isUsed ? 'olt-port-layout__cell--used' : 'olt-port-layout__cell--available' }}"
                                        title="Slot {{ $slot }}, Port {{ $port }}: {{ $description }}"
                                        aria-label="Slot {{ $slot }}, Port {{ $port }}: {{ $description }}"
                                    >{{ $status }}</td>
                                @endfor
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    @if ($outsideCapacityCount > 0)
        <div class="olt-port-layout__alert" role="status">
            {{ $outsideCapacityCount }} LCP assignment(s) are outside Frame 0 or the configured capacity and are not shown in the grid.
        </div>
    @endif
</div>
