<?php

namespace App\Filament\Pages;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Subscriber;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class NetworkMap extends Page
{
    protected static ?string $navigationLabel = 'Network Map';

    protected static ?string $title = 'Network Map';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected string $view = 'filament.pages.network-map';

    public static function canAccess(): bool
    {
        return Filament::auth()->user()?->role === 'ADMIN';
    }

    protected function getViewData(): array
    {
        $lcps = Lcp::query()
            ->with('olt')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn (Lcp $lcp): array => [
                'type' => 'LCP',
                'name' => $lcp->lcp_name,
                'latitude' => (float) $lcp->latitude,
                'longitude' => (float) $lcp->longitude,
                'parent' => $lcp->olt?->olt_name ?? 'OLT not assigned',
                'detail' => "Frame {$lcp->frame} · Slot {$lcp->slot} · Port {$lcp->port}",
                'address' => $lcp->address ?: 'No address recorded',
                'capacity' => "Maximum {$lcp->max_naps} NAPs",
                'status' => $lcp->status,
                'capacityFull' => false,
            ]);

        $naps = Nap::query()
            ->with('lcp.olt')
            ->withCount([
                'subscribers as assigned_ports_count' => fn (Builder $query) => $query
                    ->whereNotNull('nap_port')
                    ->whereNull('port_freed_at'),
            ])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn (Nap $nap): array => [
                'type' => 'NAP',
                'name' => $nap->nap_name,
                'latitude' => (float) $nap->latitude,
                'longitude' => (float) $nap->longitude,
                'parent' => $nap->lcp?->lcp_name ?? 'LCP not assigned',
                'detail' => $nap->lcp?->olt?->olt_name
                    ? "OLT: {$nap->lcp->olt->olt_name} · LCP port {$nap->lcp_port}"
                    : "LCP port {$nap->lcp_port}",
                'address' => $nap->address ?: 'No address recorded',
                'capacity' => "{$nap->assigned_ports_count} / {$nap->max_subscribers} ports used",
                'capacityFull' => $nap->assigned_ports_count >= $nap->max_subscribers,
                'capacityNearFull' => $nap->max_subscribers > 0
                    && $nap->assigned_ports_count < $nap->max_subscribers
                    && ($nap->assigned_ports_count / $nap->max_subscribers) >= 0.8,
                'status' => $nap->status,
            ]);

        $subscribers = Subscriber::query()
            ->with('nap')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn (Subscriber $subscriber): array => [
                'type' => 'Subscriber',
                'name' => $subscriber->account_no
                    ? "Subscriber {$subscriber->account_no}"
                    : 'Subscriber location',
                'latitude' => (float) $subscriber->latitude,
                'longitude' => (float) $subscriber->longitude,
                'parent' => $subscriber->nap?->nap_name ?? 'NAP not assigned',
                'detail' => $subscriber->nap_port
                    ? "NAP port {$subscriber->nap_port}"
                    : 'NAP port not assigned',
                'address' => 'Subscriber location',
                'capacity' => '—',
                'capacityFull' => false,
                'status' => $subscriber->status,
            ]);

        $withoutCoordinates = static fn (Builder $query): Builder => $query
            ->where(fn (Builder $query) => $query->whereNull('latitude')->orWhereNull('longitude'));

        return [
            'locations' => $lcps->concat($naps)->concat($subscribers)->values(),
            'lcpCount' => Lcp::query()->count(),
            'napCount' => Nap::query()->count(),
            'subscriberCount' => Subscriber::query()->count(),
            'unmappedLcpCount' => $withoutCoordinates(Lcp::query())->count(),
            'unmappedNapCount' => $withoutCoordinates(Nap::query())->count(),
            'unmappedSubscriberCount' => $withoutCoordinates(Subscriber::query())->count(),
        ];
    }
}
