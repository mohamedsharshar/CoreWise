<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\LeaveBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_attendance(): void
    {
        $response = $this->get('/dashboard/attendance');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_attendance(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/attendance');
        $response->assertOk();
    }

    public function test_user_can_check_in(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in', [
            'location' => 'Office',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_double_check_in(): void
    {
        $user = User::factory()->create();

        // First check-in
        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        // Second check-in should fail
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in');
        $response->assertStatus(400)->assertJson(['success' => false]);
    }

    public function test_user_can_check_out_after_check_in(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_user_cannot_check_out_without_check_in(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');
        $response->assertStatus(400)->assertJson(['success' => false]);
    }

    public function test_user_can_get_attendance_history(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/dashboard/attendance/history');
        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_user_can_submit_leave_request(): void
    {
        $user = User::factory()->create();
        LeaveBalance::create([
            'user_id' => $user->id,
            'annual_total' => 21,
            'annual_used' => 0,
            'sick_total' => 15,
            'sick_used' => 0,
            'personal_total' => 5,
            'personal_used' => 0,
            'travel_total' => 5,
            'travel_used' => 0,
        ]);

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/leave-request', [
            'leave_type' => 'annual',
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
            'reason' => 'Family vacation planned for next week.',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_leave_request_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/leave-request', []);
        $response->assertStatus(422);
    }
}
