<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Lcp;
use App\Models\Modem;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Subscriber;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(SubscriberAssignmentExamplesSeeder::class);

        foreach ([
            [
                'serial_number' => 'DEMO-MODEM-0001',
                'model' => 'Huawei HG8245H',
                'mac_address' => '02:00:00:00:00:01',
                'ip_address' => '192.168.1.201',
                'status' => 'Available',
                'current_location' => 'Gingoog Warehouse',
                'notes' => 'Example modem inventory record.',
            ],
            [
                'serial_number' => 'DEMO-MODEM-0002',
                'model' => 'ZTE F660',
                'mac_address' => '02:00:00:00:00:02',
                'ip_address' => '192.168.1.202',
                'status' => 'Available',
                'current_location' => 'Central Warehouse',
                'notes' => 'Example modem inventory record.',
            ],
            [
                'serial_number' => 'DEMO-MODEM-0003',
                'model' => 'Huawei EG8145V5',
                'mac_address' => '02:00:00:00:00:03',
                'ip_address' => '192.168.1.203',
                'status' => 'Repair',
                'current_location' => 'Repair Bench',
                'notes' => 'Example modem awaiting inspection.',
            ],
        ] as $modemData) {
            Modem::query()->firstOrCreate(
                ['serial_number' => $modemData['serial_number']],
                $modemData,
            );
        }

        $examplePackageIds = Package::query()->where('status', true)->pluck('package_id');
        Modem::query()
            ->whereIn('serial_number', ['DEMO-MODEM-0001', 'DEMO-MODEM-0002', 'DEMO-MODEM-0004'])
            ->get()
            ->each(fn (Modem $modem) => $modem->packages()->syncWithoutDetaching($examplePackageIds));

        $network = [
            [
                'name' => 'Demo OLT X7',
                'device' => 'OLT-X7',
                'ip' => '192.0.2.101',
                'location' => 'Central Zamboanga City',
                'coordinates' => [6.904565, 122.076419],
                'lcps' => [
                    ['name' => 'Demo LCP X7-01', 'slot' => 1, 'port' => 0, 'naps' => 4, 'offset' => [0.0020, 0.0020]],
                    ['name' => 'Demo LCP X7-02', 'slot' => 1, 'port' => 1, 'naps' => 8, 'offset' => [-0.0020, 0.0020]],
                ],
            ],
            [
                'name' => 'Demo OLT X2',
                'device' => 'OLT-X2',
                'ip' => '192.0.2.102',
                'location' => 'East Zamboanga City',
                'coordinates' => [6.910000, 122.085000],
                'lcps' => [
                    ['name' => 'Demo LCP X2-01', 'slot' => 1, 'port' => 0, 'naps' => 4, 'offset' => [0.0015, 0.0015]],
                    ['name' => 'Demo LCP X2-02', 'slot' => 1, 'port' => 1, 'naps' => 8, 'offset' => [-0.0015, 0.0015]],
                ],
            ],
        ];

        foreach ($network as $oltIndex => $oltData) {
            $device = Device::query()->where('device_code', $oltData['device'])->firstOrFail();
            $olt = Olt::query()->firstOrCreate(
                ['olt_name' => $oltData['name']],
                [
                    'device_id' => $device->getKey(),
                    'olt_ip' => $oltData['ip'],
                    'location' => $oltData['location'],
                    'latitude' => $oltData['coordinates'][0],
                    'longitude' => $oltData['coordinates'][1],
                    'total_frames' => 1,
                    'slots_per_frame' => (int) $device->default_slots_per_frame,
                    'ports_per_slot' => 16,
                    'total_ports' => (int) $device->default_slots_per_frame * 16,
                    'status' => 'ACTIVE',
                ],
            );

            foreach ($oltData['lcps'] as $lcpIndex => $lcpData) {
                $lcpLatitude = $oltData['coordinates'][0] + $lcpData['offset'][0];
                $lcpLongitude = $oltData['coordinates'][1] + $lcpData['offset'][1];
                $lcp = Lcp::query()->firstOrCreate(
                    ['lcp_name' => $lcpData['name']],
                    [
                        'olt_id' => $olt->getKey(),
                        'frame' => 0,
                        'slot' => $lcpData['slot'],
                        'port' => $lcpData['port'],
                        'address' => $oltData['location'],
                        'latitude' => $lcpLatitude,
                        'longitude' => $lcpLongitude,
                        'max_naps' => $lcpData['naps'],
                        'status' => 'ACTIVE',
                    ],
                );

                $napCapacity = $lcpData['naps'] === 4 ? 16 : 8;
                $napCount = min(2, $lcpData['naps']);

                for ($napIndex = 0; $napIndex < $napCount; $napIndex++) {
                    $napNumber = $napIndex + 1;
                    $nap = Nap::query()->firstOrCreate(
                        ['lcp_id' => $lcp->getKey(), 'nap_number' => $napNumber],
                        [
                            'nap_name' => 'Demo NAP '.($oltIndex + 1).'-'.($lcpIndex + 1).'-'.$napNumber,
                            'lcp_port' => $napIndex,
                            'address' => $oltData['location'].' service area '.($napNumber),
                            'latitude' => $lcpLatitude + (($napIndex === 0 ? 1 : -1) * 0.0006),
                            'longitude' => $lcpLongitude + 0.0006,
                            'max_subscribers' => $napCapacity,
                            'status' => 'ACTIVE',
                        ],
                    );

                    for ($subscriberIndex = 0; $subscriberIndex < min(4, $napCapacity); $subscriberIndex++) {
                        $subscriberNumber = ($oltIndex * 100) + ($lcpIndex * 20) + ($napIndex * 5) + $subscriberIndex + 1;
                        Subscriber::query()->firstOrCreate(
                            ['subscriber_email' => 'demo.subscriber.'.$subscriberNumber.'@example.test'],
                            [
                                'account_no' => str_pad((string) $subscriberNumber, 6, '0', STR_PAD_LEFT),
                                'nap_id' => $nap->getKey(),
                                'nap_port' => $subscriberIndex,
                                'original_port' => $subscriberIndex,
                                'subscriber_name' => 'Demo Subscriber '.$subscriberNumber,
                                'subscriber_phone' => '090000'.str_pad((string) $subscriberNumber, 4, '0', STR_PAD_LEFT),
                                'subscriber_address' => $nap->address,
                                'latitude' => $nap->latitude,
                                'longitude' => $nap->longitude,
                                'activation_date' => now()->subDays($subscriberNumber)->toDateString(),
                                'subscription_start_date' => now()->subDays($subscriberNumber)->toDateString(),
                                'status' => 'ACTIVE',
                                'billing_frequency' => 'monthly',
                                'payment_terms' => 'prepaid',
                            ],
                        );
                    }
                }
            }
        }

        $this->call(NetworkCapacityDemoSeeder::class);
    }
}
