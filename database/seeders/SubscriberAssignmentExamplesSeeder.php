<?php

namespace Database\Seeders;

use App\Models\Modem;
use App\Models\Package;
use Illuminate\Database\Seeder;

class SubscriberAssignmentExamplesSeeder extends Seeder
{
    public function run(): void
    {
        Modem::query()->firstOrCreate(
            ['serial_number' => 'DEMO-MODEM-0004'],
            [
                'model' => 'TP-Link XZ000-G3',
                'mac_address' => '02:00:00:00:00:04',
                'ip_address' => '192.168.1.204',
                'status' => 'Available',
                'current_location' => 'Central Warehouse',
                'notes' => 'Example modem available for subscriber assignment.',
            ],
        );

        foreach ([
            [
                'name' => 'Demo Fiber 50 Mbps',
                'speed' => '50 Mbps',
                'price' => 999.00,
                'description' => 'Example entry-level fiber package.',
                'status' => true,
            ],
            [
                'name' => 'Demo Fiber 300 Mbps',
                'speed' => '300 Mbps',
                'price' => 1999.00,
                'description' => 'Example high-speed fiber package.',
                'status' => true,
            ],
        ] as $packageData) {
            Package::query()->firstOrCreate(
                ['name' => $packageData['name']],
                $packageData,
            );
        }

        $modem = Modem::query()->where('serial_number', 'DEMO-MODEM-0004')->firstOrFail();
        $modem->packages()->syncWithoutDetaching(Package::query()->where('status', true)->pluck('package_id'));
    }
}
