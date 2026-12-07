<?php

namespace Database\Seeders;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Subscriber;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NetworkCapacityDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $olts = Olt::query()->where('status', 'ACTIVE')->with('device')->orderBy('olt_name')->get();
            $oltLocations = [];

            foreach ($olts as $index => $olt) {
                $oltLatitude = $olt->latitude === null ? 6.91 + ($index * 0.003) : (float) $olt->latitude;
                $oltLongitude = $olt->longitude === null ? 122.085 + ($index * 0.003) : (float) $olt->longitude;
                $oltLocations[(string) $olt->getKey()] = [$oltLatitude, $oltLongitude];

                $maxLcpCount = min(
                    (int) $olt->total_ports,
                    (int) $olt->total_frames * (int) $olt->slots_per_frame * (int) $olt->ports_per_slot,
                );
                $activeLcpCount = Lcp::query()->where('olt_id', $olt->getKey())->count();
                $existingPorts = Lcp::withTrashed()->where('olt_id', $olt->getKey())->get()
                    ->mapWithKeys(fn (Lcp $lcp): array => [
                        $lcp->frame.'-'.$lcp->slot.'-'.$lcp->port => $lcp,
                    ]);

                $linearPort = 0;
                for ($frame = 0; $frame < $olt->total_frames; $frame++) {
                    for ($slot = 1; $slot <= $olt->slots_per_frame; $slot++) {
                        for ($port = 0; $port < $olt->ports_per_slot; $port++) {
                            $portKey = $frame.'-'.$slot.'-'.$port;
                            if ($existingPorts->has($portKey)) {
                                $existingLcp = $existingPorts->get($portKey);
                                $legacyNamePrefix = 'Demo '.$olt->olt_name.' LCP F';
                                if (! $existingLcp->trashed() && str_starts_with($existingLcp->lcp_name, $legacyNamePrefix)) {
                                    $existingLcp->update(['lcp_name' => $this->lcpName($olt, $linearPort + 1)]);
                                }
                                $linearPort++;

                                continue;
                            }

                            if ($activeLcpCount >= $maxLcpCount) {
                                $linearPort++;

                                continue;
                            }

                            $row = intdiv($linearPort, 8);
                            $column = ($linearPort % 8) - 3.5;
                            Lcp::query()->create([
                                'olt_id' => $olt->getKey(),
                                'frame' => $frame,
                                'slot' => $slot,
                                'port' => $port,
                                'lcp_name' => $this->lcpName($olt, $linearPort + 1),
                                'address' => $olt->location,
                                'latitude' => $oltLatitude + ($row * 0.0012),
                                'longitude' => $oltLongitude + ($column * 0.0012),
                                'max_naps' => 8,
                                'status' => 'ACTIVE',
                            ]);
                            $existingPorts->put($portKey, true);
                            $activeLcpCount++;
                            $linearPort++;
                        }
                    }
                }
            }

            $activeLcps = Lcp::query()->where('status', 'ACTIVE')->with('olt')->orderBy('lcp_id')->get();
            foreach ($activeLcps as $lcp) {
                $existingNaps = Nap::withTrashed()->where('lcp_id', $lcp->getKey())->get();
                $occupiedPorts = $existingNaps->pluck('lcp_port')->map(fn ($port): int => (int) $port)->all();
                $usedNumbers = $existingNaps->pluck('nap_number')->map(fn ($number): int => (int) $number)->all();
                $activeNapCount = $lcp->naps()->count();
                $subscriberCapacity = $lcp->max_naps === 4 ? 16 : 8;
                $oltCoordinates = $oltLocations[(string) $lcp->olt_id] ?? [6.91, 122.085];
                $lcpLatitude = $lcp->latitude === null ? $oltCoordinates[0] : (float) $lcp->latitude;
                $lcpLongitude = $lcp->longitude === null ? $oltCoordinates[1] : (float) $lcp->longitude;
                $lcpOrdinal = (((int) $lcp->frame * (int) $lcp->olt->slots_per_frame + ((int) $lcp->slot - 1)) * (int) $lcp->olt->ports_per_slot) + (int) $lcp->port + 1;

                foreach ($existingNaps as $existingNap) {
                    if (! $existingNap->trashed() && str_starts_with($existingNap->nap_name, 'Demo NAP Demo ')) {
                        $existingNap->update(['nap_name' => $this->napName($lcp, $lcpOrdinal, (int) $existingNap->nap_number)]);
                    }
                }

                for ($port = 0; $port < $lcp->max_naps && $activeNapCount < $lcp->max_naps; $port++) {
                    if (in_array($port, $occupiedPorts, true)) {
                        continue;
                    }

                    $napNumber = 1;
                    while (in_array($napNumber, $usedNumbers, true)) {
                        $napNumber++;
                    }
                    $latitudeOffset = (($port % 4) - 1.5) * 0.00025;
                    $longitudeOffset = ((intdiv($port, 4) % 2) === 0 ? -1 : 1) * 0.0003;
                    $nap = Nap::query()->create([
                        'lcp_id' => $lcp->getKey(),
                        'nap_number' => $napNumber,
                        'nap_name' => $this->napName($lcp, $lcpOrdinal, $napNumber),
                        'lcp_port' => $port,
                        'address' => $lcp->address ?: $lcp->olt?->location,
                        'latitude' => $lcpLatitude + $latitudeOffset,
                        'longitude' => $lcpLongitude + $longitudeOffset,
                        'max_subscribers' => $subscriberCapacity,
                        'status' => 'ACTIVE',
                    ]);
                    $existingNaps->push($nap);
                    $occupiedPorts[] = $port;
                    $usedNumbers[] = $napNumber;
                    $activeNapCount++;
                }
            }

            Subscriber::query()
                ->where('subscriber_name', 'like', 'Network Demo Subscriber %')
                ->update(['subscriber_name' => DB::raw("CONCAT('Demo Subscriber ', account_no)")]);

            $usedAccountNumbers = array_fill_keys(
                Subscriber::withTrashed()->whereNotNull('account_no')->pluck('account_no')->map(fn ($number): string => (string) $number)->all(),
                true,
            );
            $nextAccountNumber = 700000;
            $newSubscriberRows = [];
            $napRecords = Nap::query()->where('status', 'ACTIVE')->with('lcp.olt')->orderBy('nap_id')->get();

            foreach ($napRecords as $nap) {
                $capacity = (int) $nap->max_subscribers;
                if ($capacity < 1) {
                    continue;
                }

                $currentSubscribers = Subscriber::query()->where('nap_id', $nap->getKey())->count();
                $occupiedSubscriberPorts = Subscriber::withTrashed()
                    ->where('nap_id', $nap->getKey())
                    ->whereNotNull('nap_port')
                    ->pluck('nap_port')
                    ->map(fn ($port): int => (int) $port)
                    ->all();
                $remainingCapacity = max(0, $capacity - $currentSubscribers);
                $subscriberLatitude = $nap->latitude === null
                    ? ($nap->lcp?->latitude === null ? $nap->lcp?->olt?->latitude : $nap->lcp->latitude)
                    : $nap->latitude;
                $subscriberLongitude = $nap->longitude === null
                    ? ($nap->lcp?->longitude === null ? $nap->lcp?->olt?->longitude : $nap->lcp->longitude)
                    : $nap->longitude;
                $subscriberAddress = $nap->address ?: $nap->lcp?->address ?: $nap->lcp?->olt?->location;

                for ($port = 0; $port < $capacity && $remainingCapacity > 0; $port++) {
                    if (in_array($port, $occupiedSubscriberPorts, true)) {
                        continue;
                    }

                    while (isset($usedAccountNumbers[(string) $nextAccountNumber])) {
                        $nextAccountNumber++;
                    }
                    if ($nextAccountNumber > 999999) {
                        break;
                    }

                    $accountNumber = str_pad((string) $nextAccountNumber, 6, '0', STR_PAD_LEFT);
                    $usedAccountNumbers[$accountNumber] = true;
                    $newSubscriberRows[] = [
                        'subscriber_id' => (string) Str::ulid(),
                        'account_no' => $accountNumber,
                        'nap_id' => $nap->getKey(),
                        'nap_port' => $port,
                        'original_port' => $port,
                        'subscriber_name' => 'Demo Subscriber '.$accountNumber,
                        'subscriber_phone' => '09'.str_pad((string) $nextAccountNumber, 9, '0', STR_PAD_LEFT),
                        'subscriber_email' => 'demo.network.'.$nap->getKey().'.'.$port.'@example.test',
                        'subscriber_address' => $subscriberAddress,
                        'activation_date' => now()->subDays($nextAccountNumber % 365)->toDateString(),
                        'status' => 'ACTIVE',
                        'latitude' => $subscriberLatitude,
                        'longitude' => $subscriberLongitude,
                        'subscription_start_date' => now()->subDays($nextAccountNumber % 365)->toDateString(),
                        'billing_frequency' => 'monthly',
                        'payment_terms' => 'prepaid',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $occupiedSubscriberPorts[] = $port;
                    $nextAccountNumber++;
                    $remainingCapacity--;
                }
            }

            foreach (array_chunk($newSubscriberRows, 500) as $subscriberBatch) {
                Subscriber::query()->insert($subscriberBatch);
            }
        });
    }

    private function lcpName(Olt $olt, int $ordinal): string
    {
        $code = match ($olt->olt_name) {
            'Demo OLT X7' => 'X7',
            'Demo OLT X2' => 'X2',
            'ZAM OLT 1' => 'ZAM1',
            'ZAM OLT 2' => 'ZAM2',
            default => Str::upper(Str::slug($olt->olt_name, '')),
        };

        return mb_substr('Demo LCP '.$code.'-'.str_pad((string) $ordinal, 2, '0', STR_PAD_LEFT), 0, 100);
    }

    private function napName(Lcp $lcp, int $lcpOrdinal, int $napNumber): string
    {
        $oltNumber = match ($lcp->olt?->olt_name) {
            'Demo OLT X7' => 1,
            'Demo OLT X2' => 2,
            'ZAM OLT 1' => 3,
            'ZAM OLT 2' => 4,
            default => Str::upper(Str::slug($lcp->olt?->olt_name ?? 'Network', '')),
        };

        return mb_substr('Demo NAP '.$oltNumber.'-'.$lcpOrdinal.'-'.$napNumber, 0, 100);
    }
}
