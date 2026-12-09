<?php

namespace App\Filament\Pages;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Olt;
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

    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected string $view = 'filament.pages.network-map';

    public static function canAccess(): bool
    {
        return Filament::auth()->user()?->role === 'ADMIN';
    }

    protected function getViewData(): array
    {
        $olts = Olt::query()
            ->with('device')
            ->withCount('lcps')
            ->get()
            ->map(fn (Olt $olt): array => [
                'id' => (string) $olt->getKey(),
                'type' => 'OLT',
                'name' => $olt->olt_name,
                'latitude' => $olt->latitude !== null ? (float) $olt->latitude : null,
                'longitude' => $olt->longitude !== null ? (float) $olt->longitude : null,
                'parentId' => null,
                'parent' => null,
                'detail' => ($olt->device?->device_model ?? 'OLT')." · {$olt->olt_ip}",
                'address' => $olt->location ?: 'No location recorded',
                'capacity' => "{$olt->lcps_count} connected LCPs · {$olt->total_ports} ports",
                'connections' => $olt->lcps_count,
                'status' => $olt->status,
            ]);

        $lcps = Lcp::query()
            ->with('olt')
            ->withCount('naps')
            ->get()
            ->map(fn (Lcp $lcp): array => [
                'id' => (string) $lcp->getKey(),
                'type' => 'LCP',
                'name' => $lcp->lcp_name,
                'latitude' => $lcp->latitude !== null ? (float) $lcp->latitude : null,
                'longitude' => $lcp->longitude !== null ? (float) $lcp->longitude : null,
                'parentId' => (string) $lcp->olt_id,
                'parent' => $lcp->olt?->olt_name ?? 'OLT not assigned',
                'detail' => "Frame {$lcp->frame} · Slot {$lcp->slot} · Port {$lcp->port}",
                'address' => $lcp->address ?: 'No address recorded',
                'capacity' => "{$lcp->naps_count} / {$lcp->max_naps} connected NAPs",
                'connections' => $lcp->naps_count,
                'status' => $lcp->status,
            ]);

        $naps = Nap::query()
            ->with('lcp.olt')
            ->withCount([
                'subscribers as assigned_ports_count' => fn (Builder $query) => $query
                    ->whereNotNull('nap_port')
                    ->whereNull('port_freed_at')
                    ->where('status', '!=', 'DISCONNECTED'),
            ])
            ->get()
            ->map(fn (Nap $nap): array => [
                'id' => (string) $nap->getKey(),
                'type' => 'NAP',
                'name' => $nap->nap_name,
                'latitude' => $nap->latitude !== null ? (float) $nap->latitude : null,
                'longitude' => $nap->longitude !== null ? (float) $nap->longitude : null,
                'parentId' => (string) $nap->lcp_id,
                'parent' => $nap->lcp?->lcp_name ?? 'LCP not assigned',
                'detail' => $nap->lcp?->olt?->olt_name
                    ? "OLT: {$nap->lcp->olt->olt_name} · LCP port {$nap->lcp_port}"
                    : "LCP port {$nap->lcp_port}",
                'address' => $nap->address ?: 'No address recorded',
                'capacity' => "{$nap->assigned_ports_count} / {$nap->max_subscribers} ports used",
                'connections' => $nap->assigned_ports_count,
                'capacityFull' => $nap->assigned_ports_count >= $nap->max_subscribers,
                'capacityNearFull' => $nap->max_subscribers > 0
                    && $nap->assigned_ports_count < $nap->max_subscribers
                    && ($nap->assigned_ports_count / $nap->max_subscribers) >= 0.8,
                'status' => $nap->status,
            ]);

        $subscribers = Subscriber::query()
            ->with('nap')
            ->get()
            ->map(fn (Subscriber $subscriber): array => [
                'id' => (string) $subscriber->getKey(),
                'type' => 'Subscriber',
                'name' => $subscriber->subscriber_name,
                'latitude' => $subscriber->latitude !== null ? (float) $subscriber->latitude : null,
                'longitude' => $subscriber->longitude !== null ? (float) $subscriber->longitude : null,
                'parentId' => $subscriber->nap_id ? (string) $subscriber->nap_id : null,
                'parent' => $subscriber->nap?->nap_name ?? 'NAP not assigned',
                'detail' => $subscriber->nap_port !== null
                    ? "NAP port {$subscriber->nap_port}"
                    : 'NAP port not assigned',
                'address' => $subscriber->subscriber_address ?: 'No address recorded',
                'capacity' => 'Subscriber connection',
                'connections' => 0,
                'status' => $subscriber->status,
            ]);

        $withoutCoordinates = static fn (Builder $query): Builder => $query
            ->where(fn (Builder $query) => $query->whereNull('latitude')->orWhereNull('longitude'));
        $locations = $olts->concat($lcps)->concat($naps)->concat($subscribers)->values();

        return [
            'locations' => $locations,
            'mappedLocationCount' => $locations->filter(
                fn (array $location): bool => $location['latitude'] !== null && $location['longitude'] !== null,
            )->count(),
            'oltCount' => Olt::query()->count(),
            'lcpCount' => Lcp::query()->count(),
            'napCount' => Nap::query()->count(),
            'subscriberCount' => Subscriber::query()->count(),
            'unmappedOltCount' => $withoutCoordinates(Olt::query())->count(),
            'unmappedLcpCount' => $withoutCoordinates(Lcp::query())->count(),
            'unmappedNapCount' => $withoutCoordinates(Nap::query())->count(),
            'unmappedSubscriberCount' => $withoutCoordinates(Subscriber::query())->count(),
        ];
    }
}
