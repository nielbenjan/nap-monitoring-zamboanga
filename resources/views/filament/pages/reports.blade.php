<x-filament-panels::page>
    <style>
        .reports-page { display:grid; gap:1.25rem; }
        .reports-page__filters { display:flex; flex-wrap:wrap; align-items:flex-end; gap:.875rem; }
        .reports-page__field { display:grid; min-width:12rem; gap:.4rem; }
        .reports-page__field label { color:#475569; font-size:.75rem; font-weight:600; }
        .dark .reports-page__field label { color:#d4d4d8; }
        .reports-page__field select,.reports-page__field input { min-height:2.5rem; padding:.5rem .75rem; border:1px solid #d4d4d8; border-radius:.5rem; background:#fff; color:#18181b; font:inherit; font-size:.875rem; }
        .dark .reports-page__field select,.dark .reports-page__field input { border-color:#3f3f46; background:#18181b; color:#f4f4f5; }
        .reports-page__metrics { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:1rem; }
        .reports-page__metric { display:grid; gap:.4rem; }
        .reports-page__metric-label { color:#71717a; font-size:.8125rem; }
        .reports-page__metric-value { color:#18181b; font-size:1.75rem; font-weight:700; letter-spacing:-.04em; line-height:1.1; }
        .reports-page__metric-note { color:#71717a; font-size:.75rem; }
        .dark .reports-page__metric-label,.dark .reports-page__metric-note { color:#a1a1aa; }
        .dark .reports-page__metric-value { color:#f4f4f5; }
        .reports-page__charts { display:grid; grid-template-columns:minmax(0,1.5fr) minmax(17rem,.8fr); gap:1rem; }
        .reports-page__chart { height:17rem; }
        .reports-page__chart canvas { display:block; width:100%; height:100%; }
        .reports-page__table-wrap { overflow-x:auto; }
        .reports-page table { width:100%; max-width:100%; table-layout:fixed; border-collapse:collapse; text-align:left; }
        .reports-page th,.reports-page td { min-width:0; padding:.75rem 1rem; border-bottom:1px solid #e4e4e7; font-size:.8125rem; white-space:normal; overflow-wrap:anywhere; }
        .reports-page th { color:#71717a; font-size:.6875rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; }
        .reports-page td { color:#3f3f46; }
        .dark .reports-page th,.dark .reports-page td { border-color:#3f3f46; color:#d4d4d8; }
        .reports-page__empty { padding:1.5rem; color:#71717a; text-align:center; }
        @media(max-width:900px) { .reports-page__metrics { grid-template-columns:repeat(2,minmax(0,1fr)); }.reports-page__charts { grid-template-columns:1fr; } }
        @media(max-width:640px) { .reports-page__filters,.reports-page__field { width:100%; }.reports-page__filters button { width:100%; justify-content:center; }.reports-page__metrics { gap:.75rem; }.reports-page__metric-value { font-size:1.5rem; }.reports-page__chart { height:14rem; } }
        @media print { .fi-sidebar,.fi-topbar,.fi-page-header,.reports-page__filters { display:none!important; }.reports-page { gap:.75rem; }.fi-section { break-inside:avoid; box-shadow:none!important; } }
    </style>

    <div class="reports-page">
        <x-filament::section heading="Report filters" :description="$rangeLabel.' · Subscriber and network equipment activity'">
            <form class="reports-page__filters" method="GET" action="{{ route('filament.admin.pages.reports') }}">
                <div class="reports-page__field">
                    <label for="report-period">Report period</label>
                    <select id="report-period" name="period">
                        <option value="daily" @selected($period === 'daily')>Daily</option>
                        <option value="weekly" @selected($period === 'weekly')>Weekly</option>
                        <option value="monthly" @selected($period === 'monthly')>Monthly</option>
                        <option value="yearly" @selected($period === 'yearly')>Yearly</option>
                    </select>
                </div>
                <div class="reports-page__field">
                    <label for="report-date">Reference date</label>
                    <input id="report-date" type="date" name="date" value="{{ $date->toDateString() }}">
                </div>
                <x-filament::button type="submit" icon="heroicon-o-adjustments-horizontal">Update report</x-filament::button>
            </form>
        </x-filament::section>

        <section class="reports-page__metrics" aria-label="Report summary">
            @foreach ([['New subscribers', $metrics['subscribers']], ['New OLTs', $metrics['olts']], ['New LCPs', $metrics['lcps']], ['New NAPs', $metrics['naps']]] as [$label, $value])
                <x-filament::section class="reports-page__metric">
                    <span class="reports-page__metric-label">{{ $label }}</span>
                    <strong class="reports-page__metric-value">{{ number_format($value) }}</strong>
                    <span class="reports-page__metric-note">Created during this period</span>
                </x-filament::section>
            @endforeach
        </section>

        <section class="reports-page__charts">
            <x-filament::section :heading="$rowLabel.' subscriber activity'" :description="'New subscriber records by '.strtolower($rowLabel)">
                <div class="reports-page__chart"><canvas id="report-chart" aria-label="Subscriber activity bar chart" role="img">Subscriber activity chart</canvas></div>
            </x-filament::section>
            <x-filament::section heading="Report period" :description="$rangeLabel">
                <div class="reports-page__table-wrap">
                    <table><tbody>
                        <tr><th>Activity days</th><td>{{ count($dailyRows) }}</td></tr>
                        <tr><th>Subscribers</th><td>{{ number_format($metrics['subscribers']) }}</td></tr>
                        <tr><th>OLTs</th><td>{{ number_format($metrics['olts']) }}</td></tr>
                        <tr><th>LCPs</th><td>{{ number_format($metrics['lcps']) }}</td></tr>
                        <tr><th>NAPs</th><td>{{ number_format($metrics['naps']) }}</td></tr>
                    </tbody></table>
                </div>
            </x-filament::section>
        </section>

        <x-filament::section :heading="$rowLabel.' breakdown'" description="Subscriber and network equipment additions">
            <div class="reports-page__table-wrap">
                <table>
                    <thead><tr><th>{{ $rowLabel === 'Monthly' ? 'Month' : 'Date' }}</th><th>Subscribers</th><th>OLTs</th><th>LCPs</th><th>NAPs</th></tr></thead>
                    <tbody>@foreach ($dailyRows as $row)<tr><td>{{ $row['date'] }}</td><td>{{ number_format($row['subscribers']) }}</td><td>{{ number_format($row['olts']) }}</td><td>{{ number_format($row['lcps']) }}</td><td>{{ number_format($row['naps']) }}</td></tr>@endforeach</tbody>
                </table>
            </div>
        </x-filament::section>

        <x-filament::section heading="Audit activity" description="Recorded changes across network records, accounts, roles, and reports">
            <div class="reports-page__table-wrap">
                <table><thead><tr><th>When</th><th>Activity</th><th>Performed by</th></tr></thead>
                    <tbody>@forelse ($activities as $activity)<tr><td>{{ $activity['date'] }}</td><td>{{ $activity['description'] }}</td><td>{{ $activity['user'] }}</td></tr>@empty<tr><td colspan="3" class="reports-page__empty">No audit activity has been recorded yet.</td></tr>@endforelse</tbody>
                </table>
            </div>
        </x-filament::section>

        <x-filament::section heading="Generated report history" description="PDF reports saved in the database">
            <div class="reports-page__table-wrap">
                <table><thead><tr><th>Generated</th><th>Period</th><th>Coverage</th><th>Generated by</th><th>Subscribers</th><th>Network additions</th></tr></thead>
                    <tbody>@forelse ($reportRuns as $run)<tr><td>{{ $run->created_at?->format('M j, Y H:i') }}</td><td>{{ ucfirst($run->period) }}</td><td>{{ $run->period_start->format('M j, Y') }} &ndash; {{ $run->period_end->format('M j, Y') }}</td><td>{{ $run->user?->display_name ?? 'System' }}</td><td>{{ number_format((int) ($run->metrics['subscribers'] ?? 0)) }}</td><td>{{ number_format((int) ($run->metrics['olts'] ?? 0) + (int) ($run->metrics['lcps'] ?? 0) + (int) ($run->metrics['naps'] ?? 0)) }}</td></tr>@empty<tr><td colspan="6" class="reports-page__empty">No PDF reports have been generated yet.</td></tr>@endforelse</tbody>
                </table>
            </div>
        </x-filament::section>
    </div>

    <script>
        const reportChartData = @js($chartData);
        const drawReportChart = () => {
            const canvas = document.getElementById('report-chart');
            if (!canvas) return;

            const rect = canvas.getBoundingClientRect();
            const ratio = window.devicePixelRatio || 1;
            canvas.width = Math.max(1, Math.floor(rect.width * ratio));
            canvas.height = Math.max(1, Math.floor(rect.height * ratio));
            const context = canvas.getContext('2d');
            context.setTransform(ratio, 0, 0, ratio, 0, 0);

            const width = rect.width;
            const height = rect.height;
            const left = 42;
            const right = 10;
            const top = 12;
            const bottom = 30;
            const plotWidth = width - left - right;
            const plotHeight = height - top - bottom;
            const max = Math.max(1, ...reportChartData.subscribers);
            const count = reportChartData.subscribers.length;
            const slot = plotWidth / Math.max(1, count);

            context.clearRect(0, 0, width, height);
            context.font = '12px system-ui';
            context.textBaseline = 'middle';

            for (let tick = 0; tick <= 4; tick++) {
                const y = top + (plotHeight * tick / 4);
                context.strokeStyle = document.documentElement.classList.contains('dark') ? '#3f3f46' : '#e4e4e7';
                context.beginPath();
                context.moveTo(left, y);
                context.lineTo(width - right, y);
                context.stroke();
                context.fillStyle = '#71717a';
                context.textAlign = 'right';
                context.fillText(String(Math.round(max * (4 - tick) / 4)), left - 7, y);
            }

            reportChartData.subscribers.forEach((value, index) => {
                const barHeight = value / max * plotHeight;
                const x = left + index * slot + Math.max(1, slot * .18);
                context.fillStyle = '#0ea5e9';
                context.fillRect(x, top + plotHeight - barHeight, Math.max(2, slot * .64), Math.max(2, barHeight));

                if (count < 10 || index % Math.ceil(count / 8) === 0 || index === count - 1) {
                    context.fillStyle = '#71717a';
                    context.textAlign = 'center';
                    context.fillText(reportChartData.labels[index], x + slot * .32, height - 12);
                }
            });
        };

        document.addEventListener('DOMContentLoaded', drawReportChart);
        window.addEventListener('resize', drawReportChart);
    </script>
</x-filament-panels::page>
