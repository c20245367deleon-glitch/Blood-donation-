<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Donor;
use App\Models\Phlebotomist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BloodDonationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_donor_management(): void
    {
        $this->get(route('donors.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_and_update_donors(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('donors.store'), [
            'donor_name' => '  Jane Doe  ',
            'blood_type' => 'A+',
        ])->assertRedirect(route('donors.index'));

        $donor = Donor::query()->firstOrFail();
        $this->assertSame('Jane Doe', $donor->donor_name);

        $this->put(route('donors.update', $donor), [
            'donor_name' => '  Jane Smith ',
            'blood_type' => 'O-',
        ])->assertRedirect(route('donors.index'));

        $this->assertDatabaseHas('donors', [
            'id' => $donor->id,
            'donor_name' => 'Jane Smith',
            'blood_type' => 'O-',
        ]);
    }

    public function test_donor_and_donation_indexes_are_paginated_and_eager_load_relations(): void
    {
        $this->actingAs(User::factory()->create());
        $donor = Donor::query()->create([
            'donor_name' => 'Jane Doe',
            'blood_type' => 'A+',
        ]);
        $donor->donationLogs()->create([
            'donation_date' => '2026-11-24',
            'amount' => '450.00',
            'status' => 'Completed',
        ]);

        $this->get(route('donors.index'))
            ->assertOk()
            ->assertViewHas('donors', fn ($donors): bool => $donors->perPage() === 10
                && $donors->first()->relationLoaded('donationLogs'));

        $this->get(route('donation-logs.index'))
            ->assertOk()
            ->assertViewHas('donationLogs', fn ($donationLogs): bool => $donationLogs->perPage() === 10
                && $donationLogs->first()->relationLoaded('donor'));
    }

    public function test_management_pages_render_with_the_shared_platform_layout(): void
    {
        $this->actingAs(User::factory()->create());
        $donor = Donor::query()->create([
            'donor_name' => 'Jane Doe',
            'blood_type' => 'A+',
        ]);
        $campaign = Campaign::query()->create([
            'campaign_name' => 'Community Drive',
            'status' => 'Planned',
        ]);
        $donationLog = $donor->donationLogs()->create([
            'donation_date' => '2026-11-24',
            'amount' => '450.00',
            'status' => 'Completed',
        ]);

        foreach ([
            route('donors.create'),
            route('donors.edit', $donor),
            route('donors.show', $donor),
            route('campaigns.create'),
            route('campaigns.edit', $campaign),
            route('campaigns.show', $campaign),
            route('donation-logs.create'),
            route('donation-logs.edit', $donationLog),
            route('donation-logs.show', $donationLog),
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Blood Donation');
        }
    }

    public function test_donation_log_creation_sanitizes_text_and_rejects_negative_amounts(): void
    {
        $this->actingAs(User::factory()->create());
        $donor = Donor::query()->create([
            'donor_name' => 'Jane Doe',
            'blood_type' => 'A+',
        ]);

        $this->post(route('donation-logs.store'), [
            'donor_id' => $donor->id,
            'donation_date' => '2026-11-24',
            'amount' => '450',
            'status' => 'Completed',
            'notes' => '  First donation  ',
        ])->assertRedirect(route('donation-logs.index'));

        $this->assertDatabaseHas('donation_logs', [
            'donor_id' => $donor->id,
            'amount' => '450.00',
            'notes' => 'First donation',
        ]);

        $donationLog = $donor->donationLogs()->firstOrFail();
        $this->put(route('donation-logs.update', $donationLog), [
            'donor_id' => $donor->id,
            'donation_date' => '2026-11-25',
            'amount' => '500.50',
            'status' => 'Completed',
            'notes' => '  Updated notes ',
        ])->assertRedirect(route('donation-logs.index'));

        $this->assertDatabaseHas('donation_logs', [
            'id' => $donationLog->id,
            'amount' => '500.50',
            'notes' => 'Updated notes',
        ]);

        $this->from(route('donation-logs.create'))
            ->post(route('donation-logs.store'), [
                'donor_id' => $donor->id,
                'donation_date' => '2026-11-24',
                'amount' => '-1',
                'status' => 'Completed',
            ])
            ->assertRedirect(route('donation-logs.create'))
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('donation_logs', 1);
    }

    public function test_campaign_creation_uses_the_same_validated_service_flow(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('campaigns.store'), [
            'campaign_name' => '  Community Drive ',
            'campaign_location' => '  City Hall ',
            'drive_date' => '2026-12-01',
            'status' => 'Planned',
            'blood_units_needed' => 25,
        ])->assertRedirect(route('campaigns.index'));

        $this->assertSame('Community Drive', Campaign::query()->firstOrFail()->campaign_name);
        $this->assertDatabaseHas('campaigns', [
            'campaign_name' => 'Community Drive',
            'campaign_location' => 'City Hall',
            'blood_units_needed' => 25,
        ]);

        $campaign = Campaign::query()->firstOrFail();
        $this->put(route('campaigns.update', $campaign), [
            'campaign_name' => '  Annual Drive ',
            'campaign_location' => ' Community Center ',
            'drive_date' => '2026-12-02',
            'status' => 'Active',
            'blood_units_needed' => 30,
        ])->assertRedirect(route('campaigns.index'));

        $this->assertDatabaseHas('campaigns', [
            'id' => $campaign->id,
            'campaign_name' => 'Annual Drive',
            'campaign_location' => 'Community Center',
            'blood_units_needed' => 30,
        ]);
    }

    public function test_phlebotomist_management_is_available_and_validated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('phlebotomists.store'), [
            'name' => '  Alex Rivera ',
            'license_number' => '  lic-123  ',
            'phone' => '555-0100',
            'email' => 'ALEX@example.com',
        ])->assertRedirect(route('phlebotomists.index'));

        $this->assertDatabaseHas('phlebotomists', [
            'name' => 'Alex Rivera',
            'license_number' => 'LIC-123',
            'email' => 'alex@example.com',
        ]);

        $phlebotomist = Phlebotomist::query()->firstOrFail();
        $this->get(route('phlebotomists.index'))->assertOk()->assertSee('Alex Rivera');
        $this->get(route('phlebotomists.show', $phlebotomist))->assertOk()->assertSee('LIC-123');

        $this->put(route('phlebotomists.update', $phlebotomist), [
            'name' => 'Alex Morgan',
            'license_number' => 'LIC-456',
            'phone' => '555-0200',
            'email' => 'alex.morgan@example.com',
        ])->assertRedirect(route('phlebotomists.index'));

        $this->assertDatabaseHas('phlebotomists', [
            'id' => $phlebotomist->id,
            'name' => 'Alex Morgan',
            'license_number' => 'LIC-456',
        ]);
    }

    public function test_phlebotomist_license_numbers_are_normalized_and_unique(): void
    {
        $this->actingAs(User::factory()->create());

        Phlebotomist::query()->create([
            'name' => 'Alex Rivera',
            'license_number' => 'LIC-123',
        ]);

        $this->from(route('phlebotomists.create'))
            ->post(route('phlebotomists.store'), [
                'name' => 'Jordan Lee',
                'license_number' => ' lic-123 ',
            ])
            ->assertRedirect(route('phlebotomists.create'))
            ->assertSessionHasErrors('license_number');

        $this->assertDatabaseCount('phlebotomists', 1);
    }

    public function test_donor_with_donation_history_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $donor = Donor::query()->create([
            'donor_name' => 'Jane Doe',
            'blood_type' => 'A+',
        ]);
        $donor->donationLogs()->create([
            'donation_date' => '2026-11-24',
            'amount' => '450.00',
            'status' => 'Completed',
        ]);

        $this->from(route('donors.show', $donor))
            ->delete(route('donors.destroy', $donor))
            ->assertRedirect(route('donors.show', $donor))
            ->assertSessionHasErrors('donor');

        $this->assertDatabaseHas('donors', ['id' => $donor->id]);
        $this->assertDatabaseCount('donation_logs', 1);
    }
}
