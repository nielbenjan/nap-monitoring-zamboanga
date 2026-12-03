<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Olt;
use Illuminate\View\View;

class NetworkMapController extends Controller
{
    public function index(): View
    {
        $olts = Olt::query()
            ->with(['device', 'lcps.naps'])
            ->withCount('lcps')
            ->orderBy('olt_name')
            ->get()
            ->map(fn (Olt $olt): array => [
                'id' => (string) $olt->getKey(),
                'name' => $olt->olt_name,
                'ip' => $olt->olt_ip,
                'location' => $olt->location,
                'lat' => $olt->latitude === null ? null : (float) $olt->latitude,
                'lng' => $olt->longitude === null ? null : (float) $olt->longitude,
                'status' => strtolower($olt->status),
                'totalPorts' => $olt->total_ports,
                'frames' => $olt->total_frames,
                'slotsPerFrame' => $olt->slots_per_frame,
                'portsPerSlot' => $olt->ports_per_slot,
                'deviceModel' => $olt->device?->device_model,
                'manufacturer' => $olt->device?->manufacturer,
                'lcpCount' => $olt->lcps_count,
                'napCount' => $olt->lcps->sum(fn (Lcp $lcp): int => $lcp->naps->count()),
                'lcpCoordinates' => $olt->lcps
                    ->filter(fn (Lcp $lcp): bool => $lcp->latitude !== null && $lcp->longitude !== null)
                    ->map(fn (Lcp $lcp): array => [(float) $lcp->latitude, (float) $lcp->longitude])
                    ->values(),
            ]);
        $lcps = Lcp::query()
            ->with('olt')
            ->withCount('naps')
            ->orderBy('lcp_name')
            ->get()
            ->map(fn (Lcp $lcp): array => [
                'id' => (string) $lcp->getKey(),
                'name' => $lcp->lcp_name,
                'oltId' => (string) $lcp->olt_id,
                'oltName' => $lcp->olt?->olt_name,
                'oltIp' => $lcp->olt?->olt_ip,
                'oltLocation' => $lcp->olt?->location,
                'frame' => $lcp->frame,
                'slot' => $lcp->slot,
                'port' => $lcp->port,
                'address' => $lcp->address,
                'lat' => $lcp->latitude === null ? null : (float) $lcp->latitude,
                'lng' => $lcp->longitude === null ? null : (float) $lcp->longitude,
                'maxNaps' => $lcp->max_naps,
                'napCount' => $lcp->naps_count,
                'status' => strtolower($lcp->status),
            ]);
        $naps = Nap::query()
            ->with(['lcp.olt'])
            ->withCount('subscribers')
            ->orderBy('nap_name')
            ->get()
            ->map(fn (Nap $nap): array => [
                'id' => (string) $nap->getKey(),
                'name' => $nap->nap_name,
                'number' => $nap->nap_number,
                'lcpId' => (string) $nap->lcp_id,
                'lcpName' => $nap->lcp?->lcp_name,
                'oltId' => (string) ($nap->lcp?->olt_id ?? ''),
                'oltName' => $nap->lcp?->olt?->olt_name,
                'oltIp' => $nap->lcp?->olt?->olt_ip,
                'oltLocation' => $nap->lcp?->olt?->location,
                'lcpPort' => $nap->lcp_port,
                'address' => $nap->address,
                'lat' => $nap->latitude === null ? null : (float) $nap->latitude,
                'lng' => $nap->longitude === null ? null : (float) $nap->longitude,
                'capacity' => $nap->max_subscribers,
                'subscriberCount' => $nap->subscribers_count,
                'status' => strtolower($nap->status),
            ]);

        return view('network-map', [
            'mapOlts' => $olts,
            'mapLcps' => $lcps,
            'mapNaps' => $naps,
            'mapCounts' => [
                'olts' => $olts->count(),
                'lcps' => $lcps->count(),
                'naps' => $naps->count(),
            ],
        ]);
    }
}
