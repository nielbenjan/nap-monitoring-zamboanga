<?php

namespace Tests\Feature;

use App\Filament\Resources\Modems\ModemInventoryWriter;
use App\Http\Controllers\SubscriberController;
use App\Models\Modem;
use App\Models\Package;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FilamentAssignmentSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_multiple_modem_package_pairs_sync_and_release_with_subscriber_updates(): void
    {
        $packageOne = $this->createPackage('Fiber 100');
        $packageTwo = $this->createPackage('Fiber 200');
        $modemOne = $this->createModem('DEMO-MODEM-1001', $packageOne);
        $modemTwo = $this->createModem('DEMO-MODEM-1002', $packageTwo);
        $subscriber = Subscriber::query()->create([
            'subscriber_name' => 'Assignment Sync Subscriber',
            'subscriber_email' => 'assignment-sync@example.test',
            'status' => 'ACTIVE',
            'billing_frequency' => 'monthly',
            'payment_terms' => 'prepaid',
        ]);

        $this->syncServices($subscriber, [
            ['modem_id' => $modemOne->getKey(), 'package_id' => $packageOne->getKey()],
            ['modem_id' => $modemTwo->getKey(), 'package_id' => $packageTwo->getKey()],
        ]);

        $this->assertDatabaseCount('subscriber_modem_assignments', 2);
        $this->assertDatabaseCount('subscriber_package_assignments', 2);
        $this->assertSame('In Use', $modemOne->fresh()->status);
        $this->assertSame('In Use', $modemTwo->fresh()->status);
        $this->assertDatabaseHas('subscriber_package_assignments', [
            'subscriber_id' => $subscriber->getKey(),
            'package_id' => $packageOne->getKey(),
            'modem_id' => $modemOne->getKey(),
        ]);
        $this->assertDatabaseHas('subscriber_package_assignments', [
            'subscriber_id' => $subscriber->getKey(),
            'package_id' => $packageTwo->getKey(),
            'modem_id' => $modemTwo->getKey(),
        ]);

        $this->syncServices($subscriber, [
            ['modem_id' => $modemTwo->getKey(), 'package_id' => $packageTwo->getKey()],
        ]);

        $this->assertDatabaseCount('subscriber_package_assignments', 1);
        $this->assertSame('Available', $modemOne->fresh()->status);
        $this->assertSame('In Use', $modemTwo->fresh()->status);
        $this->assertNotNull($subscriber->modemAssignments()->where('modem_id', $modemOne->getKey())->firstOrFail()->released_at);
    }

    private function createPackage(string $name): Package
    {
        return Package::query()->create([
            'name' => $name,
            'speed' => '100 Mbps',
            'price' => 1499,
            'status' => true,
        ]);
    }

    private function createModem(string $serialNumber, Package $package): Modem
    {
        return app(ModemInventoryWriter::class)->create([
            'serial_number' => $serialNumber,
            'model' => 'Demo Router',
            'status' => 'Available',
            'packages' => [$package->getKey()],
        ]);
    }

    /** @param array<int, array{modem_id: string, package_id: string}> $services */
    private function syncServices(Subscriber $subscriber, array $services): void
    {
        DB::transaction(function () use ($subscriber, $services): void {
            $data = [
                'status' => 'ACTIVE',
                'nap_id' => null,
                'services' => $services,
            ];

            app(SubscriberController::class)->synchronizeAssignments($data, $subscriber);
            $subscriber->update($data);
        });
    }
}
