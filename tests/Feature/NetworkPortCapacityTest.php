<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NetworkPortCapacityTest extends TestCase
{
    use RefreshDatabase;

    public function test_olt_model_sets_the_slot_and_port_capacity(): void
    {
        $admin = $this->createAdmin();

        foreach ([['OLT-X7', 7, 112], ['OLT-X2', 2, 32]] as [$code, $slots, $capacity]) {
            $device = Device::query()->where('device_code', $code)->firstOrFail();
            $this->actingAs($admin)->post(route('olts.store'), [
                'name' => $code,
                'ip' => $code === 'OLT-X7' ? '192.0.2.71' : '192.0.2.72',
                'location' => 'Zamboanga City',
                'latitude' => '6.92123400',
                'longitude' => '122.07987600',
                'version' => $code === 'OLT-X7' ? 'X7' : 'X2',
                'status' => 'ACTIVE',
            ])->assertRedirect();

            $olt = Olt::query()->where('olt_name', $code)->firstOrFail();
            $this->assertSame(1, $olt->total_frames);
            $this->assertSame($slots, $olt->slots_per_frame);
            $this->assertSame(16, $olt->ports_per_slot);
            $this->assertSame($capacity, $olt->total_ports);
        }
    }

    public function test_olt_form_offers_x7_and_x2_as_explicit_version_choices(): void
    {
        $this->actingAs($this->createAdmin())
            ->get(route('olts.index'))
            ->assertOk()
            ->assertSee('OLT version *')
            ->assertSee('value="X7"', false)
            ->assertSee('value="X2"', false)
            ->assertSee('value="X7" data-slots="7" data-capacity="112"', false)
            ->assertSee('value="X2" data-slots="2" data-capacity="32"', false)
            ->assertSee('olt-capacity-preview');
    }

    public function test_olt_version_choices_work_even_before_model_rows_are_seeded(): void
    {
        $admin = $this->createAdmin();
        Device::query()->whereIn('device_code', ['OLT-X7', 'OLT-X2'])->delete();

        $this->actingAs($admin)
            ->get(route('olts.index'))
            ->assertOk()
            ->assertSee('olt-device-input');

        $this->post(route('olts.store'), [
            'name' => 'OLT before model seed',
            'ip' => '192.0.2.73',
            'location' => 'Zamboanga City',
            'latitude' => '6.92123400',
            'longitude' => '122.07987600',
            'version' => 'X2',
            'status' => 'ACTIVE',
        ])->assertRedirect();

        $olt = Olt::query()->where('olt_name', 'OLT before model seed')->firstOrFail();
        $this->assertSame('X2', $olt->device?->device_model);
        $this->assertSame(2, $olt->slots_per_frame);
        $this->assertSame(32, $olt->total_ports);
    }

    public function test_olt_status_toggle_persists_and_updates_the_editor(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);

        $this->actingAs($admin)->patch(route('olts.status', $olt))->assertRedirect();
        $this->assertSame('INACTIVE', $olt->fresh()->status);
        $this->assertSame($admin->getKey(), $olt->fresh()->updated_by);

        $this->patch(route('olts.status', $olt))->assertRedirect();
        $this->assertSame('ACTIVE', $olt->fresh()->status);
    }

    public function test_olt_search_filters_records_and_add_lcp_action_opens_selected_olt(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $otherOlt = Olt::query()->create([
            'olt_name' => 'Other OLT',
            'device_id' => Device::query()->where('device_code', 'OLT-X2')->value('device_id'),
            'olt_ip' => '192.0.2.91',
            'location' => 'Other branch',
            'total_frames' => 1,
            'slots_per_frame' => 2,
            'ports_per_slot' => 16,
            'total_ports' => 32,
            'status' => 'ACTIVE',
            'user_id' => $admin->getKey(),
        ]);

        $this->actingAs($admin)
            ->get(route('olts.index', ['search' => $olt->olt_name]))
            ->assertOk()
            ->assertSee($olt->olt_name)
            ->assertDontSee($otherOlt->olt_name)
            ->assertSee(route('lcps.index', ['add_olt' => $olt->getKey()]));

        $this->get(route('lcps.index', ['add_olt' => $olt->getKey()]))
            ->assertOk()
            ->assertSee("openForm(null, '".$olt->getKey()."'", false);
    }

    public function test_lcp_status_toggle_and_inline_details_work(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $lcp = Lcp::query()->create([
            'olt_id' => $olt->getKey(),
            'frame' => 0,
            'slot' => 1,
            'port' => 0,
            'lcp_name' => 'Expandable LCP',
            'max_naps' => 8,
            'status' => 'ACTIVE',
            'user_id' => $admin->getKey(),
        ]);

        $this->actingAs($admin)->patch(route('lcps.status', $lcp))->assertRedirect();
        $this->assertSame('INACTIVE', $lcp->fresh()->status);

        $this->get(route('lcps.index'))
            ->assertOk()
            ->assertSee('data-assigned-ports="0:1:0:'.$lcp->getKey().'"', false)
            ->assertSee('OLT to LCP connections')
            ->assertSee('data-olt-toggle', false)
            ->assertSee('connected-lcps-'.$olt->getKey(), false)
            ->assertSee('Zamboanga City')
            ->assertSee('data-lcp-toggle', false)
            ->assertSee('lcp-details-'.$lcp->getKey(), false)
            ->assertSee('Slot / OLT port')
            ->assertDontSee('id="lcp-frame"', false)
            ->assertSee('Slot (1 to 7)')
            ->assertSee('Expandable LCP')
            ->assertSee('hidden', false);
    }

    public function test_lcp_capacity_derives_nap_and_subscriber_capacity_with_zero_based_ports(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $lcps = [];

        foreach ([4, 8] as $index => $capacity) {
            $this->actingAs($admin)->post(route('lcps.store'), [
                'olt' => $olt->getKey(),
                'name' => 'LCP '.$capacity,
                'frame' => 0,
                'slot' => 1,
                'port' => $index,
                'naps' => $capacity,
                'status' => 'ACTIVE',
            ])->assertRedirect();
            $lcps[$capacity] = Lcp::query()->where('lcp_name', 'LCP '.$capacity)->firstOrFail();
        }

        $naps = [];
        foreach ([4 => 16, 8 => 8] as $lcpCapacity => $subscriberCapacity) {
            $this->actingAs($admin)->post(route('naps.store'), [
                'lcp_id' => $lcps[$lcpCapacity]->getKey(),
                'nap_number' => 1,
                'nap_name' => 'NAP '.$lcpCapacity,
                'lcp_port' => 0,
                'max_subscribers' => 999,
                'status' => 'ACTIVE',
            ])->assertRedirect();

            $naps[$lcpCapacity] = Nap::query()->where('nap_name', 'NAP '.$lcpCapacity)->firstOrFail();
            $this->assertSame(0, $naps[$lcpCapacity]->lcp_port);
            $this->assertSame($subscriberCapacity, $naps[$lcpCapacity]->max_subscribers);
        }

        $this->actingAs($admin)->post(route('subscribers.store'), [
            'subscriber_name' => 'Zero Port Subscriber',
            'nap_id' => $naps[4]->getKey(),
            'billing_frequency' => 'monthly',
            'payment_terms' => 'prepaid',
            'status' => 'ACTIVE',
        ])->assertRedirect();

        $subscriber = Subscriber::query()->where('subscriber_name', 'Zero Port Subscriber')->firstOrFail();
        $this->assertSame(0, $subscriber->nap_port);
    }

    public function test_created_subscriber_is_saved_and_visible_on_the_unfiltered_list(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $lcp = Lcp::query()->create([
            'olt_id' => $olt->getKey(),
            'frame' => 0,
            'slot' => 1,
            'port' => 0,
            'lcp_name' => 'Subscriber visibility LCP',
            'max_naps' => 4,
            'status' => 'ACTIVE',
        ]);
        $nap = Nap::query()->create([
            'lcp_id' => $lcp->getKey(),
            'nap_number' => 1,
            'nap_name' => 'Subscriber visibility NAP',
            'lcp_port' => 0,
            'max_subscribers' => 16,
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($admin)->from(route('subscribers.index', ['search' => 'not-this-subscriber', 'page' => 9]))
            ->post(route('subscribers.store'), [
                'subscriber_name' => 'New Visible Subscriber',
                'nap_id' => $nap->getKey(),
                'billing_frequency' => 'monthly',
                'payment_terms' => 'prepaid',
                'status' => 'ACTIVE',
            ])
            ->assertRedirect(route('subscribers.index'))
            ->assertSessionHas('success', 'Subscriber created.');

        $subscriber = Subscriber::query()->where('subscriber_name', 'New Visible Subscriber')->firstOrFail();
        $this->assertSame($nap->getKey(), $subscriber->nap_id);
        $this->get(route('subscribers.index'))
            ->assertOk()
            ->assertSee('New Visible Subscriber')
            ->assertSee('subscriber-save-notice', false)
            ->assertSee('style="display:block"', false);
    }

    public function test_olt_coordinates_are_saved_and_network_map_uses_them_for_hoverable_markers(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post(route('olts.store'), [
            'name' => 'Mapped OLT',
            'ip' => '192.0.2.74',
            'location' => 'Zamboanga City',
            'latitude' => '6.92123400',
            'longitude' => '122.07987600',
            'version' => 'X7',
            'status' => 'ACTIVE',
        ])->assertRedirect();

        $olt = Olt::query()->where('olt_name', 'Mapped OLT')->firstOrFail();
        $this->assertSame('6.92123400', $olt->latitude);
        $this->assertSame('122.07987600', $olt->longitude);
        $this->get(route('network-map'))
            ->assertOk()
            ->assertSee('6.921234', false)
            ->assertSee('122.079876', false)
            ->assertSee('bindTooltip', false)
            ->assertSee('Approximate pin: inherited from connected OLT', false);
    }

    public function test_lcp_slots_are_one_based_while_ports_remain_zero_based(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $payload = [
            'olt' => $olt->getKey(),
            'name' => 'Slot Seven LCP',
            'frame' => 0,
            'slot' => 0,
            'port' => 15,
            'naps' => 4,
            'status' => 'ACTIVE',
        ];

        $this->actingAs($admin)
            ->post(route('lcps.store'), $payload)
            ->assertSessionHasErrors('slot');

        $payload['slot'] = 7;
        $this->post(route('lcps.store'), $payload)->assertRedirect();

        $lcp = Lcp::query()->where('lcp_name', 'Slot Seven LCP')->firstOrFail();
        $this->assertSame(7, $lcp->slot);
        $this->assertSame(15, $lcp->port);
    }

    public function test_nap_form_omits_used_lcp_ports_and_store_rejects_reuse(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $lcp = Lcp::query()->create([
            'olt_id' => $olt->getKey(),
            'frame' => 0,
            'slot' => 1,
            'port' => 0,
            'lcp_name' => 'NAP Port Availability LCP',
            'max_naps' => 4,
            'status' => 'ACTIVE',
        ]);
        $existingNap = Nap::query()->create([
            'lcp_id' => $lcp->getKey(),
            'nap_number' => 1,
            'nap_name' => 'Existing NAP',
            'lcp_port' => 0,
            'max_subscribers' => 16,
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($admin)
            ->get(route('naps.index'))
            ->assertOk()
            ->assertSee('data-ports="0:'.$existingNap->getKey().'"', false)
            ->assertSee('.filter((value) => !usedPorts.has(value))', false)
            ->assertSee('Select an available port');

        $this->post(route('naps.store'), [
            'lcp_id' => $lcp->getKey(),
            'nap_number' => 2,
            'nap_name' => 'Duplicate LCP Port NAP',
            'lcp_port' => 0,
            'status' => 'ACTIVE',
        ])->assertSessionHasErrors('lcp_port');
    }

    public function test_network_item_details_are_returned_for_the_modal_hierarchy(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $lcp = Lcp::query()->create([
            'olt_id' => $olt->getKey(),
            'frame' => 0,
            'slot' => 1,
            'port' => 0,
            'lcp_name' => 'Modal LCP',
            'max_naps' => 4,
            'status' => 'ACTIVE',
        ]);
        $nap = Nap::query()->create([
            'lcp_id' => $lcp->getKey(),
            'nap_number' => 1,
            'nap_name' => 'Modal NAP',
            'lcp_port' => 0,
            'max_subscribers' => 16,
            'status' => 'ACTIVE',
        ]);
        $subscriber = Subscriber::query()->create([
            'nap_id' => $nap->getKey(),
            'nap_port' => 0,
            'subscriber_name' => 'Modal Subscriber',
            'status' => 'ACTIVE',
            'billing_frequency' => 'monthly',
            'payment_terms' => 'prepaid',
        ]);

        $this->actingAs($admin)->get(route('olts.details', $olt))->assertOk()->assertJsonPath('children.0.name', $lcp->lcp_name);
        $this->get(route('lcps.details', $lcp))->assertOk()->assertJsonPath('children.0.name', $nap->nap_name);
        $this->get(route('naps.details', $nap))->assertOk()->assertJsonPath('children.0.name', $subscriber->subscriber_name);
        $this->get(route('subscribers.details', $subscriber))->assertOk()->assertJsonPath('fields.7.value', '0');

        $this->get(route('olts.index'))->assertOk()->assertSee(route('olts.details', $olt));
        $this->get(route('lcps.index'))->assertOk()->assertSee('lcp-details-'.$lcp->getKey(), false)->assertSee(route('naps.details', $nap));
        $this->get(route('naps.index'))
            ->assertOk()
            ->assertSee(route('naps.details', $nap))
            ->assertSee('data-ports="0:'.$nap->getKey().'"', false)
            ->assertSee('refreshLcpOptions', false);
        $this->get(route('subscribers.index'))
            ->assertOk()
            ->assertSee(route('subscribers.details', $subscriber))
            ->assertSee('data-ports="0:'.$subscriber->getKey().'"', false)
            ->assertSee('refreshNapOptions', false)
            ->assertSee('refreshModemOptions', false);
    }

    public function test_restoring_a_subscriber_preserves_zero_as_a_valid_nap_port(): void
    {
        $admin = $this->createAdmin();
        $olt = $this->createOlt($admin);
        $lcp = Lcp::query()->create([
            'olt_id' => $olt->getKey(),
            'frame' => 0,
            'slot' => 1,
            'port' => 0,
            'lcp_name' => 'Restore LCP',
            'max_naps' => 4,
            'status' => 'ACTIVE',
        ]);
        $nap = Nap::query()->create([
            'lcp_id' => $lcp->getKey(),
            'nap_number' => 1,
            'nap_name' => 'Restore NAP',
            'lcp_port' => 0,
            'max_subscribers' => 16,
            'status' => 'ACTIVE',
        ]);
        $subscriber = Subscriber::query()->create([
            'nap_id' => $nap->getKey(),
            'nap_port' => 0,
            'subscriber_name' => 'Restored Subscriber',
            'status' => 'ACTIVE',
            'billing_frequency' => 'monthly',
            'payment_terms' => 'prepaid',
            'user_id' => $admin->getKey(),
        ]);

        $this->actingAs($admin)->delete(route('subscribers.destroy', $subscriber))->assertRedirect();
        $this->post(route('subscribers.restore', $subscriber->getKey()))->assertRedirect();

        $this->assertSame(0, $subscriber->fresh()->nap_port);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'ADMIN',
            'is_active' => true,
        ]);
    }

    private function createOlt(User $admin): Olt
    {
        $device = Device::query()->where('device_code', 'OLT-X7')->firstOrFail();

        return Olt::query()->create([
            'olt_name' => 'Test OLT '.fake()->unique()->numberBetween(1, 100000),
            'device_id' => $device->getKey(),
            'olt_ip' => '192.0.2.90',
            'location' => 'Zamboanga City',
            'latitude' => 6.921234,
            'longitude' => 122.079876,
            'total_frames' => 1,
            'slots_per_frame' => 7,
            'ports_per_slot' => 16,
            'total_ports' => 112,
            'status' => 'ACTIVE',
            'user_id' => $admin->getKey(),
        ]);
    }
}
