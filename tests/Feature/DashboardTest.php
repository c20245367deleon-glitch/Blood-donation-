<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $this->actingAs($user = User::factory()->create());

        $this->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('dashboard')
                ->has('stats')
                ->where('stats.donors', 0)
                ->where('stats.campaigns', 0)
                ->where('stats.phlebotomists', 0)
                ->where('stats.donations', 0)
                ->has('monthlyDonations', 6)
                ->has('recentDonations', 0));
    }

    public function test_dashboard_shows_live_counts_and_recent_donations()
    {
        $this->actingAs(User::factory()->create());

        $timestamp = now()->subDays(2);
        $timestamps = ['created_at' => $timestamp, 'updated_at' => $timestamp];
        DB::table('donors')->insert($timestamps);
        DB::table('campaigns')->insert($timestamps);
        DB::table('phlebotomists')->insert(array_merge($timestamps, [
            'name' => 'Test Phlebotomist',
            'license_number' => 'LIC-TEST',
        ]));
        DB::table('donation_logs')->insert($timestamps);

        $this->get('/dashboard')
            ->assertInertia(fn (Assert $page) => $page
                ->where('stats.donors', 1)
                ->where('stats.campaigns', 1)
                ->where('stats.phlebotomists', 1)
                ->where('stats.donations', 1)
                ->has('recentDonations', 1)
                ->where('recentDonations.0.date', $timestamp->format('M j, Y')));
    }
}
