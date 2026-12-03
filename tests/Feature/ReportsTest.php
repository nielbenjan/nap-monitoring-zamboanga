<?php

namespace Tests\Feature;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_summarizes_network_records_without_billing_tables(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 2)->startOfDay());
        $this->createNetworkRecords();

        $response = $this->actingAs(User::query()->where('role', 'ADMIN')->firstOrFail())
            ->get(route('reports.index', ['period' => 'monthly', 'date' => '2026-12-02']));

        $response->assertOk()
            ->assertViewHas('metrics', function (array $metrics): bool {
                return $metrics['subscribers'] === 1
                    && $metrics['olts'] === 1
                    && $metrics['lcps'] === 1
                    && $metrics['naps'] === 1;
            })
            ->assertSee('New subscribers')
            ->assertSee('New OLTs')
            ->assertDontSee('Invoices issued')
            ->assertDontSee('Payments collected');
    }

    public function test_report_pdf_contains_network_activity(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 2)->startOfDay());
        $this->createNetworkRecords();

        $response = $this->actingAs(User::query()->where('role', 'ADMIN')->firstOrFail())
            ->get(route('reports.download', ['period' => 'daily', 'date' => '2026-12-02']));

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
        $this->assertStringContainsString('New NAPs: 1', $response->getContent());
        $this->assertStringNotContainsString('Payments collected', $response->getContent());
    }

    private function createNetworkRecords(): void
    {
        $admin = User::factory()->create([
            'role' => 'ADMIN',
            'is_active' => true,
        ]);

        $olt = Olt::query()->create([
            'olt_name' => 'TEST-OLT-01',
            'olt_ip' => '192.0.2.1',
            'location' => 'Zamboanga City',
            'total_frames' => 1,
            'slots_per_frame' => 7,
            'ports_per_slot' => 16,
            'total_ports' => 112,
            'status' => 'ACTIVE',
            'user_id' => $admin->getKey(),
        ]);

        $lcp = Lcp::query()->create([
            'olt_id' => $olt->getKey(),
            'frame' => 0,
            'slot' => 1,
            'port' => 0,
            'lcp_name' => 'TEST-LCP-01',
            'max_naps' => 8,
            'status' => 'ACTIVE',
            'user_id' => $admin->getKey(),
        ]);

        $nap = Nap::query()->create([
            'lcp_id' => $lcp->getKey(),
            'nap_number' => 1,
            'nap_name' => 'TEST-NAP-01',
            'lcp_port' => 1,
            'max_subscribers' => 8,
            'status' => 'ACTIVE',
            'user_id' => $admin->getKey(),
        ]);

        Subscriber::query()->create([
            'subscriber_name' => 'Test Subscriber',
            'nap_id' => $nap->getKey(),
            'status' => 'ACTIVE',
            'billing_frequency' => 'monthly',
            'payment_terms' => 'prepaid',
            'user_id' => $admin->getKey(),
        ]);
    }
}
