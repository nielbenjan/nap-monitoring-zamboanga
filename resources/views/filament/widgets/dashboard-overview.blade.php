<x-filament-widgets::widget class="fi-wi-dashboard-overview">
    <style>
    .nap-dashboard {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .nap-dashboard__heading h1 { margin: 0; color: #172536; font-size: 1.6rem; font-weight: 750; letter-spacing: -0.03em; }
    .nap-dashboard__heading p { margin: 0.35rem 0 0; color: #718197; font-size: 0.9rem; }
    .dark .nap-dashboard__heading h1 { color: #f3f4f6; }

    .nap-dashboard__inventory,
    .nap-dashboard__status-grid,
    .nap-dashboard__packages,
    .nap-dashboard__actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 1rem;
    }

    .nap-dashboard__inventory-card,
    .nap-dashboard__status-card,
    .nap-dashboard__package-card,
    .nap-dashboard__action-card,
    .nap-dashboard__metric-card,
    .nap-dashboard__overview-row {
        border: 1px solid transparent;
        border-radius: 0.8rem;
        transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
    }

    .nap-dashboard__inventory-card:hover,
    .nap-dashboard__status-card:hover,
    .nap-dashboard__package-card:hover,
    .nap-dashboard__action-card:hover,
    .nap-dashboard__metric-card:hover,
    .nap-dashboard__overview-row:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgb(0 0 0 / 16%);
    }

    .nap-dashboard__inventory-card {
        min-height: 122px;
        padding: 1.15rem 1.25rem;
        color: #fff;
        text-decoration: none;
    }

    .nap-dashboard__inventory-card--blue { background: #1769e0; }
    .nap-dashboard__inventory-card--green { background: #168653; }
    .nap-dashboard__inventory-card--amber { background: #e6a700; }
    .nap-dashboard__inventory-card--cyan { background: #08aeca; }
    .nap-dashboard__inventory-label { font-size: 0.9rem; font-weight: 600; opacity: 0.9; }
    .nap-dashboard__inventory-count { margin-top: 0.3rem; font-size: 2rem; font-weight: 750; line-height: 1.1; }
    .nap-dashboard__inventory-detail { margin-top: 0.45rem; font-size: 0.8rem; opacity: 0.9; }

    .nap-dashboard__status-card,
    .nap-dashboard__package-card,
    .nap-dashboard__metric-card,
    .nap-dashboard__overview-row {
        border-color: #e5e7eb;
        background: #fff;
        color: #111827;
    }

    .dark .nap-dashboard__status-card,
    .dark .nap-dashboard__package-card,
    .dark .nap-dashboard__metric-card,
    .dark .nap-dashboard__overview-row {
        border-color: #343840;
        background: #1b1d22;
        color: #f3f4f6;
    }

    .nap-dashboard__status-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1rem;
    }

    .nap-dashboard__status-name { display: flex; align-items: center; gap: 0.6rem; font-size: 0.9rem; font-weight: 600; }
    .nap-dashboard__status-dot { width: 0.65rem; height: 0.65rem; flex: 0 0 auto; border-radius: 50%; }
    .nap-dashboard__status-dot--green { background: #10b981; }
    .nap-dashboard__status-dot--amber { background: #f59e0b; }
    .nap-dashboard__status-dot--gray { background: #9ca3af; }
    .nap-dashboard__status-dot--rose { background: #f43f5e; }
    .nap-dashboard__status-count { min-width: 2rem; padding: 0.25rem 0.6rem; border-radius: 999px; color: #fff; text-align: center; font-size: 0.75rem; font-weight: 700; }
    .nap-dashboard__status-count--green { background: #059669; }
    .nap-dashboard__status-count--amber { background: #d97706; }
    .nap-dashboard__status-count--gray { background: #6b7280; }
    .nap-dashboard__status-count--rose { background: #e11d48; }

    .nap-dashboard__package-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1rem;
    }

    .nap-dashboard__package-name { font-size: 0.9rem; font-weight: 650; }
    .nap-dashboard__package-speed { margin-top: 0.2rem; color: #6b7280; font-size: 0.8rem; }
    .dark .nap-dashboard__package-speed { color: #a1a1aa; }
    .nap-dashboard__package-count { flex: 0 0 auto; border-radius: 999px; background: #1769e0; padding: 0.3rem 0.65rem; color: #fff; font-size: 0.72rem; font-weight: 700; }
    .nap-dashboard__empty { color: #6b7280; font-size: 0.9rem; }
    .dark .nap-dashboard__empty { color: #a1a1aa; }

    .nap-dashboard__action-card {
        display: flex;
        min-height: 52px;
        align-items: center;
        justify-content: center;
        border-color: #d1d5db;
        background: #fff;
        padding: 0.8rem 1rem;
        color: #1769e0;
        font-size: 0.9rem;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
    }

    .dark .nap-dashboard__action-card { border-color: #454952; background: #1b1d22; color: #93c5fd; }
    .nap-dashboard__action-card--green { color: #047857; }
    .nap-dashboard__action-card--amber { color: #b45309; }
    .nap-dashboard__action-card--cyan { color: #0e7490; }
    .dark .nap-dashboard__action-card--green { color: #6ee7b7; }
    .dark .nap-dashboard__action-card--amber { color: #fcd34d; }
    .dark .nap-dashboard__action-card--cyan { color: #67e8f9; }

    .nap-dashboard__lower-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr); gap: 1.25rem; }
    .nap-dashboard__metrics { display: grid; gap: 0.85rem; }
    .nap-dashboard__metric-card { padding: 0.9rem 1rem; }
    .nap-dashboard__metric-heading { display: flex; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.6rem; font-size: 0.85rem; }
    .nap-dashboard__metric-label { font-weight: 650; }
    .nap-dashboard__metric-value { color: #6b7280; text-align: right; }
    .dark .nap-dashboard__metric-value { color: #a1a1aa; }
    .nap-dashboard__track { height: 0.55rem; overflow: hidden; border-radius: 999px; background: #e5e7eb; }
    .dark .nap-dashboard__track { background: #343840; }
    .nap-dashboard__bar { height: 100%; border-radius: inherit; transition: width 350ms ease; }
    .nap-dashboard__bar--blue { background: #2563eb; }
    .nap-dashboard__bar--green { background: #059669; }
    .nap-dashboard__bar--gray { background: #6b7280; }
    .nap-dashboard__bar--amber { background: #d97706; }

    .nap-dashboard__overview-list { display: grid; gap: 0.6rem; }
    .nap-dashboard__overview-row { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.75rem 0.9rem; }
    .nap-dashboard__overview-label { font-size: 0.85rem; font-weight: 650; }
    .nap-dashboard__overview-count { min-width: 2.1rem; border-radius: 999px; background: #f3f4f6; padding: 0.25rem 0.55rem; color: #374151; text-align: center; font-size: 0.75rem; font-weight: 700; }
    .dark .nap-dashboard__overview-count { background: #343840; color: #f3f4f6; }
    .nap-dashboard__overview-label--blue { color: #2563eb; }
    .nap-dashboard__overview-label--green { color: #059669; }
    .nap-dashboard__overview-label--amber { color: #b45309; }
    .nap-dashboard__overview-label--cyan { color: #0891b2; }
    .nap-dashboard__overview-label--gray { color: #6b7280; }
    .nap-dashboard__overview-label--rose { color: #e11d48; }

    @media (max-width: 900px) {
        .nap-dashboard__lower-grid { grid-template-columns: 1fr; }
    }

    @media (prefers-reduced-motion: reduce) {
        .nap-dashboard *, .nap-dashboard *::before, .nap-dashboard *::after { transition-duration: 0.01ms !important; }
        .nap-dashboard__inventory-card:hover, .nap-dashboard__status-card:hover, .nap-dashboard__package-card:hover,
        .nap-dashboard__action-card:hover, .nap-dashboard__metric-card:hover, .nap-dashboard__overview-row:hover { transform: none; }
    }
    </style>

    <div class="nap-dashboard">
        <header class="nap-dashboard__heading">
            <h1>{{ $dashboardTitle }}</h1>
            <p>{{ $dashboardDescription }}</p>
        </header>

        <div class="nap-dashboard__inventory">
            @foreach ($inventoryCards as $card)
                <a href="{{ $card['href'] }}" class="nap-dashboard__inventory-card nap-dashboard__inventory-card--{{ $card['tone'] }}">
                    <div class="nap-dashboard__inventory-label">{{ $card['label'] }}</div>
                    <div class="nap-dashboard__inventory-count">{{ number_format($card['count']) }}</div>
                    <div class="nap-dashboard__inventory-detail">{{ $card['detail'] }}</div>
                </a>
            @endforeach
        </div>

        @if ($showSubscriberSections)
        <x-filament::section heading="Subscriber Status Breakdown">
            <div class="nap-dashboard__status-grid">
                @foreach ($subscriberStatuses as $status)
                    <div class="nap-dashboard__status-card">
                        <div class="nap-dashboard__status-name">
                            <span class="nap-dashboard__status-dot nap-dashboard__status-dot--{{ $status['tone'] }}"></span>
                            {{ $status['label'] }}
                        </div>
                        <span class="nap-dashboard__status-count nap-dashboard__status-count--{{ $status['tone'] }}">{{ number_format($status['count']) }}</span>
                    </div>
                @endforeach
            </div>
        </x-filament::section>
        @endif

        @if ($showTopPackages)
        <x-filament::section heading="Top Packages">
            @if ($topPackages->isEmpty())
                <p class="nap-dashboard__empty">No subscriber package assignments yet.</p>
            @else
                <div class="nap-dashboard__packages">
                    @foreach ($topPackages as $package)
                        <div class="nap-dashboard__package-card">
                            <div>
                                <div class="nap-dashboard__package-name">{{ $package->name }}</div>
                                <div class="nap-dashboard__package-speed">{{ $package->speed }}</div>
                            </div>
                            <span class="nap-dashboard__package-count">{{ number_format($package->subscribers_count) }} subscribers</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>
        @endif

        @if ($quickActions->isNotEmpty())
        <x-filament::section heading="Quick Actions">
            <div class="nap-dashboard__actions">
                @foreach ($quickActions as $action)
                    <a href="{{ $action['href'] }}" class="nap-dashboard__action-card nap-dashboard__action-card--{{ $action['tone'] }}">
                        {{ $action['label'] }}
                    </a>
                @endforeach
            </div>
        </x-filament::section>
        @endif

        <div class="nap-dashboard__lower-grid">
            <x-filament::section heading="Network Health">
                <div class="nap-dashboard__metrics">
                    @foreach ($healthMetrics as $metric)
                        <div class="nap-dashboard__metric-card">
                            <div class="nap-dashboard__metric-heading">
                                <span class="nap-dashboard__metric-label">{{ $metric['label'] }}</span>
                                <span class="nap-dashboard__metric-value">
                                    @if ($metric['label'] === 'NAP capacity used')
                                        {{ number_format($metric['value']) }} / {{ number_format($metric['total']) }} ports
                                    @else
                                        {{ number_format($metric['value']) }} / {{ number_format($metric['total']) }} · {{ $metric['percent'] }}%
                                    @endif
                                </span>
                            </div>
                            <div class="nap-dashboard__track">
                                <div class="nap-dashboard__bar nap-dashboard__bar--{{ $metric['tone'] }}" style="width: {{ $metric['percent'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>

            <x-filament::section heading="Your Workspace">
                <div class="nap-dashboard__overview-list">
                    @foreach ($systemOverview as $item)
                        <div class="nap-dashboard__overview-row">
                            <span class="nap-dashboard__overview-label nap-dashboard__overview-label--{{ $item['tone'] }}">{{ $item['label'] }}</span>
                            <span class="nap-dashboard__overview-count">{{ number_format($item['count']) }}</span>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        </div>
    </div>
</x-filament-widgets::widget>
