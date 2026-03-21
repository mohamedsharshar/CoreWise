<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\LeaveBalance;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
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

    public function test_recent_attendance_widget_is_paginated(): void
    {
        $user = User::factory()->create();

        foreach (range(0, 5) as $daysAgo) {
            Attendance::create([
                'user_id' => $user->id,
                'date' => now()->subDays($daysAgo)->toDateString(),
                'check_in_time' => now()->subDays($daysAgo)->setTime(9, 0),
                'check_out_time' => now()->subDays($daysAgo)->setTime(17, 0),
            ]);
        }

        $response = $this->actingAs($user)->get('/dashboard/attendance');

        /** @var \Illuminate\Pagination\LengthAwarePaginator $recentAttendance */
        $recentAttendance = $response->viewData('recentAttendance');

        $response->assertOk();
        $this->assertInstanceOf(LengthAwarePaginator::class, $recentAttendance);
        $this->assertCount(5, $recentAttendance->items());
        $this->assertSame(2, $recentAttendance->lastPage());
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

        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $response->assertStatus(400)->assertJson(['success' => false]);
    }

    public function test_check_in_marks_user_late_using_default_settings_when_no_schedule_exists(): void
    {
        $this->configureAttendanceSettings();
        $user = User::factory()->create();

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_late', true)
            ->assertJsonPath('minutes_late', 5);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'status' => 'late',
            'is_late' => 1,
            'late_minutes' => 5,
        ]);
    }

    public function test_check_in_uses_user_work_schedule_instead_of_global_setting(): void
    {
        $this->configureAttendanceSettings([
            'work_start_time' => '09:00',
        ]);

        $user = User::factory()->create();
        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));

        WorkSchedule::create([
            'user_id' => $user->id,
            'day_of_week' => now()->dayOfWeek,
            'start_time' => '10:00',
            'end_time' => '18:00',
            'is_working_day' => true,
        ]);

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_late', false)
            ->assertJsonPath('minutes_late', 0);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'status' => 'present',
            'is_late' => 0,
            'late_minutes' => 0,
        ]);
    }

    public function test_user_can_check_out_after_check_in(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_short_attendance_is_marked_as_partial_after_check_out(): void
    {
        $this->configureAttendanceSettings();
        $user = User::factory()->create();

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 0));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(11, 30));
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('attendance.status', 'partial');

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertSame('partial', $attendance->status);
        $this->assertEquals(2.5, (float) $attendance->total_hours);
        $this->assertTrue($attendance->is_early_leave);
    }

    public function test_short_attendance_on_non_working_day_is_marked_as_partial_after_check_out(): void
    {
        $this->configureAttendanceSettings();
        $user = User::factory()->create();

        $this->travelTo(now()->setDate(2026, 3, 21)->setTime(14, 3));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $this->travelTo(now()->setDate(2026, 3, 21)->setTime(14, 42));
        $response = $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('attendance.status', 'partial');

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertSame('partial', $attendance->status);
        $this->assertEquals(0.65, round((float) $attendance->total_hours, 2));
        $this->assertFalse($attendance->is_late);
        $this->assertFalse($attendance->is_early_leave);
    }

    public function test_cancel_check_out_restores_late_status(): void
    {
        $this->configureAttendanceSettings();
        $user = User::factory()->create();

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(9, 20));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-in');

        $this->travelTo(now()->setDate(2026, 3, 19)->setTime(17, 5));
        $this->actingAs($user)->postJson('/dashboard/attendance/check-out');

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/cancel-checkout');

        $response->assertOk()->assertJson(['success' => true]);

        $attendance = Attendance::where('user_id', $user->id)->firstOrFail();

        $this->assertNull($attendance->check_out_time);
        $this->assertNull($attendance->total_hours);
        $this->assertSame('late', $attendance->status);
        $this->assertTrue($attendance->is_late);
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
            'annual_leave' => 21,
            'annual_used' => 0,
            'sick_leave' => 14,
            'sick_used' => 0,
            'personal_leave' => 5,
            'personal_used' => 0,
            'travel_allowance' => 6,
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

    public function test_leave_request_is_rejected_when_balance_is_insufficient(): void
    {
        $user = User::factory()->create();

        LeaveBalance::create([
            'user_id' => $user->id,
            'annual_leave' => 1,
            'annual_used' => 0,
            'sick_leave' => 14,
            'sick_used' => 0,
            'personal_leave' => 5,
            'personal_used' => 0,
            'travel_allowance' => 6,
            'travel_used' => 0,
        ]);

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/leave-request', [
            'leave_type' => 'annual',
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDays(2)->format('Y-m-d'),
            'reason' => 'Family vacation planned for next week.',
        ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false);
    }

    public function test_leave_request_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/dashboard/attendance/leave-request', []);

        $response->assertStatus(422);
    }

    private function configureAttendanceSettings(array $overrides = []): void
    {
        $settings = array_merge([
            'work_start_time' => '09:00',
            'work_end_time' => '17:00',
            'late_threshold_minutes' => 15,
            'half_day_hours' => 4,
            'full_day_hours' => 8,
        ], $overrides);

        foreach ($settings as $key => $value) {
            AttendanceSetting::setValue($key, $value);
        }
    }
}
