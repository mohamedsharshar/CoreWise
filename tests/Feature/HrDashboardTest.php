<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class HrDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create roles used by the application
        Role::findOrCreate('hr', 'web');
        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('employee', 'web');
    }

    public function test_guest_cannot_access_hr_dashboard(): void
    {
        $response = $this->get('/dashboard/hr');
        $response->assertRedirect('/login');
    }

    public function test_hr_user_can_access_hr_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('hr');

        $response = $this->actingAs($user)->get('/dashboard/hr');
        $response->assertOk();
    }

    public function test_admin_user_is_redirected_from_hr_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $response = $this->actingAs($user)->get('/dashboard/hr');
        $response->assertRedirect(route('dashboard.admin'));
    }

    public function test_regular_user_cannot_access_hr_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $response = $this->actingAs($user)->get('/dashboard/hr');
        $response->assertStatus(403);
    }

    public function test_hr_user_can_access_candidates(): void
    {
        $user = User::factory()->create();
        $user->assignRole('hr');

        $response = $this->actingAs($user)->get('/dashboard/hr/candidates');
        $response->assertOk();
    }

    public function test_regular_user_cannot_access_candidates(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $response = $this->actingAs($user)->get('/dashboard/hr/candidates');
        $response->assertStatus(403);
    }
}
