<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Role;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriberPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_opening_the_portal_sees_both_workspace_options(): void
    {
        $this->get(route('filament.public.pages.public-home'))
            ->assertOk()
            ->assertSee('Choose your workspace')
            ->assertSee(route('filament.admin.auth.login'))
            ->assertSee(route('subscriber.login'));
    }

    public function test_admin_opening_the_portal_is_redirected_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'ADMIN',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('filament.public.pages.public-home'))
            ->assertRedirect(route('filament.admin.pages.dashboard'));
    }

    public function test_admin_dashboard_renders_for_an_active_administrator(): void
    {
        $admin = User::factory()->create([
            'role' => 'ADMIN',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('filament.admin.pages.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_staff_opening_the_portal_is_redirected_to_a_permitted_workspace(): void
    {
        $staff = User::factory()->create([
            'role' => 'PLANNING',
            'is_active' => true,
        ]);

        $this->actingAs($staff)
            ->get(route('filament.public.pages.public-home'))
            ->assertRedirect(route('filament.admin.resources.olts.index'));
    }

    public function test_subscriber_opening_the_portal_is_redirected_to_their_dashboard(): void
    {
        $subscriber = $this->createPortalAccount($this->createPackage());

        $this->actingAs($subscriber)
            ->get(route('filament.public.pages.public-home'))
            ->assertRedirect(route('subscriber.dashboard'));
    }

    public function test_registration_creates_a_subscriber_role_account_and_pending_subscriber_record(): void
    {
        $package = $this->createPackage();

        $response = $this->post(route('subscriber.register.store'), [
            'name' => 'Jamie Subscriber',
            'email' => 'jamie@example.test',
            'phone' => '09171234567',
            'address' => 'Central, Zamboanga City',
            'package_id' => $package->getKey(),
            'password' => 'a-secure-password',
            'password_confirmation' => 'a-secure-password',
        ]);

        $user = User::query()->where('email', 'jamie@example.test')->firstOrFail();
        $subscriber = Subscriber::query()->where('subscriber_email', 'jamie@example.test')->firstOrFail();

        $response->assertRedirect(route('subscriber.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('SUBSCRIBER', $user->role);
        $this->assertSame('Subscriber', Role::query()->findOrFail('SUBSCRIBER')->name);
        $this->assertSame($subscriber->getKey(), $user->subscriber_id);
        $this->assertSame($user->getKey(), $subscriber->user_id);
        $this->assertSame('INACTIVE', $subscriber->status);
        $this->assertSame($package->getKey(), $subscriber->package_id);
    }

    public function test_subscriber_can_only_change_their_own_package_to_an_active_package(): void
    {
        $currentPackage = $this->createPackage('Current');
        $nextPackage = $this->createPackage('Next');
        $user = $this->createPortalAccount($currentPackage);
        $otherUser = $this->createPortalAccount($currentPackage, 'other@example.test');

        $this->actingAs($user)
            ->patch(route('subscriber.package.update'), ['package_id' => $nextPackage->getKey()])
            ->assertRedirect();

        $this->assertSame($nextPackage->getKey(), $user->subscriber()->firstOrFail()->fresh()->package_id);
        $this->assertSame($currentPackage->getKey(), $otherUser->subscriber()->firstOrFail()->fresh()->package_id);

        $inactivePackage = $this->createPackage('Inactive', false);
        $this->actingAs($user)
            ->from(route('subscriber.packages'))
            ->patch(route('subscriber.package.update'), ['package_id' => $inactivePackage->getKey()])
            ->assertSessionHasErrors('package_id');
    }

    public function test_staff_accounts_cannot_open_the_subscriber_portal(): void
    {
        $staff = User::factory()->create([
            'role' => 'PLANNING',
            'is_active' => true,
        ]);

        $this->actingAs($staff)
            ->get(route('subscriber.dashboard'))
            ->assertForbidden();
    }

    public function test_staff_sign_in_rejects_subscriber_accounts(): void
    {
        $user = $this->createPortalAccount($this->createPackage());

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-secure-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_staff_login_page_is_visible_without_javascript(): void
    {
        $this->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertSee('Staff Access')
            ->assertSee('Enter your staff account details to continue.')
            ->assertDontSee('nap-staff-login--entering');
    }

    public function test_subscriber_can_sign_in_through_the_subscriber_login_page(): void
    {
        $user = $this->createPortalAccount($this->createPackage());

        $this->post(route('subscriber.login.store'), [
            'email' => $user->email,
            'password' => 'a-secure-password',
        ])->assertRedirect(route('subscriber.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_subscriber_can_update_only_their_own_account_profile(): void
    {
        $package = $this->createPackage();
        $user = $this->createPortalAccount($package);
        $otherUser = $this->createPortalAccount($package, 'other-profile@example.test');

        $this->actingAs($user)
            ->patch(route('subscriber.profile.update'), [
                'name' => 'Updated Subscriber',
                'email' => $user->email,
                'phone' => '09179998877',
                'address' => 'Updated address, Zamboanga City',
                'current_password' => '',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect();

        $this->assertSame('Updated Subscriber', $user->fresh()->name);
        $this->assertSame('Updated Subscriber', $user->subscriber()->firstOrFail()->fresh()->subscriber_name);
        $this->assertSame('09179998877', $user->subscriber()->firstOrFail()->fresh()->subscriber_phone);
        $this->assertSame('Portal Subscriber', $otherUser->subscriber()->firstOrFail()->fresh()->subscriber_name);
    }

    private function createPackage(string $name = 'Standard', bool $active = true): Package
    {
        return Package::query()->create([
            'name' => $name.' '.fake()->unique()->numberBetween(1, 100000),
            'speed' => '100 Mbps',
            'price' => 1499,
            'status' => $active,
        ]);
    }

    private function createPortalAccount(Package $package, string $email = 'portal@example.test'): User
    {
        $user = User::factory()->create([
            'email' => $email,
            'password' => 'a-secure-password',
            'role' => 'SUBSCRIBER',
            'is_active' => true,
        ]);
        $subscriber = Subscriber::query()->create([
            'subscriber_name' => 'Portal Subscriber',
            'subscriber_email' => $email,
            'subscriber_phone' => '09170000000',
            'subscriber_address' => 'Zamboanga City',
            'package_id' => $package->getKey(),
            'status' => 'INACTIVE',
            'billing_frequency' => 'monthly',
            'payment_terms' => 'prepaid',
            'user_id' => $user->getKey(),
        ]);
        $user->subscriber()->associate($subscriber)->save();

        return $user->fresh();
    }
}
